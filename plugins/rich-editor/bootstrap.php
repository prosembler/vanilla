<?php
/**
 * @author Maneesh Chiba <maneesh.chiba@vanillaforums.com>
 */

use Vanilla\Models\SiteMeta;

\Gdn::getContainer()
    ->rule(SiteMeta::class)
    ->addCall("addExtra", [new \Garden\Container\Reference(RichEditorSiteMetaExtra::class)]);
