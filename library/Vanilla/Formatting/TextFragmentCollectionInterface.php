<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Vanilla\Formatting;

/**
 * Represents a collection of text fragments.
 */
interface TextFragmentCollectionInterface
{
    /**
     * Get the fragments from this instance.
     *
     * @return TextFragmentInterface[] Returns an array of text fragments.
     */
    public function getFragments(): array;
}
