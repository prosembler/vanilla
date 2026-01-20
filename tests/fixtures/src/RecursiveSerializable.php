<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Fixtures;

/**
 * Fixture that serializes itself recursively.
 */
final class RecursiveSerializable implements \JsonSerializable
{
    /**
     * @inheritdoc
     */
    public function jsonSerialize(): array
    {
        return [
            "self" => $this,
        ];
    }
}
