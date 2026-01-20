/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import BannerWidget from "@library/banner/BannerWidget";
import React from "react";

interface IProps extends React.ComponentProps<typeof BannerWidget> {}

export default function BannerContentWidget(props: IProps) {
    return <BannerWidget {...props} isContentBanner />;
}
