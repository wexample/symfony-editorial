<?php

namespace Wexample\SymfonyEditorial\Entity\Traits\Manipulator;

use Wexample\SymfonyEditorial\Entity\DossierItem;
use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;

trait DossierItemEntityManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return DossierItem::class;
    }
}
