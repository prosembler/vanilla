/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { ISectionProps } from "@vanilla/json-schema-forms";
import React from "react";
import { DashboardFormSubheading } from "@dashboard/forms/DashboardFormSubheading";

export function DashboardFormControlHeadingSection(props: React.PropsWithChildren<ISectionProps>) {
    return (
        <>
            {props.title && <DashboardFormSubheading hasBackground>{props.title}</DashboardFormSubheading>}
            {props.children}
        </>
    );
}
