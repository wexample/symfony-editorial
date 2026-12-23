<?php

namespace Wexample\SymfonyEditorial\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Wexample\SymfonyContent\Entity\Traits\SluggedEntityTrait;
use Wexample\SymfonyContent\Interface\SluggedEntityInterface;
use Wexample\SymfonyEditorial\Repository\TagRepository;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Traits\HasDescriptionTrait;
use Wexample\SymfonyHelpers\Entity\Traits\HasTitleTrait;
use Wexample\SymfonyTranslations\Attribute\Translatable;
use Wexample\SymfonyTranslations\Attribute\TranslatableSlug;

/**
 * A word articles of any section share: a subject (`AI Act`), or who they are
 * written for (`Decision-maker`). An article holds as many as it needs.
 */
#[ORM\Entity(repositoryClass: TagRepository::class)]
#[ORM\Table(name: 'editorial_tag')]
#[ORM\Index(columns: ['family'])]
#[Translatable(fields: ['title', 'description'])]
#[TranslatableSlug(field: 'slug', from: 'title')]
class Tag extends AbstractEntity implements SluggedEntityInterface, Stringable
{
    use HasDescriptionTrait;
    use HasTitleTrait;
    use SluggedEntityTrait;

    /**
     * What kind of tag it is, in the application's words, for those listed
     * apart from the others: `profile` for the readers an article is written
     * for. Null for a plain subject.
     */
    #[ORM\Column(type: Types::STRING, length: 64, nullable: true)]
    protected ?string $family = null;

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

    public function getFamily(): ?string
    {
        return $this->family;
    }

    public function setFamily(?string $family): static
    {
        $this->family = $family;

        return $this;
    }
}
