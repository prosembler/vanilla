<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace VanillaTests\Fixtures;

use Traversable;

/**
 * An array object that is also iterable.
 */
class IterableArray extends DumbArray implements \IteratorAggregate
{
    /**
     * @inheritdoc
     */
    public function getIterator(): Traversable
    {
        return new \ArrayIterator($this->arr);
    }
}
