/*
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import { color, ColorHelper } from "csx";
import { ColorsUtils } from "./ColorsUtils";

export const ensureColorHelper = (colorValue: string | ColorHelper) => {
    return typeof colorValue === "string" ? color(colorValue) : colorValue;
};

// Left in for backwards compatibility with custom themes.
export const colorOut = (...args) => {
    return ColorsUtils.colorOut(...args);
};
