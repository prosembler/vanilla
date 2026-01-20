/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { SearchDomainLoadable } from "@library/search/SearchDomainLoadable";

const PLACES_SEARCH_DOMAIN = new SearchDomainLoadable(
    "places",
    () => import(/* webpackChunkName: "searchDomain/places" */ "./PlacesSearchDomain.loadable"),
);
export default PLACES_SEARCH_DOMAIN;
