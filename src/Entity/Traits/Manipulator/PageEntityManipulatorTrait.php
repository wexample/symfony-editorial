<?php

namespace Wexample\SymfonyEditorial\Entity\Traits\Manipulator;

use Wexample\SymfonyEditorial\Entity\Page;
use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;

trait PageEntityManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return Page::class;
    }
}
