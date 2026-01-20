<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Vanilla\Cache;

/**
 * PSR-16 invalid argument exception.
 */
class InvalidArgumentException extends CacheException implements \Psr\SimpleCache\InvalidArgumentException {

}
