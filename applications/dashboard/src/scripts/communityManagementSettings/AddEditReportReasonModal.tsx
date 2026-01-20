/**
 * @author Maneesh Chiba <mchiba@higherlogic.com>
 */

import Loader from "@library/loaders/Loader";
import { loaderClasses } from "@library/loaders/loaderStyles";
import { createLoadableComponent } from "@vanilla/react-utils";

export const AddEditReportReasonModal = createLoadableComponent({
    loadFunction: () => import("./AddEditReportReasonModal.loadable"),
    fallback() {
        return <Loader size={100} loaderStyleClass={loaderClasses().mediumLoader} />;
    },
});

export default AddEditReportReasonModal;
