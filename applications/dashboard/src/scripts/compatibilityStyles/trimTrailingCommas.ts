/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

export function trimTrailingCommas(selector) {
    return selector.trim().replace(new RegExp("[,]+$"), "");
}
