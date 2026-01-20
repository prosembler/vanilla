/*
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import * as React from "react";
import { ISearchOptionProvider, IWithSearchProps } from "./SearchContext";

export class MockSearchData implements ISearchOptionProvider {
    autocomplete() {
        return Promise.resolve([
            {
                value: "AAAAAAAAAAAA",
                label: "AAAAAAAAAAAA",
            },
            {
                value: "BBBBBBBBBBBB",
                label: "BBBBBBBBBBBB",
            },
            {
                value: "CCCCCCCCCCC",
                label: "CCCCCCCCCCC",
            },
        ]);
    }

    makeSearchUrl() {
        return "#";
    }
}
