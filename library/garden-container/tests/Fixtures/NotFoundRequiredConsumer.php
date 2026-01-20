<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container\Tests\Fixtures;

class NotFoundRequiredConsumer
{
    public $foo;
    public $configValue;

    public function __construct(SomeNonExistantInterface $foo, $configValue)
    {
        $this->foo = $foo;
        $this->configValue = $configValue;
    }
}
