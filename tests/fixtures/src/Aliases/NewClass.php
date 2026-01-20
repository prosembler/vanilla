<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace VanillaTests\Fixtures\Aliases;

/**
 * Dummy class fixture.
 */
class NewClass
{
}

TestAliasLoader::createAliases(NewClass::class);
