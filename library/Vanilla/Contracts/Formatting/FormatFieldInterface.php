<?php
/**
 * @author Dani M <dani.m@vanillaforums.com>
 */

namespace Vanilla\Contracts\Formatting;

/**
 * Interface FormatFieldInterface
 *
 * @package Vanilla\Contracts\Formatting
 */
interface FormatFieldInterface
{
    /**
     * Enable/disable field formatting.
     *
     * @param bool $doFieldFormatting Enable/disable formatting.
     */
    public function enableFieldFormatting(bool $doFieldFormatting);

    /**
     * Format a specific field.
     *
     * @param array $row An array representing a database row.
     * @param string $field The field name.
     * @param string $format The source format.
     */
    public function formatField(array &$row, $field, $format);
}
