<?php
/**
 * @author Dani M. <dani.m@vanillaforums.com>
 * @author Isis Graziatto <isis.g@vanillaforums.com>
 */

namespace Vanilla\Formatting\Html\Processor;

use Vanilla\Formatting\Html\DomUtils;
use Vanilla\Formatting\Html\HtmlDocument;

/**
 * Processor of DomUtils::stripEmbeds()
 */
class StripEmbedsProcessor extends HtmlProcessor
{
    /**
     * Process the HTML document.
     *
     * @param HtmlDocument $document
     * @return HtmlDocument
     */
    public function processDocument(HtmlDocument $document): HtmlDocument
    {
        $this->applyStripEmbeds($document);
        return $document;
    }

    /**
     * Apply DomUtils::stripEmbeds()
     *
     * @param HtmlDocument $document
     */
    public function applyStripEmbeds(HtmlDocument $document)
    {
        DomUtils::stripEmbeds($document->getDom());
    }
}
