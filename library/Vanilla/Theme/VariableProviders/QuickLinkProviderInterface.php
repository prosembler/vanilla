<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Theme\VariableProviders;

/**
 * Interface to implement to provide custom default quick-links.
 */
interface QuickLinkProviderInterface
{
    /**
     * Provide some quick links.
     *
     * @return QuickLink[]
     */
    public function provideQuickLinks(): array;
}
