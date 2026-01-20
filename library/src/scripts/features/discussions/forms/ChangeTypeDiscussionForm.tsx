/**
 * @author Raphaël Bergina <raphael.bergina@vanillaforums.com>
 */

import React from "react";
import { loaderClasses } from "@library/loaders/loaderStyles";
import Loader from "@library/loaders/Loader";
import { createLoadableComponent } from "@vanilla/react-utils";

const ChangeTypeDiscussionForm = createLoadableComponent({
    loadFunction: () =>
        import(
            /* webpackChunkName: "features/discussions/forms/ChangeTypeDiscussionForm" */ "@library/features/discussions/forms/ChangeTypeDiscussionForm.loadable"
        ),
    fallback() {
        return <Loader size={100} loaderStyleClass={loaderClasses().mediumLoader} />;
    },
});

export default ChangeTypeDiscussionForm;
