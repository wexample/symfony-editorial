<?php

namespace Wexample\SymfonyEditorial\Entity\Traits;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyEditorial\Entity\ArticleAuthor;
use Wexample\SymfonyEditorial\Helper\PositionHelper;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;

/**
 * An article's byline, in the application's own article: a list of its
 * authors kept from the other side (ArticleAuthor), which Doctrine does not
 * let a mapped superclass — AbstractArticle — hold.
 */
trait ArticleAuthorshipsTrait
{
    /** @var Collection<int, ArticleAuthor> Who signed it, in the order of its byline. */
    #[ORM\OneToMany(targetEntity: ArticleAuthor::class, mappedBy: 'article', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    protected Collection $authorships;

    protected function initializeAuthorships(): void
    {
        $this->authorships = new ArrayCollection();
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
