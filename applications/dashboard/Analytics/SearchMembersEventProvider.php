<?php
/**
 * @author Richard Flynn <rflynn@higherlogic.com>
 */

use Vanilla\Analytics\EventProviderInterface;
use Vanilla\Dashboard\Events\SearchMembersEvent;

/**
 * Provider for search members events.
 */
class SearchMembersEventProvider implements EventProviderInterface
{
    /**
     * @inheritdoc
     */
    public function getEvent(array $body): object
    {
        $schema = new BaseTrackableSearchSchema();
        $validatedBody = $schema->validate($body);
        return new SearchMembersEvent($validatedBody);
    }

    /**
     * @inheritdoc
     */
    public function canHandleRequest(array $body): bool
    {
        $type = $body["type"] ?? null;
        $domain = $body["domain"] ?? null;
        return $type && $domain && strtolower($type) === "search" && strtolower($domain) === "members";
    }
}
