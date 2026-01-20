<?php
/**
 * @package vanilla-smarty
 * @since 2.0
 */

use Vanilla\Formatting\Formats\HtmlFormat;

/**
 * Returns Homepage Title from config
 *
 * @package vanilla-smarty
 * @since 2.0
 * @return string
 */
function smarty_function_homepage_title()
{
    return Gdn::formatService()->renderPlainText(c("Garden.HomepageTitle"), HtmlFormat::FORMAT_KEY);
}
