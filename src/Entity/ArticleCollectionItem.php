<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyEditorial\Interface\ArticleInterface;
use Wexample\SymfonyEditorial\Interface\PositionedInterface;
use Wexample\SymfonyEditorial\Repository\ArticleCollectionItemRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;

/**
 * An article's place in a collection. An article may belong to several collections,
 * at a place of its own in each; once in each.
 */
#[ORM\Entity(repositoryClass: ArticleCollectionItemRepository::class)]
#[ORM\Table(name: 'editorial_article_collection_item')]
#[ORM\UniqueConstraint(columns: ['collection_id', 'article_id'])]
class ArticleCollectionItem extends AbstractEntity implements PositionedInterface
{
    #[ORM\ManyToOne(targetEntity: ArticleCollection::class, inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected ArticleCollection $collection;

    #[ORM\ManyToOne(targetEntity: ArticleInterface::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected AbstractArticle $article;

    /** From 1: the episode's number in a series. */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $position;

    public function __construct(
        ArticleCollection $collection,
        AbstractArticle $article,
        int $position
    ) {
        parent::__construct();

        $this->collection = $collection;
        $this->article = $article;
        $this->position = $position;
    }

    public function getArticleCollection(): ArticleCollection
    {
        return $this->collection;
    }

    public function getArticle(): AbstractArticle
    {
        return $this->article;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }
}
