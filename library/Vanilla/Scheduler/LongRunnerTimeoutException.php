<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Scheduler;

/**
 * Throw this into a long-running generator to tell it that it has run out of memory
 * and should return a LongRunnerNextArg.
 */
class LongRunnerTimeoutException extends \Exception
{
}
