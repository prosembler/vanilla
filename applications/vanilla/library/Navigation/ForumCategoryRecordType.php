<?php
/**
 */

namespace Vanilla\Forum\Navigation;

use Vanilla\Contracts\RecordInterface;

/**
 * An instance of a forum category.
 */
class ForumCategoryRecordType implements RecordInterface
{
    const TYPE = "category";

    /** @var int */
    private $categoryID;

    /**
     * Constructor.
     *
     * @param int $categoryID
     */
    public function __construct(int $categoryID)
    {
        $this->categoryID = $categoryID;
    }

    /**
     * @inheritdoc
     */
    public function getRecordID(): int
    {
        return $this->categoryID;
    }

    /**
     * @inheritdoc
     */
    public function getRecordType(): string
    {
        return self::TYPE;
    }
}
