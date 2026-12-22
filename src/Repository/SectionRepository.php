<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\Section;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\SectionEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method Section|null find($id, $lockMode = null, $lockVersion = null)
 * @method Section|null findOneBySlug(string $slug)
 * @method Section      saveNewSection(string $title, string $slug)
 */
class SectionRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use SectionEntityManipulatorTrait;
    use SluggedRepositoryTrait;

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewSection(
        string $title,
        string $slug
    ): Section {
        return new Section($title, $slug);
    }

    /**
     * @return list<Section> every section, as the menu lists them
     */
    public function findAllByPosition(): array
    {
        return $this->findBy([], ['position' => 'ASC', 'title' => 'ASC']);
    }
}
