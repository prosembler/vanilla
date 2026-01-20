<?php
/**
 * User Photo module.
 *
 * @package Dashboard
 * @since 2.0
 */

/**
 * Renders a user's photo (if they've uploaded one).
 */
class UserPhotoModule extends Gdn_Module
{
    /**
     * @var bool Can the current user edit this user's photo?
     */
    public $CanEditPhotos;

    public function __construct()
    {
        parent::__construct();
        $this->_ApplicationFolder = "dashboard";
        $this->CanEditPhotos =
            Gdn::session()->checkRankedPermission(c("Garden.Profile.EditPhotos", true)) ||
            Gdn::session()->checkPermission("Garden.Users.Edit");
    }

    public function assetTarget()
    {
        return "Panel";
    }

    public function toString()
    {
        return parent::toString();
    }
}
