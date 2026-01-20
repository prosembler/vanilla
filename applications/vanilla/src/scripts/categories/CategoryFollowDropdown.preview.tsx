/**
 * @author Maneesh Chiba <mchiba@higherlogic.com>
 */

import { LayoutWidget } from "@library/layout/LayoutWidget";
import { getMeta } from "@library/utility/appUtils";
import CategoryFollowDropDown from "@vanilla/addon-vanilla/categories/CategoryFollowDropdown";
import React from "react";

interface IProps extends React.ComponentProps<typeof CategoryFollowDropDown> {}

export function CategoryFollowWidgetPreview(props: IProps) {
    const { borderRadius, buttonColor, textColor, alignment = "end" } = props;
    const emailEnabled = getMeta("emails.digest", false);
    return (
        <LayoutWidget>
            <CategoryFollowDropDown
                // Required
                userID={-10}
                // categoryID={-10}
                recordID={-10}
                name={"General"}
                emailDigestEnabled={emailEnabled}
                notificationPreferences={{} as any}
                // For preview
                preview
                // Style overrides
                borderRadius={borderRadius}
                buttonColor={buttonColor}
                textColor={textColor}
                alignment={alignment}
            />
        </LayoutWidget>
    );
}
