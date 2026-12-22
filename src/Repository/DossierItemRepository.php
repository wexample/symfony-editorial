<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyEditorial\Entity\Article;
use Wexample\SymfonyEditorial\Entity\Dossier;
use Wexample\SymfonyEditorial\Entity\DossierItem;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\DossierItemEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method DossierItem|null find($id, $lockMode = null, $lockVersion = null)
 */
class DossierItemRepository extends AbstractRepository
{
    use DossierItemEntityManipulatorTrait;

    /**
     * The place is the caller's to choose: DossierService does, and keeps the
     * others in line.
     */
    public function createNewDossierItem(
        Dossier $dossier,
        Article $article,
        int $position
    ): DossierItem {
        return new DossierItem($dossier, $article, $position);
    }
}
