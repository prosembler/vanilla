<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Models;

use Vanilla\Contracts\RecordInterface;

/**
 * Generic record for a given type.
 */
class GenericRecord implements RecordInterface
{
    /** @var string */
    private $recordType;

    /** @var int */
    private $recordID;

    /**
     * Constructor.
     *
     * @param string $recordType
     * @param int $recordID
     */
    public function __construct(string $recordType, int $recordID)
    {
        $this->recordType = $recordType;
        $this->recordID = $recordID;
    }

    /**
     * @inheritdoc
     */
    public function getRecordType(): string
    {
        return $this->recordType;
    }

    /**
     * @inheritdoc
     */
    public function getRecordID(): int
    {
        return $this->recordID;
    }
}
