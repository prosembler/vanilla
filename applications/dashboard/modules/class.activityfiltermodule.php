<?php
/**
 * ActivityFilter module.
 *
 * @package Dashboard
 * @since 2.1
 */

/**
 * Renders the activity filter menu.
 */
class ActivityFilterModule extends Gdn_Module
{
    /**
     *
     *
     * @return string
     */
    public function assetTarget()
    {
        return "Panel";
    }

    /**
     *
     *
     * @return string
     */
    public function toString()
    {
        return parent::toString();
    }
}
