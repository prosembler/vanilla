/**
 * @author Maneesh Chiba <maneesh.chiba@vanillaforums.com>
 */

import React from "react";
import { loaderClasses } from "@library/loaders/loaderStyles";
import Loader from "@library/loaders/Loader";
import { createLoadableComponent } from "@vanilla/react-utils";

export const BulkDeleteDiscussions = createLoadableComponent({
    loadFunction: () =>
        import(
            /* webpackChunkName: "features/discussions/forms/BulkDeleteDiscussionsForm" */ "@library/features/discussions/forms/BulkDeleteDiscussionsForm.loadable"
        ),
    fallback() {
        return <Loader size={100} loaderStyleClass={loaderClasses().mediumLoader} />;
    },
});

export default BulkDeleteDiscussions;
