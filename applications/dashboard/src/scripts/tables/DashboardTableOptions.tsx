/**
 */

import React from "react";

interface IProps {
    children: React.ReactNode;
}

export function DashboardTableOptions(props: IProps) {
    return (
        <div className="options">
            <div className="btn-group">{props.children}</div>
        </div>
    );
}
