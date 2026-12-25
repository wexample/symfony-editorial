<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyEditorial\Entity\AbstractArticle;
use Wexample\SymfonyEditorial\Entity\ArticleCollection;
use Wexample\SymfonyEditorial\Entity\ArticleCollectionItem;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\ArticleCollectionItemEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method ArticleCollectionItem|null find($id, $lockMode = null, $lockVersion = null)
 */
class ArticleCollectionItemRepository extends AbstractRepository
{
    use ArticleCollectionItemEntityManipulatorTrait;

    /**
     * The place is the caller's to choose: ArticleCollectionService does, and keeps the
     * others in line.
     */
    public function createNewArticleCollectionItem(
        ArticleCollection $collection,
        AbstractArticle $article,
        int $position
    ): ArticleCollectionItem {
        return new ArticleCollectionItem($collection, $article, $position);
    }
}
