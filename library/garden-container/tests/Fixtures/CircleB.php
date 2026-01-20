<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container\Tests\Fixtures;

class CircleB
{
    public $ref;

    public function __construct(CircleC $c)
    {
        $this->ref = $c;
    }
}
