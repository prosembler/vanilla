<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Auth;

/**
 * Class AdHocAuth401Exception
 */
class AdHocAuth401Exception extends AdHocAuthException
{
    /**
     * AdHocAuth401Exception constructor
     *
     * @param string $message
     * @param int $code
     * @param array $context
     */
    public function __construct(
        string $message = "Invalid Token",
        int $code = 401,
        array $context = ["description" => "AdHocAuth - Invalid Token"]
    ) {
        parent::__construct($message, $code, $context);
    }
}
