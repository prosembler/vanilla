<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Contracts\Formatting;

/**
 * Interface to provide headings.
 */
interface HeadingProviderInterface
{
    /**
     * Fetch a list of headings from something.
     *
     * @return Heading[]
     */
    public function getHeadings(): array;
}
