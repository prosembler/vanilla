/*
 * @author Stéphane LaFlèche <stephane.l@vanillaforums.com>
 */

import React from "react";
import InputBlock, { IInputBlockProps } from "@library/forms/InputBlock";

export default function CheckboxGroup(props: Omit<IInputBlockProps, "label">) {
    return (
        <InputBlock {...props} legend={props.legend ?? ""}>
            {props.children}
        </InputBlock>
    );
}
