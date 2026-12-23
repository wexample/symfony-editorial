<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Wexample\SymfonyContent\Entity\AbstractWritingEntity;
use Wexample\SymfonyContent\Entity\Traits\PublishableEntityTrait;
use Wexample\SymfonyContent\Entity\Traits\SluggedEntityTrait;
use Wexample\SymfonyContent\Interface\PublishableEntityInterface;
use Wexample\SymfonyContent\Interface\SluggedEntityInterface;
use Wexample\SymfonyEditorial\Repository\NewsletterRepository;
use Wexample\SymfonyTranslations\Attribute\Translatable;
use Wexample\SymfonyTranslations\Attribute\TranslatableSlug;
use Wexample\SymfonyTranslations\Interface\TranslationReadinessInterface;

/**
 * An issue of a media's newsletter, kept to be read on the site once sent:
 * its subject as its title, the line mail clients show after it as its
 * summary, its text in markdown. Published at the date it was sent: the
 * archive lists them by it. Sending it is the mailing tool's business.
 */
#[ORM\Entity(repositoryClass: NewsletterRepository::class)]
#[ORM\Table(name: 'editorial_newsletter')]
#[ORM\Index(columns: ['date_published'])]
#[Translatable(fields: ['title', 'summary', 'body'])]
#[TranslatableSlug(field: 'slug', from: 'title')]
class Newsletter extends AbstractWritingEntity implements PublishableEntityInterface, SluggedEntityInterface, Stringable, TranslationReadinessInterface
{
    use PublishableEntityTrait;
    use SluggedEntityTrait;

    /** The line a mail client shows after the subject (the preheader). */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $summary = null;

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
}
