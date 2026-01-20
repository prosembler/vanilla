<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Formatting\Exception;

/**
 * Exception thrown when looking up a format that has not been registered.
 */
class FormatterNotFoundException extends \Garden\Web\Exception\ServerException
{
}
