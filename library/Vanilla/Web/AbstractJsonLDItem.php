<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Web;

use Garden\Web\Data;

/**
 * Item representing some JSON-LD item.
 */
abstract class AbstractJsonLDItem implements \JsonSerializable
{
    /**
     * Calculate the value of the JSON-LD item.
     *
     * @return Data
     */
    abstract public function calculateValue(): Data;

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return $this->calculateValue();
    }
}
