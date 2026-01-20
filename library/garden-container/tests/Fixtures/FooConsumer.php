<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container\Tests\Fixtures;

class FooConsumer
{
    public $foo;

    public function __construct(FooAwareInterface $foo)
    {
        $this->foo = $foo;
    }
}
