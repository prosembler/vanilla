<?php
/**
 */

namespace Vanilla\Forms;

/**
 * Interface FormFieldMatchInterface
 *
 * @package Vanilla\Forms
 */
interface FormFieldMatchInterface
{
    /**
     * Get condition array.
     *
     * @return array
     */
    public function getCondition(): array;
}
