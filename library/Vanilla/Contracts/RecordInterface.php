<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Contracts;

/**
 * Interface for a record.
 */
interface RecordInterface
{
    /**
     * @return string
     */
    public function getRecordType(): string;

    /**
     * @return int
     */
    public function getRecordID(): int;
}
