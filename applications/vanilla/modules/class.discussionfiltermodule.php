<?php
/**
 * Discussion filters module
 *
 * @package Vanilla
 * @since 2.0
 */

/**
 * Renders the discussion filter menu.
 */
class DiscussionFilterModule extends Gdn_Module
{
    public function __construct($sender)
    {
        parent::__construct($sender, "Vanilla");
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
