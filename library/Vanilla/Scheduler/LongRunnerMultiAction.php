<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Scheduler;

/**
 * LongRunnerAction composing multiple other actions together.
 */
class LongRunnerMultiAction extends LongRunnerAction
{
    /**
     * DI.
     *
     * @param LongRunnerAction[] $actions
     */
    public function __construct(array $actions, array $options = [])
    {
        parent::__construct(LongRunner::class, "composeMultipleActions", [$actions], $options);
    }
}
