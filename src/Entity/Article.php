<?php

namespace Wexample\SymfonyEditorial\Entity;

use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Wexample\SymfonyContent\Entity\Traits\PublishableEntityTrait;
use Wexample\SymfonyContent\Entity\Traits\SluggedEntityTrait;
use Wexample\SymfonyContent\Interface\PublishableEntityInterface;
use Wexample\SymfonyContent\Interface\SluggedEntityInterface;
use Wexample\SymfonyEditorial\Repository\ArticleRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Traits\HasDateCreatedTrait;
use Wexample\SymfonyHelpers\Entity\Traits\HasTitleTrait;
use Wexample\SymfonyMedia\Entity\Media;
use Wexample\SymfonyPerson\Entity\Person;

/**
 * A text a media publishes: its title, the few lines introducing it, its body
 * written in markdown, under a cover. A draft until it has a publication date
 * (PublishableEntityTrait), read at an address of its own (SluggedEntityTrait).
 */
#[ORM\Entity(repositoryClass: ArticleRepository::class)]
#[ORM\Table(name: 'editorial_article')]
#[ORM\Index(columns: ['date_published'])]
class Article extends AbstractEntity implements PublishableEntityInterface, SluggedEntityInterface, Stringable
{
    use HasDateCreatedTrait;
    use HasTitleTrait;
    use PublishableEntityTrait;
    use SluggedEntityTrait;

    /** The few lines under the title, which the lists show too. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $summary = null;

    /** Markdown. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $body = null;

    #[ORM\ManyToOne(targetEntity: Media::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Media $cover = null;

    /**
     * When its text was last revised in a way worth telling the reader
     * (« updated on… »): said by who revises it, never set by a save — a
     * typo fixed is not an update.
     */
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $dateModified = null;

    #[ORM\ManyToOne(targetEntity: Section::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Section $section = null;

    /** @var Collection<int, Tag> */
    #[ORM\ManyToMany(targetEntity: Tag::class)]
    #[ORM\JoinTable(name: 'editorial_article_tag')]
    protected Collection $tags;

    /** @var Collection<int, Person> Who wrote it, as its byline names them. */
    #[ORM\ManyToMany(targetEntity: Person::class)]
    #[ORM\JoinTable(name: 'editorial_article_author')]
    protected Collection $authors;

    public function __construct(
        string $title,
        string $slug
    ) {
        parent::__construct();

        $this->setTitle($title);
        $this->slug = $slug;
        $this->tags = new ArrayCollection();
        $this->authors = new ArrayCollection();
        $this->setDateCreatedNow();
    }

    public function __toString(): string
    {
        return (string) $this->title;
    }

    public function getSummary(): ?string
    {
        return $this->summary;
    }

    public function setSummary(?string $summary): static
    {
        $this->summary = $summary;

        return $this;
    }

    public function getBody(): ?string
    {
        return $this->body;
    }

    public function setBody(?string $body): static
    {
        $this->body = $body;

        return $this;
    }

    public function getCover(): ?Media
    {
        return $this->cover;
    }

    public function setCover(?Media $cover): static
    {
        $this->cover = $cover;

        return $this;
    }

    public function getDateModified(): ?DateTimeImmutable
    {
        return $this->dateModified;
    }

    public function setDateModified(?DateTimeImmutable $dateModified): static
    {
        $this->dateModified = $dateModified;

        return $this;
    }

    public function getSection(): ?Section
    {
        return $this->section;
    }

    public function setSection(?Section $section): static
    {
        $this->section = $section;

        return $this;
    }

    /**
     * @return Collection<int, Tag>
     */
    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function addTag(Tag $tag): static
    {
        if (! $this->tags->contains($tag)) {
            $this->tags->add($tag);
        }

        return $this;
    }

    public function removeTag(Tag $tag): static
    {
        $this->tags->removeElement($tag);

        return $this;
    }

    /**
     * @return Collection<int, Person>
     */
    public function getAuthors(): Collection
    {
        return $this->authors;
    }

    public function addAuthor(Person $author): static
    {
        if (! $this->authors->contains($author)) {
            $this->authors->add($author);
        }

        return $this;
    }

    public function removeAuthor(Person $author): static
    {
        $this->authors->removeElement($author);

        return $this;
    }
}
