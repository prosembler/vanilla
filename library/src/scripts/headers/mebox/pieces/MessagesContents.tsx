/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import React from "react";
import Loader from "@library/loaders/Loader";
import { loaderClasses } from "@library/loaders/loaderStyles";
import { createLoadableComponent } from "@vanilla/react-utils";

const MessagesContents = createLoadableComponent({
    loadFunction: () => import(/* webpackChunkName: "mebox/messages" */ "./MessagesContentsImpl"),
    fallback() {
        return <Loader size={100} loaderStyleClass={loaderClasses().mediumLoader} />;
    },
});

export default MessagesContents;
