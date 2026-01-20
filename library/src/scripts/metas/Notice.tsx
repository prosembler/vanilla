/**
 * @author Mihran Abrahamian <mihran.abrahamian@vanillaforums.com>
 */

import { cx } from "@emotion/css";
import { noticeClasses } from "@library/metas/Notice.styles";

import React, { FunctionComponent } from "react";

interface INoticeProps {
    className?: string;
}

const Notice: FunctionComponent<React.PropsWithChildren<INoticeProps>> = ({ children, className }) => {
    const classes = noticeClasses.useAsHook();
    return <span className={cx(classes.root, className)}>{children}</span>;
};

export default Notice;
