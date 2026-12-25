<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyEditorial\Interface\ArticleInterface;
use Wexample\SymfonyEditorial\Interface\PositionedInterface;
use Wexample\SymfonyEditorial\Repository\ArticleAuthorRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;

/**
 * Who signed an article, at their place in its byline. The author is one of
 * the application's users (UserEntityInterface, resolved to its User class by
 * `doctrine.orm.resolve_target_entities`): a guest contributor has an account
 * too, used or not. Room for what an author did — wrote, translated — when a
 * byline needs it.
 */
#[ORM\Entity(repositoryClass: ArticleAuthorRepository::class)]
#[ORM\Table(name: 'editorial_article_author')]
#[ORM\UniqueConstraint(columns: ['article_id', 'user_id'])]
class ArticleAuthor extends AbstractEntity implements PositionedInterface
{
    #[ORM\ManyToOne(targetEntity: ArticleInterface::class, inversedBy: 'authorships')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected AbstractArticle $article;

    #[ORM\ManyToOne(targetEntity: UserEntityInterface::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected UserEntityInterface $user;

    /** From 1: who the byline names first. */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $position;

    public function __construct(
        AbstractArticle $article,
        UserEntityInterface $user,
        int $position
    ) {
        parent::__construct();

        $this->article = $article;
        $this->user = $user;
        $this->position = $position;
    }

    public function getArticle(): AbstractArticle
    {
        return $this->article;
    }

    public function getUser(): UserEntityInterface
    {
        return $this->user;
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
