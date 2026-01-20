<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Events;

/**
 * Event fired before we create a comment through the API.
 */
class BeforeCommentPostEvent
{
    public function __construct(public string $parentRecordType, public int $parentRecordID)
    {
    }
}
