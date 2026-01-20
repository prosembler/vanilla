<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace VanillaTests\Fixtures;

/**
 * A test version of `Gdn_MySQLStructure` for inspecting some protected methods.
 */
class TestMySQLStructure extends \Gdn_MySQLStructure
{
    /**
     * Exposes the `Gdn_MySQLStructure::getCreateTable()` method.
     *
     * @return string
     */
    public function dumpCreateTable(): string
    {
        return $this->getCreateTable();
    }
}
