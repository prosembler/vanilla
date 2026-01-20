/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { OpenApiLoader } from "@library/openapi/OpenApiViewer.loader";
import { createLoadableComponent } from "@vanilla/react-utils";

export const OpenApiViewer = createLoadableComponent({
    fallback: OpenApiLoader,
    loadFunction: () => import("@library/openapi/OpenApiViewer.loadable").then((m) => m.OpenApiViewerImpl),
});
