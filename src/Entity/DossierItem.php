<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyEditorial\Interface\PositionedInterface;
use Wexample\SymfonyEditorial\Repository\DossierItemRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;

/**
 * An article's place in a dossier. An article may belong to several dossiers,
 * at a place of its own in each; once in each.
 */
#[ORM\Entity(repositoryClass: DossierItemRepository::class)]
#[ORM\Table(name: 'editorial_dossier_item')]
#[ORM\UniqueConstraint(columns: ['dossier_id', 'article_id'])]
class DossierItem extends AbstractEntity implements PositionedInterface
{
    #[ORM\ManyToOne(targetEntity: Dossier::class, inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Dossier $dossier;

    #[ORM\ManyToOne(targetEntity: Article::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Article $article;

    /** From 1: the episode's number in a series. */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $position;

    public function __construct(
        Dossier $dossier,
        Article $article,
        int $position
    ) {
        parent::__construct();

        $this->dossier = $dossier;
        $this->article = $article;
        $this->position = $position;
    }

    public function getDossier(): Dossier
    {
        return $this->dossier;
    }

    public function getArticle(): Article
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
