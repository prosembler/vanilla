<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Fixtures\Events;

use Garden\PsrEventHandlersInterface;

/**
 * Test psr event handler.
 */
class TestPsrEventHandler implements PsrEventHandlersInterface
{
    /**
     * @inheritdoc
     */
    public static function getPsrEventHandlerMethods(): array
    {
        return ["handleResourceEvent"];
    }

    /**
     * Does nothing.
     *
     * @param TestResourceEvent $event
     */
    public function handleResourceEvent(TestResourceEvent $event)
    {
        $event->wasHandled = true;
    }
}
