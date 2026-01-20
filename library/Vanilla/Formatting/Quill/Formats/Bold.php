<?php
/**
 * @author Adam (charrondev) Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Formatting\Quill\Formats;

class Bold extends AbstractFormat
{
    /**
     * @inheritdoc
     */
    protected static function getAttributeLookupKey(): string
    {
        return "bold";
    }

    /**
     * @inheritdoc
     */
    protected function getBlackListedNestedFormats(): array
    {
        return [Link::class, Code::class];
    }

    /**
     * @inheritdoc
     */
    protected function getTagName(): string
    {
        return "strong";
    }
}
