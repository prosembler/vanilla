<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Vanilla\Formatting;

/**
 * Apply this interface to `TextFormatInterface` classes to show that they can be parsed into `TextDOMInterface` instances.
 */
interface ParsableDOMInterface
{
    /**
     * Parse a string into the DOM for this format.
     *
     * @param string $content The text to parse.
     * @return TextDOMInterface Returns the DOM for future processing.
     */
    public function parseDOM(string $content): TextDOMInterface;
}
