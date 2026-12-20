<?php if (!defined('APPLICATION')) exit();
/**
 * Offline vanillicon v2 generator: builds the exact SVG the vanillicon.com service produced for
 * a 32-char hash. A port of vanillicon.mjs; the Vanilla plugin hashes email with sha1.
 */
final class Vanillicon
{
    /**
     * hash[0..1] mod 9 picks an "extras" slot. Slots 7 and 8 always apply. The gated slots only
     * apply once the same byte reaches minN; below that the avatar is plain with max rotation 45.
     * The data only brackets each threshold (range in the trailing comment) and no data can narrow
     * it: within a slot the byte moves in steps of 9, so the gap is never sampled.
     */
    private const SLOTS = [
        ['body' => 'body0', 'ring' => 'ring0', 'maxRot' => 45],
        ['body' => 'body0', 'ring' => 'ring0', 'maxRot' => 45, 'gated' => ['minN' => 96, 'body' => 'body0', 'ring' => 'ring0', 'maxRot' => 30]], // 92..100
        ['body' => 'body0', 'ring' => 'ring0', 'maxRot' => 45, 'gated' => ['minN' => 179, 'body' => 'body0', 'ring' => 'ring3', 'maxRot' => 15]], // 174..182
        ['body' => 'body0', 'ring' => 'ring0', 'maxRot' => 45, 'gated' => ['minN' => 153, 'body' => 'body0', 'ring' => 'ring2', 'maxRot' => 30]], // 148..156
        ['body' => 'body0', 'ring' => 'ring0', 'maxRot' => 45, 'gated' => ['minN' => 179, 'body' => 'body0', 'ring' => 'ring4', 'maxRot' => 45]], // 176..184
        ['body' => 'body0', 'ring' => 'ring0', 'maxRot' => 45, 'gated' => ['minN' => 179, 'body' => 'body1', 'ring' => 'ring5', 'maxRot' => 45]], // 177..185
        ['body' => 'body0', 'ring' => 'ring0', 'maxRot' => 45, 'gated' => ['minN' => 179, 'body' => 'body2', 'ring' => 'ring6', 'maxRot' => 15]], // 178..186
        ['body' => 'body0', 'ring' => 'ring1', 'maxRot' => 55],
        ['body' => 'body1', 'ring' => 'ring0', 'maxRot' => 45],
    ];

    /**
     * Fits every observed avatar (8 positives, hundreds of negatives on other green bodies); the
     * original may phrase the rule differently, but no observed colour would change.
     */
    private const MR_GREEN_BODIES = ['#B4DEC4' => true, '#16D4A3' => true];

    /** @var array<string, mixed>|null */
    private static ?array $parts = null;

    /**
     * The hash the Vanilla vanillicon plugin requests: sha1 of the email exactly as stored (no
     * trimming or lower-casing), truncated to 32 hex characters.
     */
    public static function hashFor(string $email): string
    {
        return substr(sha1($email), 0, 32);
    }

    /** Same-origin URL for the generated icon (`svg` or `png`). */
    public static function url(string $email, string $format = 'svg'): string
    {
        $format = $format === 'png' ? 'png' : 'svg';
        return url('vanillicon/'.self::hashFor($email).'.'.$format, true);
    }

    /** `data:` URL usable directly as an <img src>. */
    public static function dataUrl(string $hash): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode(self::svg($hash));
    }

    /** @return array<string, mixed> */
    public static function describe(string $hash): array
    {
        if (!preg_match('/^[0-9a-f]{32}$/', $hash)) {
            throw new InvalidArgumentException('expected a lowercase 32-char hex hash');
        }
        $parts = self::parts();
        $hx = static fn(int $offset, int $length): int => (int) hexdec(substr($hash, $offset, $length));
        $n = $hx(0, 2);
        $slot = self::SLOTS[$n % 9];
        $extra = isset($slot['gated']) && $n >= $slot['gated']['minN'] ? $slot['gated'] : $slot;
        $eye = $hx(2, 2) % 15;
        $chosenMouth = $hx(5, 1);
        $mouth = in_array("$eye,$chosenMouth", $parts['mouthFallback'], true) ? 0 : $chosenMouth;
        $scheme = $parts['schemes'][$hx(7, 1)];
        $pick = static fn(array $list, int $pos): string => $list[$hx($pos, 1) % count($list)];
        $x = $hx(11, 2);
        $angle = $x === 0 ? 0 : $extra['maxRot'] * (255 - 2 * $x) / 255;
        $rotation = (int) round($angle);
        $title = '';
        foreach ($parts['titles']["$eye,$mouth"] as $candidate) {
            if ($candidate !== 'Mr. Green' && $candidate !== 'ROFL') {
                $title = $candidate;
                break;
            }
        }
        $bodyColor = $pick($scheme['body'], 9);
        if ($mouth === 3 && ($eye === 4 || $eye === 10) && isset(self::MR_GREEN_BODIES[$bodyColor])) {
            $title = 'Mr. Green';
        }
        // The cut is on the unrounded angle, either direction: archived avatars show |angle| 34.77
        // as 'Laughing Sleep' and 35.12 as 'ROFL', so a rendered 35 can be either. No angle is 35.
        if ($mouth === 4 && $eye === 7 && abs($angle) >= 35) {
            $title = 'ROFL';
        }
        return [
            'title' => $title, 'eye' => $eye, 'mouth' => $mouth, 'chosenMouth' => $chosenMouth,
            'slot' => $n % 9, 'body' => $extra['body'], 'ring' => $extra['ring'], 'maxRot' => $extra['maxRot'],
            'rotation' => $rotation, 'background' => $pick($scheme['bg'], 8), 'bodyColor' => $bodyColor,
            'featureColor' => $pick($scheme['feature'], 10),
        ];
    }

    public static function svg(string $hash): string
    {
        $parts = self::parts();
        $d = self::describe($hash);
        $rotate = $d['rotation'] === 0 ? '' : "rotate({$d['rotation']}, 20, 20) ";
        $eye = $parts['eyes'][$d['eye']];
        $mouth = $parts['mouths'][$d['mouth']];
        return '<?xml version="1.0" encoding="UTF-8" standalone="no"?>' . "\n"
            . '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="40px" height="40px" viewBox="0 0 40 40" version="1.1">'
            . "<title>{$d['title']}</title>"
            . '<desc>Your unique vanillicon is crafted with love by the team at vanillaforums.com.</desc><defs/>'
            . '<g id="vanillicon" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">'
            . "<rect id=\"background\" fill=\"{$d['background']}\" x=\"-2\" y=\"-2\" width=\"44\" height=\"44\"/>"
            . "<g id=\"avatar\" transform=\"{$rotate}translate(3.000000, 3.000000)\">"
            . str_replace('{{fill}}', $d['bodyColor'], $parts['bodies'][$d['body']])
            . "<g id=\"eyes\" transform=\"{$eye['transforms'][$d['mouth']]}\" fill=\"{$d['featureColor']}\">{$eye['inner']}</g>"
            . "<g id=\"mouth\" transform=\"{$mouth['transforms'][$d['eye']]}\" fill=\"{$d['featureColor']}\">{$mouth['inner']}</g>"
            . str_replace('{{fill}}', $d['featureColor'], $parts['rings'][$d['ring']])
            . "</g></g></svg>\n";
    }

    /** @return array<string, mixed> */
    private static function parts(): array
    {
        return self::$parts ??= require __DIR__ . '/VanilliconParts.php';
    }
}
