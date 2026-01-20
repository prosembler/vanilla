/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import Button from "@library/forms/Button";
import { t } from "@vanilla/i18n";
import { createLoadableComponent } from "@vanilla/react-utils";

export const NavigationLinksModalControl = createLoadableComponent({
    loadFunction: () => import("./NavigationLinksModalControl.loadable"),
    fallback: () => <Button disabled={true}>{t("Edit Links")}</Button>,
});
