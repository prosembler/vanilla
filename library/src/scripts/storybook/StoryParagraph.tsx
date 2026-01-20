/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React from "react";
import Paragraph, { IParagraphProps } from "@library/layout/Paragraph";
import classNames from "classnames";
import { storyBookClasses } from "@library/storybook/StoryBookStyles";

interface IProps extends IParagraphProps {}

/**
 * Separator, for react storybook.
 */
export function StoryParagraph(props: IProps) {
    const classes = storyBookClasses();
    return <Paragraph {...props} className={classNames(props.className, classes.paragraph)} />;
}
