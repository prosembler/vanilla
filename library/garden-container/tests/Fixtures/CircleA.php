<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container\Tests\Fixtures;

class CircleA
{
    public $ref;

    public function __construct(CircleB $b)
    {
        $this->ref = $b;
    }
}
