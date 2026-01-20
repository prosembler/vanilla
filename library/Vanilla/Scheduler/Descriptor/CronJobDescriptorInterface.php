<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Descriptor;

/**
 * Interface CronDescriptorInterface
 */
interface CronJobDescriptorInterface extends JobDescriptorInterface
{
    /**
     * Returns a crontab like schedule definition. EX: "* * * * *"
     *
     * @return string
     */
    public function getSchedule(): string;
}
