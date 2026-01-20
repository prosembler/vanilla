/**
 */

import { styleFactory } from "@library/styles/styleUtils";
import { useThemeCache } from "@library/styles/themeCache";

export const numberFormattedClasses = useThemeCache(() => {
    const style = styleFactory("numberFormatter");

    const root = style({
        textDecoration: "inherit",
    });

    return { root };
});
