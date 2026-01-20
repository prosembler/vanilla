/**
 * @author Mihran Abrahamian <mihran.abrahamian@vanillaforums.com>
 */

import React from "react";
import { css } from "@emotion/css";

export default function WidgetPreviewNoPointerEventsWrapper(props: React.PropsWithChildren<{}>) {
    return (
        <div
            className={css({
                pointerEvents: "none",
            })}
        >
            {props.children}
        </div>
    );
}
