/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { css } from "@emotion/css";
import { srOnlyMixin } from "../utils";

export function customRadioGroupClasses() {
    const input = css({
        ...srOnlyMixin(),
    });
    const accessibleDescription = css({
        ...srOnlyMixin(),
    });

    return { input, accessibleDescription };
}
