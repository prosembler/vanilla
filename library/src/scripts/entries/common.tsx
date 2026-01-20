/**
 * @author Mihran Abrahamian <mabrahamian@higherlogic.com>
 */

import { SearchService } from "@library/search/SearchService";
import COMMUNITY_SEARCH_SOURCE from "@library/search/CommunitySearchSource";

SearchService.addSource(COMMUNITY_SEARCH_SOURCE);
