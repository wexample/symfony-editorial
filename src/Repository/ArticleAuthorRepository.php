<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyEditorial\Entity\AbstractArticle;
use Wexample\SymfonyEditorial\Entity\ArticleAuthor;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\ArticleAuthorEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method ArticleAuthor|null find($id, $lockMode = null, $lockVersion = null)
 */
class ArticleAuthorRepository extends AbstractRepository
{
    use ArticleAuthorEntityManipulatorTrait;

    /**
     * The place is the caller's to choose: ArticleService does, and keeps the
     * others in line.
     */
    public function createNewArticleAuthor(
        AbstractArticle $article,
        UserEntityInterface $user,
        int $position
    ): ArticleAuthor {
        return new ArticleAuthor($article, $user, $position);
    }
}
