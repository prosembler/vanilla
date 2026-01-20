/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import COMMUNITY_SEARCH_SOURCE from "@library/search/CommunitySearchSource";
import { onReady } from "@library/utility/appUtils";
import DISCUSSIONS_SEARCH_DOMAIN from "@vanilla/addon-vanilla/search/DiscussionsSearchDomain";

onReady(() => {
    COMMUNITY_SEARCH_SOURCE.addDomain(DISCUSSIONS_SEARCH_DOMAIN);
});
