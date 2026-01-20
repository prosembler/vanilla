/**
 * @author Mihran Abrahamian <mihran.abrahamian@vanillaforums.com>
 */

import { useThemeCache } from "@library/styles/themeCache";
import { css } from "@emotion/css";
import { Mixins } from "@library/styles/Mixins";

export const actsAsCheckboxClasses = useThemeCache(() => {
    const label = css({
        ...Mixins.margin({
            all: 0,
        }),
        cursor: "pointer",
        lineHeight: 0,
    });

    const checkbox = css({
        ...Mixins.absolute.srOnly(),
    });

    return {
        label,
        checkbox,
    };
});
