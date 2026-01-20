<?php
/**
 * SignedIn module.
 *
 * @package Dashboard
 * @since 2.0
 */

/**
 * Class SignedInModule.
 */
class SignedInModule extends Gdn_Module
{
    public function assetTarget()
    {
        $this->_ApplicationFolder = "dashboard";
        return "Panel";
    }
}
