<?php
/**
 * @author Pavel Goncharov <pgoncharov@higherlogic.com>
 */

namespace Vanilla\Community\Events;

use Gdn_DataSet;

/**
 * Event for handling comment query checks.
 */
class CommentQueryEvent
{
    /**
     * Constructor.
     *
     * @param Gdn_DataSet $comment
     */
    public function __construct(private Gdn_DataSet &$comment)
    {
    }

    /**
     * Get the Comment.
     *
     * @return Gdn_DataSet
     */
    public function &getComment(): Gdn_DataSet
    {
        return $this->comment;
    }
}
