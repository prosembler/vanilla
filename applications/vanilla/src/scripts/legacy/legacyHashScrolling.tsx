/**
 */

import { useHashScrolling } from "@library/content/hashScrolling";
import React from "react";
import { mountPortal } from "@vanilla/react-utils";
import { MODAL_CONTAINER_ID } from "@library/modal/mountModal";

export function triggerLegacyHashScrolling() {
    void mountPortal(<LegacyHashScroller />, MODAL_CONTAINER_ID);
}

function LegacyHashScroller() {
    useHashScrolling("");

    return <React.Fragment />;
}
