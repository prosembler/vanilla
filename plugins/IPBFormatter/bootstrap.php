<?php
/**
 */

use Vanilla\Formatting\FormatService;
use IPBFormatter\Formats\IPBFormat;
use IPBFormatter\Formatter;
use Garden\Container\Reference;

$container = Gdn::getContainer();

$container
    ->rule(FormatService::class)
    ->addCall("registerFormat", [IPBFormat::FORMAT_KEY, new Reference(IPBFormat::class)]);

$container
    ->rule(Formatter::class)
    ->addAlias("IPBFormatter")
    ->addAlias("ipbFormatter")
    ->setShared(true);
