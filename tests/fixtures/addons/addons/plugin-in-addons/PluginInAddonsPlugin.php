<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\PluginInAddons;

/**
 * Some theme hooks.
 */
class PluginInAddonsPlugin extends \Gdn_Plugin
{
    /**
     * Run migrations.
     */
    public function structure()
    {
        return true;
    }
}
