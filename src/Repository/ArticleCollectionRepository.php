<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\PublishableRepositoryTrait;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\AbstractArticle;
use Wexample\SymfonyEditorial\Entity\ArticleCollection;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\ArticleCollectionEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method ArticleCollection|null find($id, $lockMode = null, $lockVersion = null)
 * @method ArticleCollection|null findOneBySlug(string $slug)
 * @method ArticleCollection[]    findPublished(?int $limit = null, int $offset = 0)
 * @method ArticleCollection      saveNewArticleCollection(string $title, string $slug)
 */
class ArticleCollectionRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use ArticleCollectionEntityManipulatorTrait;
    use PublishableRepositoryTrait;
    use SluggedRepositoryTrait;

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewArticleCollection(
        string $title,
        string $slug
    ): ArticleCollection {
        return new ArticleCollection($title, $slug);
    }

    /**
     * @return list<ArticleCollection> the published collections an article belongs to, the latest first
     */
    public function findPublishedByArticle(AbstractArticle $article): array
    {
        return $this->onlyPublished($this->createQueryBuilder('collection'), 'collection')
            ->innerJoin('collection.items', 'item')
            ->andWhere('item.article = :article')
            ->setParameter('article', $article->getId(), 'uuid')
            ->orderBy('collection.datePublished', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
