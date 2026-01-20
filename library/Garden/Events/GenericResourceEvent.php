<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Garden\Events;

use Vanilla\Events\EventAction;

/**
 * An event affecting a specific resource.
 */
class GenericResourceEvent extends ResourceEvent
{
    /**
     * @param string $type
     */
    public function setType(string $type): void
    {
        $this->type = $type;
    }
}
