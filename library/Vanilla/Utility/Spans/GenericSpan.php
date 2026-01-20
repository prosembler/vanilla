<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Utility\Spans;

use Vanilla\Utility\Timers;

/**
 * A generic span for tracking anything.
 */
class GenericSpan extends AbstractSpan
{
    public function finish(array $data = []): AbstractSpan
    {
        return parent::finishInternal($data);
    }
}
