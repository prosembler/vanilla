<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

namespace Vanilla\Analytics;

use Garden\Web\Data;

/**
 * Implement this to decorate a trackable record.
 */
interface TrackableDecoratorInterface
{
    /**
     * Implement this method to decorate a trackable record.
     *
     * @param Data $record
     * @return Data
     */
    public function decorateTrackableRecord(Data $record): Data;
}
