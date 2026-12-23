<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\PublishableRepositoryTrait;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\Page;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\PageEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method Page|null find($id, $lockMode = null, $lockVersion = null)
 * @method Page|null findOneBySlug(string $slug)
 * @method Page[]    findPublished(?int $limit = null, int $offset = 0)
 * @method Page      saveNewPage(string $title, string $slug)
 */
class PageRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use PageEntityManipulatorTrait;
    use PublishableRepositoryTrait;
    use SluggedRepositoryTrait;

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewPage(
        string $title,
        string $slug
    ): Page {
        return new Page($title, $slug);
    }
}
