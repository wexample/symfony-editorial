<?php

namespace Wexample\SymfonyEditorial\Interface;

/**
 * An item at a place in a list it shares with others — an article in a
 * collection, an author in a byline —, numbered from 1 (PositionHelper).
 */
interface PositionedInterface
{
    public function getPosition(): int;

    public function setPosition(int $position): static;
}
