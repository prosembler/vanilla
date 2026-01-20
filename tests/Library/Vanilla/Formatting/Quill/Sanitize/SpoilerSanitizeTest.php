<?php
/**
 */

namespace VanillaTests\Library\Vanilla\Formatting\Quill\Sanitize;

class SpoilerSanitizeTest extends SanitizeTest
{
    /**
     * @inheritdoc
     */
    protected function insertContentOperations(string $content): array
    {
        $operations = [
            ["insert" => $content],
            [
                "attributes" => ["spoiler-line" => true],
                "insert" => "$content",
            ],
        ];
        return $operations;
    }
}
