<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Widgets;

/**
 * Interfacing something that can have an item limit.
 */
interface LimitableWidgetInterface
{
    /**
     * Apply a limit to the number of items.
     *
     * @param int $limit
     */
    public function setLimit(int $limit);
}
