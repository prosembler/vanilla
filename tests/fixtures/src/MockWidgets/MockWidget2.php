<?php
/**
 */

namespace VanillaTests\Fixtures\MockWidgets;

use Garden\Schema\Schema;
use Vanilla\Forms\FormOptions;
use Vanilla\Forms\SchemaForm;
use Vanilla\Widgets\LegacyWidgetModule;

/**
 * Class MockWidget2
 */
class MockWidget2 extends MockWidget1
{
    /**
     * @inheritdoc
     */
    public static function getWidgetName(): string
    {
        return "Mock Widget 2";
    }
}
