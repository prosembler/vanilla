<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container;

use Psr\Container\ContainerExceptionInterface;

/**
 * Represents the base exception for all {@link Container} exceptions.
 */
class ContainerException extends \Exception implements ContainerExceptionInterface
{
}
