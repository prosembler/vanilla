/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { MyEditor } from "@library/vanilla-editor/typescript";
import { normalizeRichEmbed } from "@library/vanilla-editor/plugins/richEmbedPlugin/normalizeRichEmbed";
import insertDataCustom from "@library/vanilla-editor/insertDataCustom";

export function withRichEmbeds(editor: MyEditor) {
    /**
     * Handle pastes and drag/drops of images and files.
     */
    editor.insertData = (data: DataTransfer) => insertDataCustom(editor, data);

    editor.normalizeNode = normalizeRichEmbed(editor);

    return editor;
}
