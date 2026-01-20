<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Library\Vanilla\Site;

use Vanilla\Site\DefaultSiteSection;
use VanillaTests\MinimalContainerTestCase;

/**
 * Tests for DefaultSiteSection.
 */
class DefaultSiteSectionTest extends MinimalContainerTestCase
{
    /**
     * Test that values are correctly pulled from the config.
     */
    public function testPullsConfigValues()
    {
        $expectedName = "test Expected title!!";
        $expectedLocale = "pt-br";
        $this->setConfigs([
            "Garden.Title" => $expectedName,
            "Garden.Locale" => $expectedLocale,
        ]);

        /** @var DefaultSiteSection $section */
        $section = self::container()->get(DefaultSiteSection::class);
        $this->assertEquals($expectedName, $section->getSectionName());
        $this->assertEquals($expectedLocale, $section->getContentLocale());
    }
}
