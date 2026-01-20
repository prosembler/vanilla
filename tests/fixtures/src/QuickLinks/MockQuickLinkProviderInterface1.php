<?php
/**
 */

namespace VanillaTests\Fixtures\QuickLinks;

use Vanilla\Theme\VariableProviders\QuickLink;
use Vanilla\Theme\VariableProviders\QuickLinkProviderInterface;

/**
 * Class MockQuickLinkProviderInterface1
 *
 * @package VanillaTests\Fixtures\QuickLinks
 */
class MockQuickLinkProviderInterface1 implements QuickLinkProviderInterface
{
    /**
     * Provide some quick links.
     *
     * @return QuickLink[]
     */
    public function provideQuickLinks(): array
    {
        return [new QuickLink("Mock Quick Link 1", "/mockQuickLink1")];
    }
}
