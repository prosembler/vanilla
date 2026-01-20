<?php
/**
 * @author Andrew Keller <akeller@higherlogic.com>
 */

namespace Vanilla\Forum\Models;

class SpamReport
{
    public function __construct(
        public string $recordType,
        public ?string $insertUserName,
        public ?string $insertUserEmail,
        public string $bodyPlainText,
        public ?string $insertIPAddress,
        public ?string $url
    ) {
    }
}
