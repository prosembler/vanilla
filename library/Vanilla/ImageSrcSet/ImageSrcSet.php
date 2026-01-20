<?php
/**
 * @author David Barbier <dbarbier@higherlogic.com>
 */

namespace Vanilla\ImageSrcSet;

/**
 * A serializable image srcset.
 */
class ImageSrcSet implements \JsonSerializable
{
    /** @var array */
    private $data;

    /**
     * Add an image url to the serializable data array.
     *
     * @param int $size
     * @param string $url
     * @return void
     */
    public function addUrl(int $size, string $url): void
    {
        $this->data[$size] = $url;
    }

    /**
     * @inheritdoc
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize(): ?array
    {
        return $this->data ?? null;
    }
}
