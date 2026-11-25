<?php if (!defined('APPLICATION')) exit();

/**
 * Buttons Plugin
 *
 * @author Mark O'Sullivan <mark@vanillaforums.com>
 */

class ButtonsPlugin extends Gdn_Plugin {

   public function base_render_before($sender) {
      if ($sender->MasterView == '' || $sender->MasterView == 'default')
         $sender->addCssFile('buttons.css', 'plugins/Buttons');
   }

   public function setup() {}

   public function structure() {}

}
