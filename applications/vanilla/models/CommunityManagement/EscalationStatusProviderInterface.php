<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Forum\Models\CommunityManagement;

interface EscalationStatusProviderInterface
{
    /**
     * Get the ID of the status.
     *
     * @return string
     */
    public function getStatusID(): string;

    /**
     * Get the translation code used for the escalation status label.
     *
     * @return string
     */
    public function getStatusLabelCode(): string;
}
