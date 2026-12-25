<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Wexample\SymfonyContent\Entity\AbstractWritingEntity;
use Wexample\SymfonyContent\Entity\Traits\PublishableEntityTrait;
use Wexample\SymfonyContent\Entity\Traits\SluggedEntityTrait;
use Wexample\SymfonyContent\Interface\PublishableEntityInterface;
use Wexample\SymfonyContent\Interface\SluggedEntityInterface;
use Wexample\SymfonyEditorial\Helper\PositionHelper;
use Wexample\SymfonyEditorial\Repository\ArticleRepository;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;
use Wexample\SymfonyMedia\Entity\Media;
use Wexample\SymfonySeo\Entity\Traits\SeoEntityTrait;
use Wexample\SymfonySeo\Entity\Traits\SeoImageEntityTrait;
use Wexample\SymfonySeo\Interface\SeoEntityInterface;
use Wexample\SymfonySeo\Interface\SeoImageEntityInterface;
use Wexample\SymfonyTranslations\Attribute\Translatable;
use Wexample\SymfonyTranslations\Attribute\TranslatableSlug;
use Wexample\SymfonyTranslations\Interface\TranslationReadinessInterface;

/**
 * A text a media publishes: its title, the few lines introducing it, its body
 * written in markdown, under a cover. A draft until it has a publication date
 * (PublishableEntityTrait), read at an address of its own (SluggedEntityTrait).
 */
#[ORM\Entity(repositoryClass: ArticleRepository::class)]
#[ORM\Table(name: 'editorial_article')]
#[ORM\Index(columns: ['date_published'])]
#[Translatable(fields: ['title', 'summary', 'body', 'seoTitle', 'seoDescription'])]
#[TranslatableSlug(field: 'slug', from: 'title')]
class Article extends AbstractWritingEntity implements PublishableEntityInterface, SeoEntityInterface, SeoImageEntityInterface, SluggedEntityInterface, Stringable, TranslationReadinessInterface
{
    use PublishableEntityTrait;
    use SeoEntityTrait;
    use SeoImageEntityTrait;
    use SluggedEntityTrait;

    /** The few lines under the title, which the lists show too. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $summary = null;

    #[ORM\ManyToOne(targetEntity: Media::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Media $cover = null;

    /**
     * Its cover's picture drawn rather than shown: a Zdog scene, as js-zdog's
     * schema has it (schema/zdog-scene.schema.json); none, the application's
     * own.
     *
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $coverScene = null;

    #[ORM\ManyToOne(targetEntity: Section::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Section $section = null;

    /** @var Collection<int, Tag> */
    #[ORM\ManyToMany(targetEntity: Tag::class)]
    #[ORM\JoinTable(name: 'editorial_article_tag')]
    protected Collection $tags;

    /** @var Collection<int, ArticleAuthor> Who signed it, in the order of its byline. */
    #[ORM\OneToMany(targetEntity: ArticleAuthor::class, mappedBy: 'article', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    protected Collection $authorships;

    public function __construct(
        string $title,
        string $slug
    ) {
        parent::__construct();

        $this->setTitle($title);
        $this->slug = $slug;
        $this->tags = new ArrayCollection();
        $this->authorships = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->title;
    }

    /** Read in other languages once it is published: a draft is not worth an engine's work. */
    public function isReadyForTranslation(): bool
    {
        return $this->isPublished();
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

    public function getCover(): ?Media
    {
        return $this->cover;
    }

    public function setCover(?Media $cover): static
    {
        $this->cover = $cover;

        return $this;
    }

    /** @return array<string, mixed>|null */
    public function getCoverScene(): ?array
    {
        return $this->coverScene;
    }

    /** @param array<string, mixed>|null $coverScene */
    public function setCoverScene(?array $coverScene): static
    {
        $this->coverScene = $coverScene;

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
     * Its byline as kept; ArticleService adds and removes authors.
     *
     * @return Collection<int, ArticleAuthor>
     */
    public function getAuthorships(): Collection
    {
        return $this->authorships;
    }

    /**
     * Who signed it, in the order of its byline.
     *
     * @return list<UserEntityInterface>
     */
    public function getAuthors(): array
    {
        return array_map(
            static fn (ArticleAuthor $authorship): UserEntityInterface => $authorship->getUser(),
            PositionHelper::inOrder($this->authorships)
        );
    }

    public function findAuthorship(UserEntityInterface $user): ?ArticleAuthor
    {
        foreach ($this->authorships as $authorship) {
            if ($authorship->getUser() === $user) {
                return $authorship;
            }
        }

        return null;
    }
}
