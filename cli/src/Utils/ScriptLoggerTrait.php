<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Cli\Utils;

trait ScriptLoggerTrait
{
    public function logger(): SimpleScriptLogger
    {
        /** @var SimpleScriptLogger $logger */
        static $logger = null;
        if ($logger === null) {
            $logger = new SimpleScriptLogger();
        }
        return $logger;
    }
}
