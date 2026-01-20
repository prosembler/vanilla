<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\JSON;

final class InvalidSpecException extends \Exception {

    /**
     * InvalidSpecException constructor.
     *
     * @param string $message The error message.
     */
    public function __construct(string $message) {
        parent::__construct($message, 500);
    }
}
