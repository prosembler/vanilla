<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\ThemeInAddons;

/**
 * Some theme hooks.
 */
class ThemeInAddonsThemeHooks extends \Gdn_Plugin
{
    /**
     * This will run when you "Enable" the theme
     */
    public function setup()
    {
        return true;
    }
}
