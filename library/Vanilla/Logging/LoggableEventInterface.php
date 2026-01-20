<?php
/**
 */

namespace Vanilla\Logging;

/**
 * Methods for allowing easy logging of an event.
 */
interface LoggableEventInterface
{
    /**
     * Get the event details for logging.
     *
     * @return LogEntry
     */
    public function getLogEntry(): LogEntry;
}
