<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Auth;

/**
 * Class AdHocAuth403Exception
 */
class AdHocAuth403Exception extends AdHocAuthException
{
    /**
     * AdHocAuth403Exception constructor
     *
     * @param string $message
     * @param int $code
     * @param array $context
     */
    public function __construct(
        string $message = "Forbidden Error",
        int $code = 403,
        array $context = ["description" => "AdHocAuth - Missing Token"]
    ) {
        parent::__construct($message, $code, $context);
    }
}
