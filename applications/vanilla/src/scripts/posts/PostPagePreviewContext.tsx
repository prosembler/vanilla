/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { LayoutEditorPreviewData } from "@dashboard/layout/editor/LayoutEditorPreviewData";
import { PostPageContext } from "@vanilla/addon-vanilla/posts/PostPageContext";

export function PostPagePreviewContext(props: { children?: React.ReactNode }) {
    return (
        <PostPageContext.Provider
            value={{
                discussion: { ...LayoutEditorPreviewData.discussion(), tags: LayoutEditorPreviewData.tags() },
                discussionApiParams: {},
                invalidateDiscussion: () => {},
            }}
        >
            {props.children}
        </PostPageContext.Provider>
    );
}
