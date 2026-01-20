/**
 */

import TitleBar from "@library/headers/TitleBar";
import * as React from "react";
import { MemoryRouter } from "react-router";

interface IProps {
    contents: string; // HTML content
}

export function TitleBarHamburger(props: IProps) {
    return (
        <MemoryRouter>
            <TitleBar />
        </MemoryRouter>
    );
}
