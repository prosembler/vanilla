<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Logging;

/**
 * Interface for an audit event with a parent.
 *
 * The logger will ensure the parent event is created and this is a child of it.
 */
interface AuditEventWithParentInterface extends AuditLogEventInterface
{
    /**
     * @return AuditLogEventInterface
     */
    public function getParentAuditEvent(): AuditLogEventInterface;
}
