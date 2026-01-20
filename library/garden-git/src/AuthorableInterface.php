<?php
/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

namespace Garden\Git;

interface AuthorableInterface {

    public function getAuthor(): ?Author;

    public function getDate(): ?\DateTimeInterface;
}
