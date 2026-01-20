<?php
/**
 * @author Dani Stark <dani.stark@vanillaforums.com>
 */

namespace Vanilla\Community\Events;

/**
 * An interface for Dirty Records event.
 *
 * @package Vanilla\Community\Events
 */
interface RunnerInterface
{
    /**
     * Run dirty record job.
     */
    public function run(): void;
}
