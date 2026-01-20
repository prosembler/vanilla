/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

export const DashboardLabelType = {
    STANDARD: "standard",
    WIDE: "wide",
    VERTICAL: "vertical",
    JUSTIFIED: "justified",
    NONE: "none",
} as const;

export type DashboardLabelType = (typeof DashboardLabelType)[keyof typeof DashboardLabelType];
