/**
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React, { ElementType } from "react";
import { visibility } from "@library/styles/styleHelpers";
import classNames from "classnames";

interface IProps extends React.HTMLAttributes<HTMLDivElement> {
    children: React.ReactNode;
    tag?: ElementType;
}

/**
 * Children of component only visible to screen readers
 */
export default class ScreenReaderContent extends React.PureComponent<IProps> {
    public render() {
        const Tag = (this.props.tag || "div") as "div";
        return (
            <Tag {...this.props} className={classNames(visibility().visuallyHidden, "sr-only")}>
                {this.props.children}
            </Tag>
        );
    }
}
