<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Job;

/**
 * Queue job interface.
 * Interface for a runnable job payload.
 */
interface JobInterface
{
    /**
     * Set job Message
     *
     * @param array $message
     */
    public function setMessage(array $message);
}
