/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React from "react";
import { storyBookClasses } from "@library/storybook/StoryBookStyles";

interface IProps {
    href: string;
    children: React.ReactNode;
    newTab?: boolean;
}

/**
 * Separator, for react storybook.
 */
export function StoryLink(props: IProps) {
    const classes = storyBookClasses();
    return (
        <a href={props.href} target={props.newTab ? "_blank" : undefined} rel="noopener" className={classes.link}>
            {props.children}
        </a>
    );
}
