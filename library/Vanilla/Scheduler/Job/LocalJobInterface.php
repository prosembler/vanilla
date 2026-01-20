<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Job;

/**
 * Queue job interface
 * Interface for a runnable job payload.
 */
interface LocalJobInterface extends JobInterface
{
    /**
     * Do what the Job needs to do
     */
    public function run(): JobExecutionStatus;
}
