<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace VanillaTests\Library\Core\Cache;

use Vanilla\Cache\ValidatingCacheCacheAdapter;

/**
 * Integration tests for `Gdn_DirtyCache`.
 */
class DirtyCacheTest extends SimpleCacheTest {
    /**
     * {@inheritdoc}
     */
    public function __construct($name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);

        $this->skippedTests = self::SKIP_TTL;
    }

    /**
     * @inheritdoc
     */
    public function createSimpleCache(): \Psr\SimpleCache\CacheInterface
    {
        $cache = new ValidatingCacheCacheAdapter($this->createLegacyCache());
        return $cache;
    }

    /**
     * @inheritdoc
     */
    protected function createLegacyCache(): \Gdn_Cache {
        return new \Gdn_Dirtycache();
    }
}
