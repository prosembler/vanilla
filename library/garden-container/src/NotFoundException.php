<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container;

use Psr\Container\NotFoundExceptionInterface;

/**
 * The exception thrown when an item isn't found in a {@link Container}.
 */
class NotFoundException extends ContainerException implements NotFoundExceptionInterface
{
}
