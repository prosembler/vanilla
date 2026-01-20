<?php
/**
 */

namespace Vanilla\Analytics;

/**
 * For tracking groups/events.
 */
interface TrackableLegacyControllerInterface
{
    /**
     * Get trackable data from groups/events.
     *
     * @return array|null
     */
    public function getTrackableData(): array;
}
