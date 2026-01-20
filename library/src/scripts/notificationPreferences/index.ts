/**
 * @author Mihran Abrahamian <mihran.abrahamian@vanillaforums.com>
 */

import NotificationPreferences from "./NotificationPreferences";
import NotificationPreferencesApi from "./NotificationPreferences.api";

export * from "./NotificationPreferences.types";
export * from "./NotificationPreferences.context";
export * as utils from "./utils";
export const api = NotificationPreferencesApi;
export default NotificationPreferences;
