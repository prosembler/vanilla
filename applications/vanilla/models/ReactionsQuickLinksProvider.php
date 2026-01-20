<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Forum\Models;

use Vanilla\Theme\VariableProviders\QuickLink;
use Vanilla\Theme\VariableProviders\QuickLinkProviderInterface;

/**
 * Provide quicklinks.
 */
class ReactionsQuickLinksProvider implements QuickLinkProviderInterface
{
    /**
     * Provide some quick links.
     *
     * @return QuickLink[]
     */
    public function provideQuickLinks(): array
    {
        if (\Gdn::config("Vanilla.Reactions.ShowBestOf")) {
            return [new QuickLink(t("Best Of"), "/bestof", null)];
        }
        return [];
    }
}
