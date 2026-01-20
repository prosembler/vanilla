/**
 */

import { onReady } from "@library/utility/appUtils";
import { registerQnaSearchTypes } from "../registerQnaSearchTypes";

onReady(() => {
    registerQnaSearchTypes();
});
