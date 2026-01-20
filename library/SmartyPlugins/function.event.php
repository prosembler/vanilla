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
function smarty_function_event($params, &$smarty)
{
    $name = val("name", $params);
    Gdn::controller()->fireEvent($name);
}
