/**
 * @author Adam (charrondev) Charron <adam.c@vanillaforums.com>
 */

import { IUserFragment } from "@library/@types/api/users";

export interface IUserSuggestion extends IUserFragment {
    domID: string;
}
