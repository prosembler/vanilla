<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Models;

use Vanilla\Database\Operation;

/**
 * Processor for doing some invalidation of cache.
 */
class ModelCacheInvalidationProcessor extends Operation\InvalidateCallbackProcessor
{
    /** @var ModelCache */
    private $cache;

    /**
     * @param ModelCache $cache
     */
    public function __construct(ModelCache $cache)
    {
        $this->cache = $cache;
        parent::__construct(function () {
            $this->cache->invalidateAll();
        });
    }
}
