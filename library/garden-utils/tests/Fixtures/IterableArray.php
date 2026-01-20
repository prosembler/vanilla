<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 * @license GPL-2.0-only
 */

namespace Garden\Utils\Tests\Fixtures;

/**
 * An array object that is also iterable.
 */
class IterableArray extends DumbArray implements \IteratorAggregate
{
    /**
     * @inheritDoc
     */
    public function getIterator()
    {
        return new \ArrayIterator($this->arr);
    }
}
