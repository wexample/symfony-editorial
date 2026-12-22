<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Wexample\SymfonyContent\Entity\Traits\PublishableEntityTrait;
use Wexample\SymfonyContent\Entity\Traits\SluggedEntityTrait;
use Wexample\SymfonyContent\Interface\PublishableEntityInterface;
use Wexample\SymfonyContent\Interface\SluggedEntityInterface;
use Wexample\SymfonyEditorial\Repository\DossierRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Traits\HasDateCreatedTrait;
use Wexample\SymfonyHelpers\Entity\Traits\HasTitleTrait;
use Wexample\SymfonyMedia\Entity\Media;

/**
 * Articles gathered around one question — « Steer or endure? » —, whatever
 * their section. A dossier is read in any order; a series is a dossier read
 * in the order of its articles (`ordered`), one episode after the other.
 *
 * Published on its own: a dossier may wait for its articles, and an article
 * of a published dossier still waits for its own date.
 */
#[ORM\Entity(repositoryClass: DossierRepository::class)]
#[ORM\Table(name: 'editorial_dossier')]
#[ORM\Index(columns: ['date_published'])]
class Dossier extends AbstractEntity implements PublishableEntityInterface, SluggedEntityInterface, Stringable
{
    use HasDateCreatedTrait;
    use HasTitleTrait;
    use PublishableEntityTrait;
    use SluggedEntityTrait;

    /** The few lines under the title. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $summary = null;

    /** What introduces the dossier on its page, in markdown. */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $body = null;

    #[ORM\ManyToOne(targetEntity: Media::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Media $cover = null;

    /** A series: its articles are episodes, read in their order. */
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $ordered = false;

    /** @var Collection<int, DossierItem> Its articles, in their order. */
    #[ORM\OneToMany(targetEntity: DossierItem::class, mappedBy: 'dossier', cascade: ['persist'], orphanRemoval: true)]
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
     * @return Collection<int, DossierItem>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    /**
     * Its items by their position, whatever order the collection holds them
     * in: the database reads them in order, but one just added or moved stands
     * where it was put until the dossier is read again.
     *
     * @return list<DossierItem>
     */
    public function getItemsInOrder(): array
    {
        $items = $this->items->toArray();
        usort($items, static fn (DossierItem $a, DossierItem $b): int => $a->getPosition() <=> $b->getPosition());

        return $items;
    }

    /**
     * Its articles in their order, drafts included: what those who write it
     * see.
     *
     * @return list<Article>
     */
    public function getArticles(): array
    {
        return array_map(
            static fn (DossierItem $item): Article => $item->getArticle(),
            $this->getItemsInOrder()
        );
    }

    /**
     * Its articles in their order, those the public reads alone.
     *
     * @return list<Article>
     */
    public function getPublishedArticles(): array
    {
        return array_values(array_filter(
            $this->getArticles(),
            static fn (Article $article): bool => $article->isPublished()
        ));
    }

    public function findItem(Article $article): ?DossierItem
    {
        foreach ($this->items as $item) {
            if ($item->getArticle() === $article) {
                return $item;
            }
        }

        return null;
    }
}
