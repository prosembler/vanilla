<?php if (!defined('APPLICATION')) exit();
/**
 * Serves vanillicon v2 default avatars from this site. The official vanillicon.com
 * hosts are gone; this addon generates the same SVG locally and exposes it as a
 * same-origin URL so web, email and the apps can fetch it.
 *
 * Disable the stock "Vanillicon" addon (both define userPhotoDefaultUrl; the first
 * definition wins). This addon uses a higher priority so it still wins if both
 * are briefly enabled during deploy.
 */

require_once __DIR__.'/Vanillicon.php';

class VanilliconLocalPlugin extends Gdn_Plugin {

    /**
     * Tell admins that the dashboard's default-avatar setting has no effect while
     * this addon is on. Same wording as the stock addon so existing translations apply.
     *
     * @param SettingsController $sender
     */
    public function settingsController_avatarSettings_handler($sender) {
        if (Gdn::addonManager()->isEnabled('gravatar', \Vanilla\Addon::TYPE_ADDON)) {
            return;
        }
        $message = t('You\'re using Vanillicon avatars as your default avatars.')
            .' '.t('To set a custom default avatar, disable the Vanillicon plugin.');
        $sender->setData('messages', array_merge($sender->data('messages', []), [$message]));
        $sender->setData('canSetDefaultAvatar', false);
        helpAsset(t('How are my users\' default avatars set?'), t('Your users\' default avatars are Vanillicon avatars.'));
    }

    /**
     * Drop in-memory Photo values that still point at the dead vanillicon.com hosts
     * so display/API fall through to userPhotoDefaultUrl().
     *
     * @param UserModel $sender
     */
    public function userModel_setCalculatedFields_handler($sender) {
        if (!isset($sender->EventArguments['User'])) {
            return;
        }
        $user =& $sender->EventArguments['User'];
        $photo = is_array($user) ? ($user['Photo'] ?? '') : val('Photo', $user);
        if (!is_string($photo) || $photo === '' || stripos($photo, 'vanillicon.com') === false) {
            return;
        }
        if (is_array($user)) {
            $user['Photo'] = '';
            unset($user['PhotoUrl']);
        } else {
            setValue('Photo', $user, '');
            setValue('PhotoUrl', $user, null);
        }
    }

    /**
     * Serve /vanillicon/{hash}.{svg|png} (and the /plugin/vanilliconlocal/… aliases)
     * before Vanilla routes them. Public, no dashboard permission.
     */
    public function gdn_dispatcher_beforeDispatch_handler($sender) {
        $parsed = self::parseIconRequest(Gdn::request()->path());
        if ($parsed === null) {
            return;
        }
        $this->serveIcon($parsed['hash'], $parsed['format']);
    }

    /**
     * @return array{hash: string, format: string}|null
     */
    public static function parseIconRequest($path) {
        $path = trim((string)$path, '/');
        if (preg_match('#^plugin/vanilliconlocal/(svg|png)/([0-9a-f]{32})$#i', $path, $m)) {
            return ['format' => strtolower($m[1]), 'hash' => strtolower($m[2])];
        }
        if (preg_match('#^vanillicon/([0-9a-f]{32})\.(svg|png)$#i', $path, $m)) {
            return ['format' => strtolower($m[2]), 'hash' => strtolower($m[1])];
        }
        return null;
    }

    /**
     * @param string $hash
     * @param string $format svg|png
     */
    private function serveIcon($hash, $format) {
        $body = $format === 'png' ? $this->png($hash) : Vanillicon::svg($hash);
        $type = $format === 'png' ? 'image/png' : 'image/svg+xml; charset=utf-8';
        self::storeStatic($hash, $format, $body);
        safeHeader('Content-Type: '.$type);
        safeHeader('Cache-Control: public, max-age=31536000, immutable');
        safeHeader('X-Content-Type-Options: nosniff');
        echo $body;
        exit();
    }

    /**
     * Keep a copy in uploads/vanillicon/. The .htaccess serves /vanillicon/{hash}.{ext}
     * from there once it exists, so each default avatar costs one PHP request in total
     * instead of one per page view (pages with many avatars hit the host's PHP limit).
     *
     * @param string $hash
     * @param string $format
     * @param string $body
     */
    private static function storeStatic($hash, $format, $body) {
        if (!is_string($body) || $body === '' || !defined('PATH_UPLOADS')) {
            return;
        }
        $dir = PATH_UPLOADS.'/vanillicon';
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return;
        }
        $file = $dir.'/'.$hash.'.'.$format;
        if (is_file($file)) {
            return;
        }
        $tmp = $file.'.'.getmypid().'.tmp';
        if (@file_put_contents($tmp, $body) === strlen($body)) {
            @rename($tmp, $file);
        } else {
            @unlink($tmp);
        }
    }

    /**
     * Rasterize the official SVG when Imagick is present (exact v2 face). Otherwise
     * a small GD identicon in the same colours so iOS UIImage still has a PNG.
     *
     * @param string $hash
     * @return string
     */
    private function png($hash) {
        // The background rect overhangs the 40×40 viewBox by 2px. Imagick sizes the
        // canvas from it and shifts the face 2px down-right, so trim it to the viewBox.
        $svg = str_replace(
            'x="-2" y="-2" width="44" height="44"',
            'x="0" y="0" width="40" height="40"',
            Vanillicon::svg($hash)
        );
        if (extension_loaded('imagick') && class_exists('Imagick')) {
            try {
                $im = new Imagick();
                $im->setBackgroundColor(new ImagickPixel('transparent'));
                $im->setResolution(250, 250);
                $im->readImageBlob($svg);
                $im->setImageFormat('png');
                $im->resizeImage(100, 100, Imagick::FILTER_LANCZOS, 1);
                $blob = $im->getImageBlob();
                $im->clear();
                $im->destroy();
                return $blob;
            } catch (Throwable $ex) {
                error_log('[vanilliconlocal] Imagick PNG failed: '.$ex->getMessage());
            }
        }
        return $this->gdFallbackPng($hash);
    }

    /**
     * Colour-matched 100×100 PNG when Imagick cannot rasterize the SVG.
     *
     * @param string $hash
     * @return string
     */
    private function gdFallbackPng($hash) {
        $d = Vanillicon::describe($hash);
        $img = imagecreatetruecolor(100, 100);
        imagealphablending($img, true);
        $bg = self::gdColor($img, $d['background']);
        $body = self::gdColor($img, $d['bodyColor']);
        $feature = self::gdColor($img, $d['featureColor']);
        imagefilledrectangle($img, 0, 0, 99, 99, $bg);
        imagefilledellipse($img, 50, 50, 72, 72, $body);
        imagefilledellipse($img, 36, 42, 12, 14, $feature);
        imagefilledellipse($img, 64, 42, 12, 14, $feature);
        imagefilledellipse($img, 50, 64, 22, 10, $feature);
        ob_start();
        imagepng($img);
        $blob = ob_get_clean();
        return $blob !== false ? $blob : '';
    }

    /**
     * @param \GdImage|resource $img
     * @param string $hex
     * @return int
     */
    private static function gdColor($img, $hex) {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        return imagecolorallocate($img, hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2)));
    }
}

if (!function_exists('userPhotoDefaultUrl')) {
    /**
     * Default photo for users without an uploaded one. Same hash as the stock
     * Vanillicon plugin (sha1 of the email, 32 hex chars), served from this site.
     *
     * @param array|object $user
     * @param array $options Unused; the SVG scales to any size.
     * @return string
     */
    function userPhotoDefaultUrl($user, $options = []) {
        $email = val('Email', $user);
        if (!$email) {
            $email = val('UserID', $user, 100);
        }
        return Vanillicon::url((string)$email, 'svg');
    }
}
