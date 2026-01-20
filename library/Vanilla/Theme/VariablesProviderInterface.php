<?php
/**
 */

namespace Vanilla\Theme;

/**
 * Interface for providing variables on a theme.
 */
interface VariablesProviderInterface
{
    /**
     * Get variables to include with a theme.
     *
     * @return array
     */
    public function getVariables(): array;
}
