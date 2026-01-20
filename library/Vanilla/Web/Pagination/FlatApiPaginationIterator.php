<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Vanilla\Web\Pagination;

/**
 * An API pagination iterator that yields each row one-by-one.
 */
class FlatApiPaginationIterator extends ApiPaginationIterator
{
    /**
     * {@inheritdoc}
     */
    protected function internalGenerator(): \Generator
    {
        foreach (parent::internalGenerator() as $page) {
            yield from $page;
        }
    }
}
