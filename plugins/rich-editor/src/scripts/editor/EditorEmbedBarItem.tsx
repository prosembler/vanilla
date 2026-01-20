/**
 * @author Adam (charrondev) Charron <adam.c@vanillaforums.com>
 */

import { richEditorClasses } from "@library/editor/richEditorStyles";
import React from "react";

export default function EditorEmbedBarItem(props: { children: React.ReactNode }) {
    const classesRichEditor = richEditorClasses();

    return (
        <li className={classesRichEditor.menuItem} role="menuitem">
            {props.children}
        </li>
    );
}
