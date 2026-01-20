/**
 */
import React from "react";
import { SectionProvider } from "@library/layout/LayoutContext";
import { SectionTypes } from "@library/layout/types/interface.layoutTypes";
import Section, { ISectionProps } from "@library/layout/Section";

interface IProps extends ISectionProps {}

function SectionThreeColumns(props: IProps) {
    return (
        <SectionProvider type={SectionTypes.THREE_COLUMNS}>
            <Section {...props} />
        </SectionProvider>
    );
}

export default SectionThreeColumns;
