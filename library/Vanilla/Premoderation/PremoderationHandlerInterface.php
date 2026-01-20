<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Premoderation;

/**
 * Interface for premoderation handlers.
 */
interface PremoderationHandlerInterface
{
    /**
     * Premoderate an item.
     *
     * @param PremoderationItem $item
     * @return PremoderationResponse
     *
     * @throws \Throwable
     */
    public function premoderateItem(PremoderationItem $item): PremoderationResponse;
}
