<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Job;

/**
 * Interface JobDelayAwareInterface
 */
interface JobDelayAwareInterface
{
    /**
     * Set job execution delay
     *
     * @param int $seconds
     * @return void
     */
    public function setDelay(int $seconds);
}
