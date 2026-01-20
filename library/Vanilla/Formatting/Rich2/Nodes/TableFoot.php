<?php
/**
 * @author Jenny Seburn <jseburn@higherlogic.com>
 */

namespace Vanilla\Formatting\Rich2\Nodes;

class TableFoot extends AbstractNode
{
    const TYPE_KEY = "tfoot";

    /**
     * @inheritdoc
     */
    protected function getHtmlStart(): string
    {
        return "<tfoot>";
    }

    /**
     * @inheritdoc
     */
    protected function getHtmlEnd(): string
    {
        return "</tfoot>";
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
        return [TableRow::class];
    }
}
