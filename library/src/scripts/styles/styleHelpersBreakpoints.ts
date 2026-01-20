/**
 */

type IBreakpointVar = {
    breakpointUILabel: string;
} & Record<string, any>;

export function breakpointVariables(breakpoints: Record<string, IBreakpointVar>) {
    return { breakpoints, breakpointUIEnabled: false };
}
