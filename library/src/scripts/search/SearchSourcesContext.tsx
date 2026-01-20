/**
 */

import { ISearchSource } from "@library/search/searchTypes";
import React, { useContext } from "react";
import { SearchService } from "@library/search/SearchService";

interface ISearchSourcesContext {
    sources: ISearchSource[];
}

export function useSearchSources() {
    return useContext(
        React.createContext<ISearchSourcesContext>({
            sources: SearchService.sources,
        }),
    );
}
