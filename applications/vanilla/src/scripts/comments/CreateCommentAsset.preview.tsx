/**
 */

import React from "react";
import { LayoutWidget } from "@library/layout/LayoutWidget";
import CreateCommentAsset from "@vanilla/addon-vanilla/comments/CreateCommentAsset";

export function CreateCommentAssetPreview(props: React.ComponentProps<typeof CreateCommentAsset>) {
    return (
        <LayoutWidget>
            <CreateCommentAsset {...props} isPreview={true} />
        </LayoutWidget>
    );
}
