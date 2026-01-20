/**
 * @author Maneesh Chiba <mchiba@higherlogic.com>
 */

import { FragmentPreviewFlushWrapper } from "@dashboard/appearance/pages/FragmentPreviewFlushWrapper";
import BannerFragmentInjectable from "@vanilla/injectables/BannerFragment";
import React from "react";

export default function BannerFragmentPreview(props: {
    previewData: BannerFragmentInjectable.Props;
    children?: React.ReactNode;
}) {
    return (
        <>
            <FragmentPreviewFlushWrapper>{props.children}</FragmentPreviewFlushWrapper>
        </>
    );
}
