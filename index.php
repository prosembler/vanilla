<?php
/**
 * Application Gateway.
 *
 * @package Core
 * @since 2.0
 */

// Report and track all errors.
use Vanilla\Utility\Timers;

error_reporting(E_ALL);
ini_set("display_errors", 0);
ini_set("track_errors", 1);
set_time_limit(30);

ob_start();

// Minimal environment needed to use most of Vanilla's framework.
require_once __DIR__ . "/environment.php";
define("APPLICATION_VERSION", '2026.00');

// Disable Phar stream
stream_wrapper_unregister("phar");

// Require the bootstrap to configure the application.
require_once __DIR__ . "/bootstrap.php";

$timers = \Gdn::getContainer()->get(Timers::class);

// Create and configure the dispatcher.
$dispatchStartTimer = $timers->startGeneric("start-dispatcher");
$dispatcher = Gdn::dispatcher();

// Process the request.
$dispatcher->start();
$dispatchStartTimer->finish();
$dispatcher->dispatch();
