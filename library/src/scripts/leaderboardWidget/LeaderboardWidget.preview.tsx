/**
 * @author Isis Graziatto <igraziatto@higherlogic.com>
 */
import React from "react";
import { LayoutEditorPreviewData } from "@dashboard/layout/editor/LayoutEditorPreviewData";
import LeaderboardWidget from "@library/leaderboardWidget/LeaderboardWidget";

interface IProps extends Omit<React.ComponentProps<typeof LeaderboardWidget>, "leaders"> {}

export function LeaderboardWidgetPreview(props: IProps) {
    return <LeaderboardWidget {...props} leaders={LayoutEditorPreviewData.leaders()} />;
}
