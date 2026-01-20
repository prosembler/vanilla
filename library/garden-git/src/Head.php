<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Garden\Git;

/**
 * Pointer to the current HEAD commit.
 */
class Head implements CommitishInterace {

    /**
     * @return string
     */
    public function getCommitish(): string {
        return 'HEAD';
    }
}
