<?php
/**
 * @author Adam (charrondev) Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Formatting\Quill\Formats;

class Code extends AbstractFormat
{
    /**
     * @inheritdoc
     */
    protected static function getAttributeLookupKey(): array
    {
        return ["codeInline", "code"];
    }

    /**
     * @inheritdoc
     */
    protected function getBlackListedNestedFormats(): array
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    protected function getTagName(): string
    {
        return "code";
    }

    /**
     * Get an attributes array for the blot's tag.
     */
    protected function getAttributes(): array
    {
        return [
            "class" => "code codeInline",
            "spellcheck" => "false",
            "tabindex" => "0",
        ];
    }
}
