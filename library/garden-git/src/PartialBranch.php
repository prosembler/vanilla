<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Garden\Git;

class PartialBranch implements CommitishInterace {

    /** @var string */
    protected $name;

    /**
     * Constructor.
     *
     * @param string $name
     */
    public function __construct(string $name) {
        $this->name = $name;
    }

    /**
     * @inheritdoc
     */
    public function getCommitish(): string {
        // A branch name can be safely used in place of a git hash.
        // Git will resolve it to it's current HEAD commit.
        return $this->name;
    }

    /**
     * @return string
     */
    public function getName(): string {
        return $this->name;
    }
}
