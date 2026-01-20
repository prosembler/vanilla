/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React, { useEffect } from "react";
import { storyBookClasses } from "@library/storybook/StoryBookStyles";
import { clearUniqueIDCache } from "@library/utility/idUtils";
import { DeviceProvider } from "@library/layout/DeviceContext";
import { MemoryRouter, Route } from "react-router";

export interface IStoryHeadingProps {
    depth?: number;
    children: React.ReactNode;
    separator?: boolean;
}

/**
 * Heading component, for react storybook.
 */
export function StoryContent(props: IStoryHeadingProps) {
    useEffect(() => {
        // Ensure consistent IDs in every storybook render.
        clearUniqueIDCache();
    }, []);
    const classes = storyBookClasses.useAsHook();
    return (
        <DeviceProvider>
            <MemoryRouter>
                <div className={classes.contentBg}>
                    <div className={classes.content}>{props.children}</div>
                </div>
            </MemoryRouter>
        </DeviceProvider>
    );
}
