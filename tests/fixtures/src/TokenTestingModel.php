<?php
/**
 * @author Chris Chabilall <chris.c@vanillaforums.com>
 */

namespace VanillaTests\Fixtures;

use Vanilla\TokenSigningTrait;

class TokenTestingModel
{
    use TokenSigningTrait;

    /**
     * TokenModel constructor.
     */
    public function __construct()
    {
        $this->setSecret("sss");
        $this->tokenIdentifier = "nonce";
    }
}
