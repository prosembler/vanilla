<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Job;

/**
 * Interface JobPriorityAwareInterface.
 */
interface JobPriorityAwareInterface
{
    /**
     * Set job priority
     *
     * @param JobPriority $priority
     * @return void
     */
    public function setPriority(JobPriority $priority);
}
