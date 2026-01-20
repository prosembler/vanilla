<?php
/**
 * @author Andrew Keller <akeller@higherlogic.com>
 */

namespace Vanilla\Formatting\Rich2\Nodes;

class ListItemChild extends AbstractNode
{
    const TYPE_KEY = "lic";
    /**
     * @inheritdoc
     */
    protected function getHtmlStart(): string
    {
        return "";
    }

    /**
     * @inheritdoc
     */
    protected function getHtmlEnd(): string
    {
        return "";
    }

    /**
     * @inheritdoc
     */
    protected function getTextEnd(): string
    {
        return "\n";
    }

    /**
     * @inheritdoc
     */
    public static function getDefaultTypeName(): string
    {
        return self::TYPE_KEY;
    }
}
