/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { IHydratedLayoutWidget } from "@library/features/Layout/LayoutRenderer.types";

/**
 * Utility function to test if a given object is indeed a DynamicComponent configuration
 * by testing that $reactComponent and $reactProps keys exist
 */
export function isHydratedLayoutWidget(node: unknown): node is IHydratedLayoutWidget {
    if (!node) {
        return false;
    }

    if (typeof node !== "object") {
        return false;
    }
    return !!node && node.hasOwnProperty("$reactComponent") && node.hasOwnProperty("$reactProps");
}
