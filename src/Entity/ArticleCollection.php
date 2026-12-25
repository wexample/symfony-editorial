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
use Wexample\SymfonyEditorial\Repository\ArticleCollectionRepository;
use Wexample\SymfonyMedia\Entity\Media;
use Wexample\SymfonySeo\Entity\Traits\SeoEntityTrait;
use Wexample\SymfonySeo\Entity\Traits\SeoImageEntityTrait;
use Wexample\SymfonySeo\Interface\SeoEntityInterface;
use Wexample\SymfonySeo\Interface\SeoImageEntityInterface;
use Wexample\SymfonyTranslations\Attribute\Translatable;
use Wexample\SymfonyTranslations\Attribute\TranslatableSlug;
use Wexample\SymfonyTranslations\Interface\TranslationReadinessInterface;

/**
 * Articles gathered around one question — « Steer or endure? » —, whatever
 * their section. A collection is read in any order; a series is a collection read
 * in the order of its articles (`ordered`), one episode after the other.
 *
 * Published on its own: a collection may wait for its articles, and an article
 * of a published collection still waits for its own date.
 */
#[ORM\Entity(repositoryClass: ArticleCollectionRepository::class)]
#[ORM\Table(name: 'editorial_article_collection')]
#[ORM\Index(columns: ['date_published'])]
#[Translatable(fields: ['title', 'summary', 'body', 'seoTitle', 'seoDescription'])]
#[TranslatableSlug(field: 'slug', from: 'title')]
class ArticleCollection extends AbstractWritingEntity implements PublishableEntityInterface, SeoEntityInterface, SeoImageEntityInterface, SluggedEntityInterface, Stringable, TranslationReadinessInterface
{
    use PublishableEntityTrait;
    use SeoEntityTrait;
    use SeoImageEntityTrait;
    use SluggedEntityTrait;

    /** The few lines under the title. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $summary = null;

    #[ORM\ManyToOne(targetEntity: Media::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Media $cover = null;

    /** A series: its articles are episodes, read in their order. */
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $ordered = false;

    /** @var Collection<int, ArticleCollectionItem> Its articles, in their order. */
    #[ORM\OneToMany(targetEntity: ArticleCollectionItem::class, mappedBy: 'collection', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    protected Collection $items;

    public function __construct(
        string $title,
        string $slug
    ) {
        parent::__construct();

        $this->setTitle($title);
        $this->slug = $slug;
        $this->items = new ArrayCollection();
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

    public function isOrdered(): bool
    {
        return $this->ordered;
    }

    public function setOrdered(bool $ordered): static
    {
        $this->ordered = $ordered;

        return $this;
    }

    /**
     * @return Collection<int, ArticleCollectionItem>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    /**
     * Its items by their position, whatever order the collection holds them
     * in: the database reads them in order, but one just added or moved stands
     * where it was put until the collection is read again.
     *
     * @return list<ArticleCollectionItem>
     */
    public function getItemsInOrder(): array
    {
        return PositionHelper::inOrder($this->items);
    }

    /**
     * Its articles in their order, drafts included: what those who write it
     * see.
     *
     * @return list<AbstractArticle>
     */
    public function getArticles(): array
    {
        return array_map(
            static fn (ArticleCollectionItem $item): AbstractArticle => $item->getArticle(),
            $this->getItemsInOrder()
        );
    }

    /**
     * Its articles in their order, those the public reads alone.
     *
     * @return list<AbstractArticle>
     */
    public function getPublishedArticles(): array
    {
        return array_values(array_filter(
            $this->getArticles(),
            static fn (AbstractArticle $article): bool => $article->isPublished()
        ));
    }

    public function findItem(AbstractArticle $article): ?ArticleCollectionItem
    {
        foreach ($this->items as $item) {
            if ($item->getArticle() === $article) {
                return $item;
            }
        }

        return null;
    }
}
