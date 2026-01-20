<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Library\Vanilla;

/**
 * Test enabling/disabling every 3rd addon from 0.
 */
class AddonsEnableDisablePart1Test extends AbstractAddonEnableDisableTest
{
    /**
     * @inheritdoc
     */
    public function getDisibilityRemainder(): int
    {
        return 0;
    }
}
