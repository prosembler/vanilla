/**
 * @author Jenny Seburn <jseburn@higherlogic.com>
 */

import { insertBreakBlockquote } from "@library/vanilla-editor/plugins/blockquotePlugin/insertBreakBlockquote";
import { normalizeBlockquote } from "@library/vanilla-editor/plugins/blockquotePlugin/normalizeBlockquote";
import { getTypeByPath } from "@library/vanilla-editor/utils/getTypeByPath";
import { ELEMENT_BLOCKQUOTE } from "@udecode/plate-block-quote";
import { PlateEditor, Value } from "@udecode/plate-common";

export const withBlockquote = <V extends Value = Value, E extends PlateEditor<V> = PlateEditor<V>>(editor: E) => {
    const { insertBreak } = editor;

    editor.insertBreak = () => {
        if (getTypeByPath(editor) === ELEMENT_BLOCKQUOTE && insertBreakBlockquote(editor)) {
            return;
        }

        insertBreak();
    };

    editor.normalizeNode = normalizeBlockquote(editor);

    return editor;
};
