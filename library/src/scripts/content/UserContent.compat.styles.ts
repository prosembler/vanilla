/**
 *
 */

import { injectGlobal } from "@emotion/css";
import { userContentMixin } from "@library/content/UserContent.styles";

export const userContentCompatCSS = () => {
    injectGlobal({
        ".userContent.userContent, .UserContent.UserContent": {
            ...userContentMixin(),
        },
    });
};
