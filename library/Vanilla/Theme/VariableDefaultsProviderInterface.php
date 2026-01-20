<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Theme;

/**
 * Interface for providing variables on a theme.
 */
interface VariableDefaultsProviderInterface
{
    /**
     * Get variables to include with a theme.
     *
     * @return array
     */
    public function getVariableDefaults(): array;
}
