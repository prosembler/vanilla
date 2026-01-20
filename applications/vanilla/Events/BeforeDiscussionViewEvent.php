<?php
/**
 * @author Andrew Keller <akeller@higherlogic.com>
 */

namespace Vanilla\Community\Events;

/**
 * Generic event fired before we check view permission on a discussion.
 */
class BeforeDiscussionViewEvent
{
    public function __construct(public array $discussion)
    {
    }
}
