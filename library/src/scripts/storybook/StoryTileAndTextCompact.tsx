/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React from "react";
import { IStoryTileAndTextProps, StoryTileAndText } from "@library/storybook/StoryTileAndText";
import { ColorHelper } from "csx";

interface IProps extends IStoryTileAndTextProps {
    backgroundColor?: ColorHelper;
}

/**
 * Separator, for react storybook.
 */
export function StoryTileAndTextCompact(props: IProps) {
    return (
        <StoryTileAndText {...props} compact={true}>
            {props.children}
        </StoryTileAndText>
    );
}
