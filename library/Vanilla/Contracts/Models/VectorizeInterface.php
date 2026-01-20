<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Vanilla\Contracts\Models;

/**
 * Models implement this interface to signify they can be vectorized.
 */
interface VectorizeInterface
{
    /**
     * Get the name of the table.
     *
     * @return string
     */
    public function getTableName(): string;
}
