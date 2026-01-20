<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Job;

/**
 * Interface JobTypeAwareInterface
 */
interface JobTypeAwareInterface
{
    /**
     * Set Job Type
     *
     * @param string $jobType
     * @return mixed
     */
    public function setJobType(string $jobType);
}
