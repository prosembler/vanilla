/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { LoadingRectangle } from "@library/loaders/LoadingRectangle";

export function OpenApiLoader() {
    return (
        <div>
            <LoadingRectangle height={30} width={"100%"} />
            <LoadingRectangle height={30} width={"100%"} />
        </div>
    );
}
