<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Hydrate\Exception;

/**
 * An exception for when a middleware that hasn't been registered is requested.
 */
class MiddlewareNotFoundException extends HydrateException {
    /**
     * MiddlewareNotFoundException constructor.
     * @param string $message
     */
    public function __construct($message = "") {
        parent::__construct($message, 404);
    }
}
