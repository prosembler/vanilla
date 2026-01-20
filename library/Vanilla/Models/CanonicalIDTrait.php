<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Models;

/**
 * Trait for generating localized IDs for records on a model.
 */
trait CanonicalIDTrait
{
    /**
     * Generate a localized ID of for the record.
     *
     * @param int $recordID
     * @param string $locale
     *
     * @return string The localized ID.
     */
    public function getCanonicalID(int $recordID, string $locale): string
    {
        return $this->getTable() . "_" . $recordID . "_" . $locale;
    }
}
