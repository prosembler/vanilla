<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Library\Vanilla\Models;

use VanillaTests\MemcachedTestTrait;

/**
 * Tests for the `ModelCache` class with memcached enabled.
 */
class ModelCacheMemcachedTest extends ModelCacheTest
{
    use MemcachedTestTrait;
}
