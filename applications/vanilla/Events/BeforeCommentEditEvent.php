<?php
/**
 * @author Olivier Lamy-Canuel <olamy-canuel@higherlogic.com>
 */

namespace Vanilla\Community\Events;

/**
 * Event fired before we edit a comment through the API.
 */
class BeforeCommentEditEvent
{
    public function __construct(public string $parentRecordType, public int $parentRecordID)
    {
    }
}
