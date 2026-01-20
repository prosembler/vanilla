<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

use Vanilla\Addons\Participated\ParticipatedQuickLinksProvider;
use Vanilla\Theme\VariableProviders\QuickLinksVariableProvider;

\Gdn::getContainer()
    ->rule(QuickLinksVariableProvider::class)
    ->addCall("addQuickLinkProvider", [new \Garden\Container\Reference(ParticipatedQuickLinksProvider::class)]);
