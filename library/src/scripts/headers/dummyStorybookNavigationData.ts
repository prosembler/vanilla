/*
 */

import { t } from "@library/utility/appUtils";

export const dummyStorybookNavigationData = () => {
    return {
        data: [
            {
                to: "/",
                children: t("Link 1"),
            },
            {
                to: "/",
                children: t("Link 2"),
            },
            {
                to: "/",
                children: t("Latest Discussions"),
            },
        ],
    };
};
