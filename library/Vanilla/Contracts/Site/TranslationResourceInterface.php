<?php
/**
 * @author Alexander Kim <alexander.k@vanillaforums.com>
 */

namespace Vanilla\Contracts\Site;

/**
 * Interface TranslationResourceInterface
 */
interface TranslationResourceInterface
{
    /**
     * Returns translation resource key (url-code)
     *
     * @return string
     */
    public function resourceKey(): string;

    /**
     * Returns translation resource model record (to initialize)
     *
     * @return array
     */
    public function resourceRecord(): array;

    /**
     * Notify resource model about translation happened
     *
     * @param TranslationItem $translationItem
     */
    public function notify(TranslationItem $translationItem);
}
