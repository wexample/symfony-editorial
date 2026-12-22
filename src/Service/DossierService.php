<?php

namespace Wexample\SymfonyEditorial\Service;

use Wexample\SymfonyEditorial\Entity\Article;
use Wexample\SymfonyEditorial\Entity\Dossier;
use Wexample\SymfonyEditorial\Entity\DossierItem;
use Wexample\SymfonyEditorial\Repository\DossierItemRepository;

/**
 * The articles of a dossier kept in line: numbered from 1 without a gap,
 * each once. Nothing is flushed: the caller decides when.
 */
class DossierService
{
    public function __construct(
        private readonly DossierItemRepository $itemRepository,
    ) {
    }

    /**
     * At the end, or at the place given, the following ones moved down. An
     * article already in the dossier is moved there rather than added twice.
     *
     * @param int|null $position from 1; past the end, the end
     */
    public function addArticle(
        Dossier $dossier,
        Article $article,
        ?int $position = null
    ): DossierItem {
        $items = $dossier->getItems();
        $item = $dossier->findItem($article);

        if (null === $item) {
            $item = $this->itemRepository->createNewDossierItem($dossier, $article, $items->count() + 1);
            $items->add($item);
        }

        $ordered = array_values(array_filter(
            $dossier->getItemsInOrder(),
            static fn (DossierItem $other): bool => $other !== $item
        ));
        $index = null === $position ? count($ordered) : max(0, min($position - 1, count($ordered)));
        array_splice($ordered, $index, 0, [$item]);

        $this->renumber($ordered);

        return $item;
    }

    /** The following ones moved up; nothing if the article is not in it. */
    public function removeArticle(
        Dossier $dossier,
        Article $article
    ): void {
        $item = $dossier->findItem($article);

        if (null === $item) {
            return;
        }

        $dossier->getItems()->removeElement($item);
        $this->renumber($dossier->getItemsInOrder());
    }

    /**
     * The article read before and the one read after, in a series
     * (`ordered`), among those the public reads; null at either end, and for
     * an article not in it.
     *
     * @return array{previous: ?Article, next: ?Article}
     */
    public function getNeighbours(
        Dossier $dossier,
        Article $article
    ): array {
        $articles = $dossier->getPublishedArticles();
        $index = array_search($article, $articles, true);

        if (false === $index) {
            return ['previous' => null, 'next' => null];
        }

        return [
            'previous' => $articles[$index - 1] ?? null,
            'next' => $articles[$index + 1] ?? null,
        ];
    }

    /**
     * @param list<DossierItem> $items
     */
    private function renumber(array $items): void
    {
        foreach ($items as $index => $item) {
            $item->setPosition($index + 1);
        }
    }
}
