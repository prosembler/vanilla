<?php
/**
 * @author Andrew Keller <akeller@higherlogic.com>
 */

namespace Vanilla\Formatting\Rich2\Nodes;

class Blank extends AbstractNode
{
    protected function getHtmlStart(): string
    {
        return "";
    }

    protected function getHtmlEnd(): string
    {
        return "";
    }

    /**
     * @inheritdoc
     */
    public static function matches(array $node): bool
    {
        return true;
    }

    /**
     * @inheritdoc
     */
    public static function getDefaultTypeName(): string
    {
        return "blank";
    }
}
