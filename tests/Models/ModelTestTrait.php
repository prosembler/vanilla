<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Models;

use PHPUnit\Framework\TestCase;

/**
 * Basic testing utilities for models.
 */
trait ModelTestTrait
{
    /**
     * Assert some arrays of IDs are the same.
     *
     * @param array $expectedIDs
     * @param array $actualIDs
     */
    protected function assertIDsEqual(array $expectedIDs, array $actualIDs)
    {
        TestCase::assertSame($this->normalizeIDs($expectedIDs), $this->normalizeIDs($actualIDs));
    }

    /**
     * Normalize some record IDs.
     *
     * @param array $ids
     * @return array
     */
    protected function normalizeIDs(array $ids): array
    {
        $fixedIDs = array_map(function ($id) {
            return (int) $id;
        }, $ids);
        sort($fixedIDs);
        return $fixedIDs;
    }
}
