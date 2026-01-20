<?php
/**
 * @author Eduardo Garcia Julia <eduardo.garciajulia@vanillaforums.com>
 */

namespace Vanilla\Scheduler\Auth;

/**
 * Class AdHocAuth412Exception
 */
class AdHocAuth412Exception extends AdHocAuthException
{
    /**
     * AdHocAuth412Exception constructor
     *
     * @param string $message
     * @param int $code
     * @param array $context
     */
    public function __construct(
        string $message = "Precondition Failed",
        int $code = 412,
        array $context = ["description" => "AdHocAuth - Missing Token Configuration"]
    ) {
        parent::__construct($message, $code, $context);
    }
}
