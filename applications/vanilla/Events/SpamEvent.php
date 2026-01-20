<?php
/**
 * @author Andrew Keller <akeller@higherlogic.com>
 */

namespace Vanilla\Community\Events;

use Vanilla\Forum\Models\SpamReport;

class SpamEvent
{
    public function __construct(public SpamReport $spamReport)
    {
    }
}
