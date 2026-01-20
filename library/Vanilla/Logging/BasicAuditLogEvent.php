<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Logging;

/**
 * Abstract audit log event adding
 */
abstract class BasicAuditLogEvent implements AuditLogEventInterface
{
    use BasicAuditLogTrait;
}
