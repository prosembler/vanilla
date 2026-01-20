/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { expectStoriesToRender, iterateStoriesModules } from "@library/__tests__/StorybookTests.utils";

describe("Storybook Chunk 1", async () => {
    await iterateStoriesModules(3, 0, async (name, module) => {
        it(
            `Stories - <${name}/>`,
            async () => {
                await expectStoriesToRender(module);
            },
            { timeout: 100000 },
        );
    });
});
