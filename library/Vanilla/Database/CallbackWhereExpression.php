<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Database;

/**
 * Use this in a where expression to perform pass a complicated where expression through a where array call.
 */
class CallbackWhereExpression
{
    /** @var callable(\Gdn_SQLDriver $sql): void */
    public $callback;

    /**
     * @param callable(\Gdn_SQLDriver $sql): void $callback
     */
    public function __construct(callable $callback)
    {
        $this->callback = $callback;
    }
}
