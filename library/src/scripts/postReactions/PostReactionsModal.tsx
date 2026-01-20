/**
 * @author Maneesh Chiba <mchiba@higherlogic.com>
 */

import { createLoadableComponent } from "@vanilla/react-utils";

export const PostReactionsModal = createLoadableComponent({
    loadFunction: () => import("@library/postReactions/PostReactionsModal.loadable"),
    fallback() {
        return <></>;
    },
});

export default PostReactionsModal;
