/**
 * @author Mihran Abrahamian <mihran.abrahamian@vanillaforums.com>
 */

import AdminHeader from "@dashboard/components/AdminHeader";
import Loader from "@library/loaders/Loader";
import React from "react";

export default function AppearanceRoutePageLoader() {
    return (
        <>
            <AdminHeader activeSectionID={"appearance"} />
            <Loader />
        </>
    );
}
