<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Wexample\SymfonyContent\Entity\AbstractWritingEntity;
use Wexample\SymfonyContent\Entity\Traits\PublishableEntityTrait;
use Wexample\SymfonyContent\Entity\Traits\SluggedEntityTrait;
use Wexample\SymfonyContent\Interface\PublishableEntityInterface;
use Wexample\SymfonyContent\Interface\SluggedEntityInterface;
use Wexample\SymfonyEditorial\Repository\PageRepository;
use Wexample\SymfonySeo\Entity\Traits\SeoEntityTrait;
use Wexample\SymfonySeo\Entity\Traits\SeoImageEntityTrait;
use Wexample\SymfonySeo\Interface\SeoEntityInterface;
use Wexample\SymfonySeo\Interface\SeoImageEntityInterface;
use Wexample\SymfonyTranslations\Attribute\Translatable;
use Wexample\SymfonyTranslations\Attribute\TranslatableSlug;
use Wexample\SymfonyTranslations\Interface\TranslationReadinessInterface;

/**
 * A page a media keeps besides its articles — its legal notice, its
 * editorial line, an offer —: written like an article, filed under nothing,
 * signed by nobody. A draft until it has a publication date.
 */
#[ORM\Entity(repositoryClass: PageRepository::class)]
#[ORM\Table(name: 'editorial_page')]
#[Translatable(fields: ['title', 'body', 'seoTitle', 'seoDescription'])]
#[TranslatableSlug(field: 'slug', from: 'title')]
class Page extends AbstractWritingEntity implements PublishableEntityInterface, SeoEntityInterface, SeoImageEntityInterface, SluggedEntityInterface, Stringable, TranslationReadinessInterface
{
    use PublishableEntityTrait;
    use SeoEntityTrait;
    use SeoImageEntityTrait;
    use SluggedEntityTrait;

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
}
