<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Wexample\SymfonyContent\Entity\Traits\SluggedEntityTrait;
use Wexample\SymfonyContent\Interface\SluggedEntityInterface;
use Wexample\SymfonyEditorial\Repository\SectionRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Traits\HasTitleTrait;

/**
 * One of the few subjects a media is organised by — AI, SEO, project
 * management —, as its menu lists them. An article belongs to one section at
 * most: what crosses the sections is a tag's to say.
 */
#[ORM\Entity(repositoryClass: SectionRepository::class)]
#[ORM\Table(name: 'editorial_section')]
class Section extends AbstractEntity implements SluggedEntityInterface, Stringable
{
    use HasTitleTrait;
    use SluggedEntityTrait;

    /** What the section covers, at the head of its page. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $description = null;

    /** Its place in the menu, the lowest first. */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $position = 0;

    public function __construct(
        string $title,
        string $slug
    ) {
        parent::__construct();

        $this->setTitle($title);
        $this->slug = $slug;
    }

    public function __toString(): string
    {
        return (string) $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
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
