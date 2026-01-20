/**
 */

import { css } from "@emotion/css";
import { useThemeCache } from "@library/styles/themeCache";

export const richLinkFormClasses = useThemeCache(() => {
    const separator = css({
        margin: "16px -16px 12px",
    });

    const addLinkButton = css({
        display: "block",
        marginLeft: "auto",
    });

    return { separator, addLinkButton };
});
