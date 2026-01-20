<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container\Tests\Fixtures;

class CircleC
{
    public $ref;

    public function __construct(CircleA $a)
    {
        $this->ref = $a;
    }
}
