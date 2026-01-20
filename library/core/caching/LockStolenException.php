<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

/**
 * Exception for StealableLock.
 */
class LockStolenException extends Exception
{
    /**
     * Thrown when a stealable lock has been stolen.
     *
     * @param string $message
     * @param Throwable|null $previous
     */
    public function __construct(string $cacheKey, ?Throwable $previous = null)
    {
        parent::__construct("Stealable lock for {$cacheKey} has been stolen by another operation", 423, $previous);
    }
}
