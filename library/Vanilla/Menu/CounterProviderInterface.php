<?php
/**
 */

namespace Vanilla\Menu;

/**
 * Counter provider interface
 */
interface CounterProviderInterface
{
    /**
     * Get menu counters.
     *
     * @return Counter[]
     */
    public function getMenuCounters(): array;
}
