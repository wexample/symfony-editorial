<?php

namespace Wexample\SymfonyEditorial\Repository;

use Doctrine\ORM\QueryBuilder;
use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\PublishableRepositoryTrait;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\Article;
use Wexample\SymfonyEditorial\Entity\Section;
use Wexample\SymfonyEditorial\Entity\Tag;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\ArticleEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method Article|null find($id, $lockMode = null, $lockVersion = null)
 * @method Article|null findOneBySlug(string $slug)
 * @method Article[]    findPublished(?int $limit = null, int $offset = 0)
 * @method Article      saveNewArticle(string $title, string $slug)
 */
class ArticleRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use ArticleEntityManipulatorTrait;
    use PublishableRepositoryTrait;
    use SluggedRepositoryTrait;

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewArticle(
        string $title,
        string $slug
    ): Article {
        return new Article($title, $slug);
    }

    /**
     * @return list<Article> the published articles of a section, the latest first
     */
    public function findPublishedBySection(
        Section $section,
        ?int $limit = null,
        int $offset = 0
    ): array {
        return $this->createPublishedQueryBuilder()
            ->andWhere('article.section = :section')
            ->setParameter('section', $section->getId(), 'uuid')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<Article> the published articles holding a tag, the latest first
     */
    public function findPublishedByTag(
        Tag $tag,
        ?int $limit = null,
        int $offset = 0
    ): array {
        return $this->createPublishedQueryBuilder()
            ->andWhere(':tag MEMBER OF article.tags')
            ->setParameter('tag', $tag->getId(), 'uuid')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<Article> the published articles of an author, the latest first
     */
    public function findPublishedByAuthor(
        UserEntityInterface $author,
        ?int $limit = null,
        int $offset = 0
    ): array {
        return $this->createPublishedQueryBuilder()
            ->innerJoin('article.authorships', 'authorship')
            ->andWhere('authorship.user = :author')
            ->setParameter('author', $author->getId(), 'uuid')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * The published articles, the latest first, as `article`: for an
     * application to narrow down before reading a page of them.
     */
    public function createPublishedQueryBuilder(): QueryBuilder
    {
        return $this->onlyPublished($this->createQueryBuilder('article'), 'article')
            ->orderBy('article.datePublished', 'DESC');
    }
}
