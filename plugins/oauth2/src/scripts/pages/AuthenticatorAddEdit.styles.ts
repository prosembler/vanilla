/**
 * @author Dominic Lacaille <dominic.lacaille@vanillaforums.com>
 */
import { styleFactory, useThemeCache } from "@library/styles/styleUtils";

export const authenticatorAddEditClasses = useThemeCache(() => {
    const style = styleFactory("authenticatorAddEdit");

    const bodyWrap = style("bodyWrap", {
        overflowX: "hidden",
    });

    return {
        bodyWrap,
    };
});
