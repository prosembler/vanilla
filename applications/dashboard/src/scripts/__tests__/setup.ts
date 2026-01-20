/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { importAll } from "@library/__tests__/utility";

importAll((require as any).context("..", true, /.test.(ts|tsx)$/));
