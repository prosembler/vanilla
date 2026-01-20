/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { SearchDomainLoadable } from "@library/search/SearchDomainLoadable";

const MEMBERS_SEARCH_DOMAIN = new SearchDomainLoadable(
    "members",
    () => import(/* webpackChunkName: "searchDomain/members" */ "./MembersSearchDomain.loadable"),
);

export default MEMBERS_SEARCH_DOMAIN;
