<?php
/**
 */

namespace Vanilla\Metadata\Parser;

use DOMDocument;

interface Parser
{
    /**
     * Parse a document for metadata.
     *
     * @param DOMDocument $document
     * @return array
     */
    public function parse(DOMDocument $document): array;
}
