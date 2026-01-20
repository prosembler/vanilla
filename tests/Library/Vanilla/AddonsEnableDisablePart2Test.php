<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Library\Vanilla;

/**
 * Test enabling/disabling every 3rd addon from 1.
 */
class AddonsEnableDisablePart2Test extends AbstractAddonEnableDisableTest
{
    /**
     * @inheritdoc
     */
    public function getDisibilityRemainder(): int
    {
        return 1;
    }
}
