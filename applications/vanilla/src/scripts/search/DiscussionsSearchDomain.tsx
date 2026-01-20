/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { SearchDomainLoadable } from "@library/search/SearchDomainLoadable";

const DISCUSSIONS_SEARCH_DOMAIN = new SearchDomainLoadable(
    "discussions",
    () => import(/* webpackChunkName: "searchDomain/discussions" */ "./DiscussionsSearchDomain.loadable"),
);

export default DISCUSSIONS_SEARCH_DOMAIN;
