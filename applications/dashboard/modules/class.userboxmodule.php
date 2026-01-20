<?php
/**
 * User box module.
 *
 * @package Dashboard
 * @since 2.0
 */

/**
 * Handle the user box.
 */
class UserBoxModule extends Gdn_Module
{
    public function __construct()
    {
        parent::__construct();
        $this->_ApplicationFolder = "dashboard";
    }

    public function assetTarget()
    {
        return "Panel";
    }
}
