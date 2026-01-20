<?php
/**
 * @author Alexander Kim <alexander.k@vanillaforums.com>
 */

namespace Vanilla\Contracts\Site;

/**
 * Interface representing application.
 */
interface ApplicationInterface
{
    /**
     * Get the application name.
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the list of reserved slugs managed by this application only.
     *
     * @return string[]
     */
    public function getReservedSlugs(): array;
}
