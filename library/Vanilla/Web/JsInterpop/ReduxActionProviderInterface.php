<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Web\JsInterpop;

/**
 * Interface for lazily generating redux actions.
 *
 * This is useful if you want to lazily create actions for a controller through some container configuration.
 */
interface ReduxActionProviderInterface
{
    /**
     * @return ReduxAction[]
     */
    public function createActions(): array;
}
