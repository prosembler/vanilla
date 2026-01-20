<?php
/**
 * @author Adam Charron <acharron@higherlogic.com>
 */

namespace Vanilla\Web\JsInterpop;

interface ReactQueryPreloadProvider
{
    /**
     * Create the preloaded queries.
     *
     * It's recommend to do the fetching here.
     *
     * @return PreloadedQuery[]
     */
    public function createQueries(): array;
}
