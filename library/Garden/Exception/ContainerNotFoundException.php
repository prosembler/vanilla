<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Exception;

use Interop\Container\Exception\NotFoundException;

class ContainerNotFoundException extends \Exception implements NotFoundException
{
}
