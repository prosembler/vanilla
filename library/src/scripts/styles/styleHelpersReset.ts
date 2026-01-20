/*
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import { CSSObject } from "@emotion/serialize";
import { Property } from "csstype";
import { important } from "csx";

export const appearance = (value: Property.Appearance = "none", isImportant: boolean = false): CSSObject => {
    const val = (isImportant ? important(value) : value) as any;
    return {
        WebkitAppearance: val,
        MozAppearance: val,
        appearance: val,
    };
};
