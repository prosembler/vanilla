/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import type { ICommonControl, IControlProps, IDragAndDropControl, JsonSchema } from "@library/json-schema-forms";
import { ITreeItem } from "@library/tree/types";
import { IconType } from "@vanilla/icons";

export interface IFormTreeControlLoadableProps<ItemDataType = any> extends Omit<IControlProps, "control"> {
    control: IDragAndDropControl;
    getRowIcon?(treeItem: ITreeItem<ItemDataType>): IconType;
    asModal?: boolean;
}
