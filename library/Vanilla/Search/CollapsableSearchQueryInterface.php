<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Search;

/**
 * Interface to apply on a query type that supports boosting various fields at query time.
 */
interface CollapsableSearchQueryInterface
{
    /**
     * Collapse documents by a field.
     *
     * @param string $fieldName
     *
     * @return mixed
     */
    public function collapseField(string $fieldName);
}
