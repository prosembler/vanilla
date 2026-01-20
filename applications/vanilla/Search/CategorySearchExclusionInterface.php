<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Forum\Search;

/**
 * Interface for excluded categories from category search.
 */
interface CategorySearchExclusionInterface
{
    /**
     * Get the categoryIDs to exclude from search.
     *
     * @return int[]
     */
    public function getExcludedCategorySearchIDs(): array;
}
