<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Garden\Git\Tests\Fixtures;

use Garden\Git\Exception\GitException;
use Garden\Git\Remote;
use Garden\Git\Repository;
use Symfony\Component\Process\Exception\ProcessFailedException;

/**
 * Fixture for test git repositories.
 */
class TestGitRepository extends Repository {

    /** @var TestGitRepository|null */
    private static $lastUsedInstance;

    /** @var string|null */
    private $lastGitOutput;

    /** @var string|null */
    private $lastGitCommand;

    /**
     * Track some extra data while running.
     *
     * @param array $args
     *
     * @return string
     */
    public function git(array $args): string {
        self::$lastUsedInstance = $this;
        $this->lastGitCommand = implode(' ', $args);
        try {
            $output = parent::git($args);
            $this->lastGitOutput = $output;
        } catch (GitException $e) {
            $previous = $e->getPrevious();
            if ($previous instanceof ProcessFailedException) {
                $this->lastGitOutput = $previous->getProcess()->getOutput();
            }
            throw $e;
        }

        return $output;
    }


    /**
     * Track some extra data while running.
     *
     * @param array $args
     *
     * @return \Generator
     */
    public function gitIterator(array $args): \Generator {
        self::$lastUsedInstance = $this;
        $this->lastGitCommand = implode(' ', $args);
        $generator = parent::gitIterator($args);
        yield from $generator;
        $output = $generator->getReturn();
        $this->lastGitOutput = $generator->getReturn();

        return $output;
    }

    /**
     * Get extra info for debugging in exceptions.
     *
     * @return string
     */
    public static function getExceptionDebugMessage(): string {
        $instance = self::$lastUsedInstance;
        if ($instance === null || $instance->lastGitOutput === null || $instance->lastGitCommand === null) {
            return '';
        }

        $details = [
            "Git Binary" => $instance->gitPath,
            "Working Directory" => $instance->dir,
            "Last Command" => $instance->lastGitCommand,
            "Last Output" => $instance->lastGitOutput,
        ];

        $message = "";
        foreach ($details as $name => $detail) {
            $message .= "\n\n$name\n------------------------\n$detail";
        }

        return $message;
    }

    /**
     * Get the repo as a remote for another repo.
     *
     * @param string $remoteName
     *
     * @return Remote
     */
    public function asRemote(string $remoteName): Remote {
        return new Remote(
            $remoteName,
            $this->dir
        );
    }
}
