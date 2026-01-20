/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import React from "react";

export type IDashboardFormStyle = {
    compact?: boolean;
    forceVerticalLabels?: boolean;
    groupTag?: "li" | "div";
};

export const DashboardFormStyleContext = React.createContext<IDashboardFormStyle>({
    compact: false,
    forceVerticalLabels: false,
    groupTag: "li",
});

export function useDashboardFormStyle() {
    return React.useContext(DashboardFormStyleContext);
}
