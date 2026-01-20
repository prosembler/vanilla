/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React from "react";
import { storyBookClasses, storyBookVariables } from "@library/storybook/StoryBookStyles";
import { negative } from "@library/styles/styleHelpers";

/**
 * Separator, for react storybook.
 */
export function StoryFullPage(props) {
    const classes = storyBookClasses();
    return <div className={classes.fullPage}>{props.children}</div>;
}
