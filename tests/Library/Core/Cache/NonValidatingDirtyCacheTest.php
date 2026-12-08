<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace VanillaTests\Library\Core\Cache;


use Vanilla\Cache\CacheCacheAdapter;

/**
 * Test the dirty cache without validation.
 */
class NonValidatingDirtyCacheTest extends SimpleCacheTest {
    /**
     * NonValidatingDirtyCacheTest constructor.
     */
    public function __construct($name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);

        $this->skippedTests = self::SKIP_TTL + self::SKIP_VALIDATE_ALL;
    }

    /**
     * @inheritdoc
     */
    public function createSimpleCache(): \Psr\SimpleCache\CacheInterface
    {
        $cache = new CacheCacheAdapter($this->createLegacyCache());
        return $cache;
    }

    /**
     * @inheritdoc
     */
    protected function createLegacyCache(): \Gdn_Cache {
        return new \Gdn_Dirtycache();
    }
}
