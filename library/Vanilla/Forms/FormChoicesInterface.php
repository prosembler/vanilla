<?php
/**
 */

namespace Vanilla\Forms;

/**
 * Interface FormChoicesInterface
 *
 * @package Vanilla\Forms
 */
interface FormChoicesInterface
{
    /**
     * Get all choices.
     *
     * @return array
     */
    public function getChoices(): array;

    /**
     * @return array{options?: array, optionsLookup?: array}
     */
    public function getOptionsData(): array;
}
