<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Fixtures\Aliases;

/**
 * Dummy class fixture.
 */
class ExtendsNewClass extends NewClass
{
}

TestAliasLoader::createAliases(ExtendsNewClass::class);
