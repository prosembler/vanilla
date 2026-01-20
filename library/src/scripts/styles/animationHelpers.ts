/**
 */

import { keyframes } from "@emotion/css";

export const standardAnimations = () => {
    return {
        fadeIn: keyframes({
            label: "animation-fadeIn",
            "0%": { opacity: 0 },
            "100%": { opacity: 1 },
        }),
    };
};
