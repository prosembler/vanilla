/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { withCodeBlockEscape } from "@library/vanilla-editor/plugins/blockEscapePlugin/withCodeBlockEscape";
import { createPluginFactory } from "@udecode/plate-common";

export const createCodeBlockEscapePlugin = createPluginFactory<{}>({
    key: "codeBlockEscape",
    withOverrides: withCodeBlockEscape,
});
