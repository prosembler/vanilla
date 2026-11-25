<?php if (!defined('APPLICATION')) exit();

/**
 * Sprites Plugin
 *
 * @author Mark O'Sullivan <mark@vanillaforums.com>
 */

class SpritesPlugin extends Gdn_Plugin {

   public function base_render_before($sender) {
      if ($sender->MasterView == '' || $sender->MasterView == 'default')
         $sender->addCssFile('sprites.css', 'plugins/Sprites');
   }

   public function setup() {}

   public function structure() {}

}
