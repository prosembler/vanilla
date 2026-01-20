/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { AdminNav } from "@dashboard/components/navigation/AdminNav";
import { t } from "@vanilla/i18n";

export function SettingsNav(props: Omit<React.ComponentProps<typeof AdminNav>, "title" | "sectionID">) {
    return <AdminNav {...props} sectionID="settings" title={t("Settings")} />;
}
