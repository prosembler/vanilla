<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Vanilla\Dashboard\Models;

/**
 * Trait AttachmentServiceTrait
 */
trait AttachmentServiceTrait
{
    /**
     * Get the attachment service.
     *
     * @return AttachmentService
     */
    public function attachmentService(): AttachmentService
    {
        return \Gdn::getContainer()->get(AttachmentService::class);
    }
}
