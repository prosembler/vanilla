<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Vanilla\Dashboard\Models;

/**
 * For internal use.
 */
class ShortCircuitException extends \Exception
{
    /**
     * ShortCircuitException constructor.
     */
    public function __construct()
    {
        parent::__construct("Short Circuit", 500);
    }
}
