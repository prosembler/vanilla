<?php
/**
 * @author Richard Flynn <richard.flynn@vanillaforums.com>
 */

namespace VanillaTests\Library\Core;

use PHPUnit\Framework\TestCase;

/**
 * Tests for validateUrlString().
 */

class ValidateUrlStringTest extends TestCase
{
    /**
     * Test with valid string.
     */
    public function testWithValidString()
    {
        $actual = validateUrlString("this-is-a-valid-string");
        $expected = true;
        $this->assertSame($expected, $actual);
    }

    /**
     * Test with invalid string.
     */
    public function testWithInvalidString()
    {
        $actual = validateUrlString("i-think-thi]-i]-not-a-valid-[tring");
        $expected = false;
        $this->assertSame($expected, $actual);
    }
}
