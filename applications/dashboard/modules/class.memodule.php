<?php
/**
 * Me module.
 *
 * @package Dashboard
 * @since 2.1
 */

/**
 * Selfish bastard.
 */
class MeModule extends Gdn_Module
{
    /** @var string  */
    public $CssClass = "";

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
