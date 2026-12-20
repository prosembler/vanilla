<?php
/**
 * @package vanilla-smarty
 * @since 2.0
 */

/**
 *
 *
 * @param array $params
 * @param object $smarty
 * @return string
 */
function smarty_function_category_link($params, &$smarty)
{
    $path = val("path", $params, "");
    $text = val("text", $params, "");
    $wrap = val("wrap", $params, "li");
    return Gdn_Theme::link(
        "category",
        val("text", $params, ""),
        val("format", $params, wrap('<a href="%url" class="%class">%text</a>', $wrap))
    );
}
