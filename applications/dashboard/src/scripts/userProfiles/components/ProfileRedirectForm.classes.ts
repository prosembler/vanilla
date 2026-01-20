/**
 * @author Maneesh Chiba <maneesh.chiba@vanillaforums.com>
 */

import { css } from "@emotion/css";
import { globalVariables } from "@library/styles/globalStyleVars";
import { Mixins } from "@library/styles/Mixins";
import { Variables } from "@library/styles/Variables";

export const ProfileRedirectFormClasses = () => {
    const globalVars = globalVariables();
    return {
        formFooter: css({
            display: "flex",
            justifyContent: "flex-end",
            ...Mixins.padding(
                Variables.spacing({
                    vertical: globalVars.spacer.size,
                }),
            ),
        }),
    };
};
