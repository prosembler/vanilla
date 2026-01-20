<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Garden\Git;

/**
 * Interface representing a git object that can be resolved to some commit object.
 */
interface CommitishInterace {

    /**
     * @return string
     */
    public function getCommitish(): string;
}
