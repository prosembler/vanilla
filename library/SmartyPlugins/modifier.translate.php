<?php
/**
 * @package vanilla-smarty
 * @since 2.0
 */

/**
 * Translates a string.
 *
 * @see t()
 */
function smarty_modifier_translate($code, $default = false)
{
    if ($default === false) {
        $default = $code;
    }

    return t($code, $default);
}
