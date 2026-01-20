<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Formatting\Quill\Nesting;

/**
 * Interface for representing items that can be nested.
 */
interface NestableItemInterface
{
    /**
     * Get the current nesting depth of the item.
     *
     * @return int
     */
    public function getNestingDepth(): int;
}
