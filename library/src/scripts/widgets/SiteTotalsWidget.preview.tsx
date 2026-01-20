/**
 * @author Jenny Seburn <jseburn@higherlogic.com>
 */

import React from "react";
import { SiteTotalsWidget } from "@library/widgets/SiteTotalsWidget";
import { LayoutEditorPreviewData } from "@dashboard/layout/editor/LayoutEditorPreviewData";
import { ISiteTotalApiCount } from "@library/siteTotals/SiteTotals.variables";

interface IProps extends Omit<React.ComponentProps<typeof SiteTotalsWidget>, "totals"> {
    apiParams: {
        counts: ISiteTotalApiCount[];
        options: object;
        filter?: boolean;
        siteSectionID?: string;
    };
}

export function SiteTotalsWidgetPreview(props: IProps) {
    const { apiParams } = props;

    return <SiteTotalsWidget {...props} totals={LayoutEditorPreviewData.getSiteTotals(apiParams.counts)} />;
}
