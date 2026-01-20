/**
 * Compatibility styles, using the color variables.
 *
 */
import { Mixins } from "@library/styles/Mixins";
import { injectGlobal } from "@emotion/css";

export const mixinClickInput = (selector: string, overwriteColors?: {}, overwriteSpecial?: {}) => {
    const linkColors = Mixins.clickable.itemState(overwriteColors, overwriteSpecial);

    injectGlobal({
        [selector]: { ...linkColors },
    });
};
