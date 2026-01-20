<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Site;

use Garden\Schema\Schema;
use Vanilla\Contracts\Site\SiteSectionInterface;
use Vanilla\Contracts\Site\SiteSectionProviderInterface;
use Vanilla\Forms\FieldMatchConditional;

/**
 * Class for dealing with sections of a site.
 *
 * @see SectionInterface
 */
class SingleSiteSectionProvider implements SiteSectionProviderInterface
{
    /** @var DefaultSiteSection */
    private $defaultSite;

    /**
     * DI.
     *
     * @param DefaultSiteSection $defaultSite
     */
    public function __construct(DefaultSiteSection $defaultSite)
    {
        $this->defaultSite = $defaultSite;
    }

    /**
     * @param string|null $locale
     * @inheritdoc
     */
    public function getDefaultSiteSection(): ?SiteSectionInterface
    {
        return $this->defaultSite;
    }

    /**
     * @inheritdoc
     */
    public function getAll(): array
    {
        return [$this->defaultSite];
    }

    /**
     * @param string|null $locale
     * @inheritdoc
     */
    public function getCurrentSiteSection(): ?SiteSectionInterface
    {
        return null;
    }

    /**
     * @inheritdoc
     */
    public function getSiteSectionIDSchema(?FieldMatchConditional $conditional): ?Schema
    {
        return null;
    }
}
