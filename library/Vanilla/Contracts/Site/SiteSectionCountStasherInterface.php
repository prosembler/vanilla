<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Contracts\Site;

/**
 * Interface for stashing counts related to a site section.
 */
interface SiteSectionCountStasherInterface
{
    /**
     * Save counts for a site section somewhere.
     *
     * @param SiteSectionInterface $siteSection The site section.
     * @param array $counts The counts.
     */
    public function stashCountsForSiteSection(SiteSectionInterface $siteSection, array $counts): void;
}
