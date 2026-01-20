<?php
/**
 * @author Andrew Keller <akeller@higherlogic.com>
 */

namespace Vanilla\Formatting\Rich2\Nodes;

class ListItem extends AbstractNode
{
    const TYPE_KEY = "li";
    /**
     * @inheritdoc
     */
    protected function getHtmlStart(): string
    {
        return "<li>";
    }

    /**
     * @inheritdoc
     */
    protected function getHtmlEnd(): string
    {
        return "</li>";
    }

    /**
     * @inheritdoc
     */
    public static function getDefaultTypeName(): string
    {
        return self::TYPE_KEY;
    }

    /**
     * @inheritdoc
     */
    public static function getExclusiveChildTypes(): array
    {
        return [ListItemChild::class];
    }
}
