<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 */

namespace Garden\Container\Tests\Fixtures;

class Model
{
    public $sql;

    public function __construct(Sql $sql)
    {
        $this->sql = $sql;
    }

    public function setSql(Sql $sql)
    {
        $this->sql = $sql;
    }
}
