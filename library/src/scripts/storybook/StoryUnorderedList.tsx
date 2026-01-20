/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React from "react";
import { storyBookClasses } from "@library/storybook/StoryBookStyles";

interface IProps {
    children: JSX.Element;
}

/**
 * Separator, for react storybook.
 */
export function StoryUnorderedList(props: IProps) {
    const classes = storyBookClasses();
    return <ul className={classes.unorderedList}>{props.children}</ul>;
}
