/**
 */
import React, { useEffect } from "react";

/**
 * React storybook decorator to load the dashboard CSS just for that story.
 *
 * @example
 *
 * story.addDecorator(dashboardCssDecorator)
 */
export const dashboardCssDecorator = (getStory: () => any) => {
    import("./_adminStylesNested.scss");
    const AdminStyles = () => {
        return <div className="storybookDashboardStyles">{getStory()}</div>;
    };
    return <AdminStyles />;
};
