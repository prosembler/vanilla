/**
 */

import React from "react";
import { ThemeInputText } from "@library/forms/themeEditor/ThemeInputText";

export function CustomFontFamily() {
    return <ThemeInputText varKey={"global.fonts.customFont.name"} />;
}
