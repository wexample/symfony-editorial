<?php

namespace Wexample\SymfonyEditorial\Service;

use Wexample\SymfonyEditorial\Entity\AbstractArticle;
use Wexample\SymfonyEditorial\Entity\ArticleAuthor;
use Wexample\SymfonyEditorial\Helper\PositionHelper;
use Wexample\SymfonyEditorial\Repository\ArticleAuthorRepository;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;

/**
 * The byline of an article kept in line: its authors numbered from 1 without
 * a gap, each once. Nothing is flushed: the caller decides when.
 */
class ArticleService
{
    public function __construct(
        private readonly ArticleAuthorRepository $authorRepository,
    ) {
    }

    /**
     * Last in the byline, or at the place given, the following ones moved
     * down. An author already in it is moved there rather than added twice.
     *
     * @param int|null $position from 1; past the end, the end
     */
    public function addAuthor(
        AbstractArticle $article,
        UserEntityInterface $user,
        ?int $position = null
    ): ArticleAuthor {
        $authorships = $article->getAuthorships();
        $authorship = $article->findAuthorship($user);

        if (null === $authorship) {
            $authorship = $this->authorRepository->createNewArticleAuthor($article, $user, $authorships->count() + 1);
            $authorships->add($authorship);
        }

        PositionHelper::place($authorships, $authorship, $position);

        return $authorship;
    }

    /** The following ones moved up; nothing if they did not sign it. */
    public function removeAuthor(
        AbstractArticle $article,
        UserEntityInterface $user
    ): void {
        $authorship = $article->findAuthorship($user);

        if (null === $authorship) {
            return;
        }

        $article->getAuthorships()->removeElement($authorship);
        PositionHelper::renumber($article->getAuthorships());
    }
}
