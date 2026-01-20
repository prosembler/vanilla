<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace VanillaTests;

use PHPUnit\Framework\TestCase;

/**
 * @package VanillaTestsUse this trait on `AbstractResourceTest` classes that don't have a `PATCH` endpoint.
 */
trait NoPatchTestTrait
{
    /**
     * {@inheritdoc}
     */
    public function testPatchFull()
    {
        TestCase::markTestSkipped("The resource doesn't have a PATCH endpoint.");
    }

    /**
     * {@inheritdoc}
     */
    public function providePatchFields()
    {
        return [];
    }
}
