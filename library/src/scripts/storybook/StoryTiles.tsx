/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React from "react";
import { globalVariables } from "@library/styles/globalStyleVars";
import { styleUnit } from "@library/styles/styleUnit";
import { storyBookClasses } from "@library/storybook/StoryBookStyles";

interface IProps {
    children: React.ReactNode;
}

/**
 * Separator, for react storybook.
 */
export function StoryTiles(props: IProps) {
    const classes = storyBookClasses();
    return <ul className={classes.tiles}>{props.children}</ul>;
}
