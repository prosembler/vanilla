<?php
/**
 * @author Adam (charrondev) Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Formatting\Quill\Formats;

class Strike extends AbstractFormat
{
    /**
     * @inheritdoc
     */
    protected static function getAttributeLookupKey(): string
    {
        return "strike";
    }

    /**
     * @inheritdoc
     */
    protected function getBlackListedNestedFormats(): array
    {
        return [Link::class, Code::class, Italic::class, Bold::class];
    }
    /**
     * @inheritdoc
     */
    protected function getTagName(): string
    {
        return "s";
    }
}
