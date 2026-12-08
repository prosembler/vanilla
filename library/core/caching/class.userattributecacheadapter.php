<?php
/**
 * @author Alexandre (DaazKu) Chouinard <alexandre.c@vanillaforums.com>
 */

/**
 * Class UserAttributeCacheAdapter
 */
class UserAttributeCacheAdapter implements \Psr\SimpleCache\CacheInterface
{
    /**
     * @var Gdn_Session
     */
    private $session;

    /**
     * @var UserModel
     */
    private $userModel;

    /**
     * UserAttibuteAttributeCacheAdapter constructor.
     *
     * @param Gdn_Session $session
     * @param UserModel $userModel
     */
    public function __construct(Gdn_Session $session, UserModel $userModel)
    {
        $this->session = $session;
        $this->userModel = $userModel;
    }

    /**
     * {@inheritdoc}
     */
    public function get($key, $default = null): mixed
    {
        return $this->session->getAttribute($key, $default);
    }

    /**
     * {@inheritdoc}
     */
    public function set($key, $value, $ttl = null): bool
    {
        return $this->setMultiple([$key => $value]);
    }

    /**
     * {@inheritdoc}
     */
    public function delete($key): bool
    {
        return $this->deleteMultiple([$key]);
    }

    /**
     * {@inheritdoc}
     */
    public function getMultiple($keys, $default = null): iterable
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->get($key, $default);
        }
        return $result;
    }

    /**
     * {@inheritdoc}
     */
    public function setMultiple($values, $ttl = null): bool
    {
        $success = $this->session->isValid();
        if ($success) {
            try {
                // This also update the session!
                $this->userModel->saveAttribute($this->session->UserID, $values);
            } catch (Exception $e) {
                $success = false;
            }
        }
        return $success;
    }

    /**
     * {@inheritdoc}
     */
    public function deleteMultiple($keys): bool
    {
        return $this->setMultiple(array_fill_keys($keys, null));
    }

    /**
     * {@inheritdoc}
     */
    public function has($key): bool
    {
        return $this->get($key) !== null;
    }

    /**
     * {@inheritdoc}
     */
    public function clear(): bool
    {
        return false;
    }
}
