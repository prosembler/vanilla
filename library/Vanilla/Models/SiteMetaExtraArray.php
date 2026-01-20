<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Models;

/**
 * Site meta extra implementation for a simple array.
 */
class SiteMetaExtraArray extends SiteMetaExtra
{
    /** @var array */
    private $value;

    /**
     * Constructor.
     *
     * @param array $value
     */
    public function __construct(array $value = [])
    {
        $this->value = $value;
    }

    /**
     * @return array
     */
    public function getValue(): array
    {
        return $this->value;
    }
}
