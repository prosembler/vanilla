/*
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

/**
 * @author Adam (charrondev) Charron <adam.c@vanillaforums.com>
 */

import React from "react";
import { richEditorClasses } from "@library/editor/richEditorStyles";

interface IProps {
    icon: JSX.Element;
    className?: string;
}

export class IconForButtonWrap extends React.PureComponent<IProps> {
    public render() {
        const classesRichEditor = richEditorClasses();
        return (
            <>
                <span className={classesRichEditor.iconWrap} />
                {this.props.icon}
            </>
        );
    }
}
