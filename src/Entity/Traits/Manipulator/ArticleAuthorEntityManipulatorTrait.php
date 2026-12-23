<?php

namespace Wexample\SymfonyEditorial\Entity\Traits\Manipulator;

use Wexample\SymfonyEditorial\Entity\ArticleAuthor;
use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;

trait ArticleAuthorEntityManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return ArticleAuthor::class;
    }
}
