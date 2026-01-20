<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Scheduler;

/**
 * Interface to represent a long runner item result.
 */
interface LongRunnerItemResultInterface
{
    /**
     * Get the record ID of this long runner result.
     *
     * @return int|string
     */
    public function getRecordID();
}
