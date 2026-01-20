<?php
/**
 * @author Alexander Kim <alexander.k@vanillaforums.com>
 */

namespace Vanilla\Contracts\Site;

/**
 * Provider for applications.
 */
interface ApplicationProviderInterface
{
    /**
     * Returns all applications of the site.
     *
     * @return ApplicationInterface[]
     */
    public function getAll(): array;

    /**
     * Returns all application reserved slugs.
     *
     * @return string[]
     */
    public function getReservedSlugs(): array;

    /**
     * Register an application.
     *
     * @param ApplicationInterface $application
     * @return $this
     */
    public function add(ApplicationInterface $application): self;
}
