/**
 * @author Mihran Abrahamian <mihran.abrahamian@vanillaforums.com>
 */

import type { IComment } from "@dashboard/@types/api/comment";
import React from "react";

export type CommentActionsComponentType = React.ComponentType<{
    comment: IComment;
    onMutateSuccess?: () => Promise<void>;
}>;
