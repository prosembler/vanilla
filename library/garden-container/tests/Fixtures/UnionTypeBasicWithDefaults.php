<?php

/**
 * @author Sooraj FRancis <sfrancis@vanillaforums.com>
 */

namespace Garden\Container\Tests\Fixtures;

class UnionTypeBasicWithDefaults
{
    public int|float $a;
    public string $b;

    public function __construct(int|float $a = 2, string $b = "hello")
    {
        $this->a = $a;
        $this->b = $b;
    }
}
