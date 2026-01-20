<?php
/**
 * @author Andrew Keller <akeller@higherlogic.com>
 */

namespace Vanilla\Formatting\Rich2\Nodes;

use Vanilla\Utility\HtmlUtils;

class Anchor extends AbstractNode
{
    const TYPE_KEY = "a";

    /**
     * @inheritdoc
     */
    protected function getHtmlStart(): string
    {
        $attributes = HtmlUtils::attributes([
            "href" => $this->getUrl(),
            "target" => $this->data["target"] ?? null,
            "rel" => "nofollow noopener ugc",
        ]);
        return "<a $attributes>";
    }

    /**
     * @inheritdoc
     */
    protected function getHtmlEnd(): string
    {
        return "</a>";
    }

    public function getUrl(): ?string
    {
        $url = $this->data["url"] ?? null;
        if (isset($url)) {
            $url = \Gdn_Format::sanitizeUrl($this->data["url"]);
        }
        return $url;
    }

    public function setUrl(string $url)
    {
        $this->data["url"] = $url;
    }

    /**
     * @inheritdoc
     */
    public static function getDefaultTypeName(): string
    {
        return self::TYPE_KEY;
    }
}
