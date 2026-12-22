<?php

namespace Wexample\SymfonyEditorial\Entity\Traits\Manipulator;

use Wexample\SymfonyEditorial\Entity\Section;
use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;

trait SectionEntityManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return Section::class;
    }
}
