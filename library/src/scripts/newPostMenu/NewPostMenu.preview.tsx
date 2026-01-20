/**
 */

import { LayoutEditorPreviewData } from "@dashboard/layout/editor/LayoutEditorPreviewData";
import NewPostMenu from "@library/newPostMenu/NewPostMenu";
import React from "react";

interface IProps extends Omit<React.ComponentProps<typeof NewPostMenu>, "items"> {}

export function NewPostMenuPreview(props: IProps) {
    const postTypes = LayoutEditorPreviewData.getPostTypes({ ...props });
    return (
        <NewPostMenu
            {...props}
            items={postTypes.options}
            postableDiscussionTypes={postTypes.types}
            forceDesktopOnly
            disableDropdownItemsClick
        />
    );
}
