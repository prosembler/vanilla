/**
 */
import React from "react";
/**
 * React storybook decorator to load the legacy CSS just for that story.
 *
 * @example
 *
 * story.addDecorator(legacyCssDecorator)
 */
export const legacyCssDecorator = (getStory: () => any) => {
    import("./_legacyStylesNested.scss");
    const AdminStyles = () => {
        return <div className="storybookLegacyStyles">{getStory()}</div>;
    };
    return <AdminStyles />;
};
