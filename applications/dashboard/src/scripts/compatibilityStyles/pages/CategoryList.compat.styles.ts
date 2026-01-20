/**
 * Compatibility styles, using the color variables.
 *
 */

import { categoryListVariables } from "@library/categoriesWidget/CategoryList.variables";
import { globalVariables } from "@library/styles/globalStyleVars";
import { MixinsFoundation } from "@library/styles/MixinsFoundation";

export const categoryListCompatCSS = () => {
    const globalVars = globalVariables();
    const vars = categoryListVariables();

    MixinsFoundation.contentBoxes(vars.contentBoxes, "CategoryList");
    MixinsFoundation.contentBoxes(vars.panelBoxes, "CategoryList", ".Panel");
};
