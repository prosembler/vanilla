/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { importAll } from "@library/__tests__/utility";
import { setCurrentLocale, loadTranslations } from "@vanilla/i18n";

importAll((require as any).context("..", true, /.test.(ts|tsx)$/));
