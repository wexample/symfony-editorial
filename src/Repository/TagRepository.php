<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\Tag;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\TagEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method Tag|null find($id, $lockMode = null, $lockVersion = null)
 * @method Tag|null findOneBySlug(string $slug)
 * @method Tag      saveNewTag(string $title, string $slug)
 */
class TagRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use SluggedRepositoryTrait;
    use TagEntityManipulatorTrait;

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewTag(
        string $title,
        string $slug
    ): Tag {
        return new Tag($title, $slug);
    }

    /**
     * @param string|null $family null for the plain subjects, those of no family
     *
     * @return list<Tag> the tags of a family, by title
     */
    public function findByFamily(?string $family): array
    {
        return $this->findBy(['family' => $family], ['title' => 'ASC']);
    }
}
