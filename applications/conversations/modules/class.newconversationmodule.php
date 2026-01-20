<?php
/**
 * New Conversation module.
 *
 * @package Conversations
 * @since 2.0
 */

/**
 * Renders the "New Conversation" button.
 */
class NewConversationModule extends Gdn_Module
{
    public function assetTarget()
    {
        return "Panel";
    }
}
