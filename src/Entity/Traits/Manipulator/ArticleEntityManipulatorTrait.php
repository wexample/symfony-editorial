<?php

namespace Wexample\SymfonyEditorial\Entity\Traits\Manipulator;

use Wexample\SymfonyEditorial\Interface\ArticleInterface;
use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;

trait ArticleEntityManipulatorTrait
{
    use EntityManipulatorTrait;

    /** The application's own article, ArticleInterface resolved to it by Doctrine. */
    public static function getEntityClassName(): string
    {
        return ArticleInterface::class;
    }
}
