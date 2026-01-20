/**
 * @author Dominic Lacaille <dominic.lacaille@vanillaforums.com>
 */
import React, { PropsWithChildren, ReactNode } from "react";
import { dropDownClasses } from "@library/flyouts/dropDownStyles";
import { cx } from "@emotion/css";
interface IProps {
    children: React.ReactNode | React.ReactNode[];
    isCompact?: boolean;
}

export default function DropDownItemGrid(props: IProps) {
    const { children, isCompact } = props;
    const classes = dropDownClasses.useAsHook();

    return <div className={cx(classes.gridItem, isCompact ? classes.gridItemSmall : undefined)}>{children}</div>;
}
