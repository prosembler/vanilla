/**
 */

import { useThemeCache } from "@library/styles/styleUtils";
import { contributionItemVariables } from "@library/contributionItems/ContributionItem.variables";

export const reactionsVariables = useThemeCache(() => {
    /**
     * @varGroup reactions
     * @commonTitle Reactions
     * @expand contributionItems
     * @commonDescription Variables affecting Reactions
     */
    return contributionItemVariables("reactions");
});
