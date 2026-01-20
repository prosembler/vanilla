<?php
/**
 * @author Sooraj Francis <sfrancis@higherlogic.com>
 */

namespace Vanilla\AutomationRules\Actions;

/**
 * EventActionInterface
 */
interface EventActionInterface
{
    /**
     * Execute the action
     * @return bool
     */
    public function execute(): bool;
}
