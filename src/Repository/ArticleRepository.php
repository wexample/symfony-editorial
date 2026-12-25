<?php

namespace Wexample\SymfonyEditorial\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\PublishableRepositoryTrait;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\AbstractArticle;
use Wexample\SymfonyEditorial\Entity\Section;
use Wexample\SymfonyEditorial\Entity\Tag;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\ArticleEntityManipulatorTrait;
use Wexample\SymfonyEditorial\Interface\ArticleInterface;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method AbstractArticle|null find($id, $lockMode = null, $lockVersion = null)
 * @method AbstractArticle|null findOneBySlug(string $slug)
 * @method AbstractArticle[]    findPublished(?int $limit = null, int $offset = 0)
 */
class ArticleRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use ArticleEntityManipulatorTrait;
    use PublishableRepositoryTrait;
    use SluggedRepositoryTrait;

    /**
     * The application's own article, which Doctrine resolves ArticleInterface
     * to (`resolve_target_entities`): the registry finds no manager for an
     * interface, the metadata knows the class.
     */
    public function __construct(ManagerRegistry $registry)
    {
        ServiceEntityRepository::__construct(
            $registry,
            $registry->getManager()->getClassMetadata(ArticleInterface::class)->getName()
        );
    }

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewArticle(
        string $title,
        string $slug
    ): AbstractArticle {
        // The application's own article, ArticleInterface resolved to it.
        $className = $this->getClassName();

        return new $className($title, $slug);
    }

    public function saveNewArticle(
        string $title,
        string $slug
    ): AbstractArticle {
        $article = $this->createNewArticle($title, $slug);
        $this->save($article, flush: true);

        return $article;
    }

    /**
     * @return list<AbstractArticle> the published articles of a section, the latest first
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
     * @return list<AbstractArticle> the published articles holding a tag, the latest first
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
     * @return list<AbstractArticle> the published articles of an author, the latest first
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
