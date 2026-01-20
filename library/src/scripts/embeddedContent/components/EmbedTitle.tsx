/**
 */

import React, { HTMLAttributes } from "react";
import { embedContainerClasses } from "@library/embeddedContent/components/embedStyles";
import classNames from "classnames";

export function EmbedTitle(props: HTMLAttributes<HTMLHeadingElement>) {
    const classes = embedContainerClasses();
    return (
        <h2
            {...props}
            className={classNames(
                classes.title,
                props.className,
                // Don't allow user content styles to screw with us.
                "heading",
            )}
        />
    );
}
