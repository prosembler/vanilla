<?php
/**
 * @author Olivier Lamy-Canuel <olamy-canuel@higherlogic.com>
 */

namespace Vanilla\Dashboard\Models;

use Gdn;
use Vanilla\Logging\ErrorLogger;
use Vanilla\Models\SiteMetaExtra;

/**
 * Extra site meta for attachments.
 */
class AttachmentMeta extends SiteMetaExtra
{
    /**
     * @return array
     */
    public function getValue(): array
    {
        $attachmentService = \Gdn::getContainer()->get(AttachmentService::class);
        return [
            "externalAttachments" => $attachmentService->getCatalog(),
        ];
    }
}
