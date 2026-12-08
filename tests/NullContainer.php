<?php
/**
 * @author Alexandre (DaazKu) Chouinard <alexandre.c@vanillaforums.com>
 */

namespace VanillaTests;

class NullContainer extends \Garden\Container\Container
{
    /**
     * NullContainer constructor.
     */
    public function __construct()
    {
    }

    /**
     * Make sure that we fail!
     * @inheritdoc
     */
    public function rule($id)
    {
        trigger_error(
            "NullContainer is being called which means that the bootstrapping process failed somewhere.",
            E_USER_ERROR
        );
        return $this;
    }

    /**
     * Make sure that we fail!
     */
    public function getArgs($id, array $args = []): mixed
    {
        throw new \Exception(
            "NullContainer is being called which means that the bootstrapping process failed somewhere."
        );
    }
}
