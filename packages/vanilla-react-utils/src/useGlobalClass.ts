/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { useLayoutEffect } from "react";

export function useGlobalClass(className: string) {
    useLayoutEffect(() => {
        document.body.classList.add(className);
        return () => {
            document.body.classList.remove(className);
        };
    }, [className]);
}
