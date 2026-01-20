<?php
/**
 */

namespace Vanilla\Contracts\Addons;

use Garden\Schema\Schema;

/**
 * Interface WidgetInterface
 *
 * @package Vanilla\Contracts\Addons
 */
interface WidgetInterface
{
    /**
     * Get a widgets schema.
     *
     * @return Schema
     */
    public static function getWidgetSchema(): Schema;

    /**
     * Get a widgets Name.
     *
     * @return string
     */
    public static function getWidgetName(): string;

    /**
     * Get a widgetsID
     *
     * @return string
     */
    public static function getWidgetID(): string;
}
