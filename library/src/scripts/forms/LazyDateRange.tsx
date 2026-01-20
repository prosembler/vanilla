/**
 * @author Raphaël Bergina <raphael.bergina@vanillaforums.com>
 */

import React from "react";
import { loaderClasses } from "@library/loaders/loaderStyles";
import Loader from "@library/loaders/Loader";
import { createLoadableComponent } from "@vanilla/react-utils";

const LazyDateRange = createLoadableComponent({
    loadFunction: () => import(/* webpackChunkName: "forms/forms/DateRange" */ "@library/forms/DateRange"),
    fallback() {
        return <Loader size={100} loaderStyleClass={loaderClasses().mediumLoader} />;
    },
});

export default LazyDateRange;
