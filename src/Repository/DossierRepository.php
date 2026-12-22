<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\PublishableRepositoryTrait;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\Article;
use Wexample\SymfonyEditorial\Entity\Dossier;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\DossierEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method Dossier|null find($id, $lockMode = null, $lockVersion = null)
 * @method Dossier|null findOneBySlug(string $slug)
 * @method Dossier[]    findPublished(?int $limit = null, int $offset = 0)
 * @method Dossier      saveNewDossier(string $title, string $slug)
 */
class DossierRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use DossierEntityManipulatorTrait;
    use PublishableRepositoryTrait;
    use SluggedRepositoryTrait;

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewDossier(
        string $title,
        string $slug
    ): Dossier {
        return new Dossier($title, $slug);
    }

    /**
     * @return list<Dossier> the published dossiers an article belongs to, the latest first
     */
    public function findPublishedByArticle(Article $article): array
    {
        return $this->onlyPublished($this->createQueryBuilder('dossier'), 'dossier')
            ->innerJoin('dossier.items', 'item')
            ->andWhere('item.article = :article')
            ->setParameter('article', $article->getId(), 'uuid')
            ->orderBy('dossier.datePublished', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
