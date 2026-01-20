<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Navigation;

use Vanilla\Contracts\RecordInterface;

/**
 * Some class that can map breadcrumbs to records.
 */
interface BreadcrumbProviderInterface
{
    /**
     * Get a breadcrumb array for a particular record.
     *
     * @param RecordInterface $record
     * @param string|null $locale
     *
     * @return Breadcrumb[]
     */
    public function getForRecord(RecordInterface $record, string|null $locale = null): array;

    /**
     * Get the record type that the provider works for.
     *
     * @return string[]
     */
    public static function getValidRecordTypes(): array;
}
