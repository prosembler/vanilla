/**
 */

import { IContributionItem } from "@library/contributionItems/ContributionItem";

export interface IReaction extends IContributionItem {
    tagID: number;
    urlcode: string;
    class: string;
    count: number;
}
