<?php

namespace Wexample\SymfonyEditorial\Repository;

use Wexample\SymfonyContent\Interface\SluggedRepositoryInterface;
use Wexample\SymfonyContent\Repository\Traits\PublishableRepositoryTrait;
use Wexample\SymfonyContent\Repository\Traits\SluggedRepositoryTrait;
use Wexample\SymfonyEditorial\Entity\Newsletter;
use Wexample\SymfonyEditorial\Entity\Traits\Manipulator\NewsletterEntityManipulatorTrait;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;

/**
 * @method Newsletter|null find($id, $lockMode = null, $lockVersion = null)
 * @method Newsletter|null findOneBySlug(string $slug)
 * @method Newsletter[]    findPublished(?int $limit = null, int $offset = 0) the archive, the latest first
 * @method Newsletter      saveNewNewsletter(string $title, string $slug)
 */
class NewsletterRepository extends AbstractRepository implements SluggedRepositoryInterface
{
    use NewsletterEntityManipulatorTrait;
    use PublishableRepositoryTrait;
    use SluggedRepositoryTrait;

    /**
     * The slug is the caller's to make unique: symfony-content's SlugService does.
     */
    public function createNewNewsletter(
        string $title,
        string $slug
    ): Newsletter {
        return new Newsletter($title, $slug);
    }
}
