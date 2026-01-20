<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Search;

/**
 * Represents a search result item.
 */
class SearchTypeaheadResult implements \JsonSerializable
{
    /**
     * @param string $phrase
     */
    public function __construct(public string $phrase)
    {
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            "recordType" => "typeahead",
            "type" => "typeahead",
            "name" => $this->phrase,
        ];
    }
}
