/*
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import * as React from "react";
import classNames from "classnames";

export interface IProps {
    children: React.ReactNode;
    className?: string;
}

/**
 * Implements Navigation list item
 */
export default class TitleBarListItem extends React.Component<IProps> {
    public render() {
        return <li className={classNames(this.props.className)}>{this.props.children}</li>;
    }
}
