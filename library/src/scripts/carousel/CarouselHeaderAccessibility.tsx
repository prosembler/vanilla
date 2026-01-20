/*
 * @author Carla França <cfranca@higherlogic.com>
 */

import React from "react";
import ScreenReaderContent from "@library/layout/ScreenReaderContent";
import { t } from "@library/utility/appUtils";

interface IProps {
    title: string;
}

export function CarouselHeaderAccessibility(props: IProps) {
    return (
        <ScreenReaderContent>
            <h3 id="carousel-Title">{t(props.title)}</h3>
        </ScreenReaderContent>
    );
}
