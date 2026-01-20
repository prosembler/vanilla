<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Models;

/**
 * Class for getting extra site meta information.
 */
abstract class SiteMetaExtra
{
    /**
     * @return array
     */
    abstract public function getValue(): array;
}
