<?php
/**
 * @author Adam Charron <acharron@higherlogic.com>
 */

namespace Vanilla\Web\JsInterpop;

use Garden\Web\Data;
use JsonSerializable;

/**
 * Class for preloading data into react-query.
 */
class PreloadedQuery implements JsonSerializable
{
    /**
     * @param array $queryKey
     * @param Data $data
     */
    public function __construct(public array $queryKey, public Data $data)
    {
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [$this->queryKey, $this->data];
    }
}
