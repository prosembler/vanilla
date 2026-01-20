/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import TitleBar from "@library/headers/TitleBar";

export function TitleBarPreview(props: React.ComponentProps<typeof TitleBar>) {
    return <TitleBar {...props} container={null} />;
}
