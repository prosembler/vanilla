/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import type { IComboBoxOption } from "@library/features/search/ISearchBarProps";

export interface IGroupOption {
    label: string;
    options: IComboBoxOption[];
}
