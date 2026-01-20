<?php
/**
 * @author David Barbier <dbarbier@faenix.ca>
 */

namespace Vanilla\Dashboard\AutomationRules\Models;

/**
 * Interface UserInterface
 */
interface UserInterface
{
    /**
     * Get the user id
     *
     * @return int
     */
    public function getUserID(): int;

    /**
     * Set the user id
     */
    public function setUserID(int $userID): void;
}
