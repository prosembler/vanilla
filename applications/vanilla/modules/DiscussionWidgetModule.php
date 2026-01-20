<?php
/**
 */

namespace Vanilla\Forum\Modules;

use Garden\Schema\Schema;
use Vanilla\Community\BaseDiscussionWidgetModule;
use Vanilla\Utility\SchemaUtils;

/**
 * Class DiscussionWidgetModule
 *
 * @deprecated Use DiscussionDiscussionsWidget instead.
 * @package Vanilla\Forum\Modules
 */
class DiscussionWidgetModule extends BaseDiscussionWidgetModule
{
    /**
     * @inheritdoc
     */
    public static function getWidgetName(): string
    {
        return "List - Discussions";
    }

    /**
     * @inheritdoc
     */
    public static function getApiSchema(): Schema
    {
        $apiSchema = parent::getApiSchema();

        $apiSchema = $apiSchema->merge(
            SchemaUtils::composeSchemas(
                self::followedCategorySchema(),
                static::categorySchema(),
                self::siteSectionIDSchema(),
                self::sortSchema(),
                self::getSlotTypeSchema(),
                self::limitSchema()
            )
        );
        return $apiSchema;
    }
}
