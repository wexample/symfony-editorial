<?php

namespace Wexample\SymfonyEditorial\Service;

use Wexample\SymfonyEditorial\Entity\AbstractArticle;
use Wexample\SymfonyEditorial\Entity\ArticleCollection;
use Wexample\SymfonyEditorial\Entity\ArticleCollectionItem;
use Wexample\SymfonyEditorial\Helper\PositionHelper;
use Wexample\SymfonyEditorial\Repository\ArticleCollectionItemRepository;

/**
 * The articles of a collection kept in line: numbered from 1 without a gap,
 * each once. Nothing is flushed: the caller decides when.
 */
class ArticleCollectionService
{
    public function __construct(
        private readonly ArticleCollectionItemRepository $itemRepository,
    ) {
    }

    /**
     * At the end, or at the place given, the following ones moved down. An
     * article already in the collection is moved there rather than added twice.
     *
     * @param int|null $position from 1; past the end, the end
     */
    public function addArticle(
        ArticleCollection $collection,
        AbstractArticle $article,
        ?int $position = null
    ): ArticleCollectionItem {
        $items = $collection->getItems();
        $item = $collection->findItem($article);

        if (null === $item) {
            $item = $this->itemRepository->createNewArticleCollectionItem($collection, $article, $items->count() + 1);
            $items->add($item);
        }

        PositionHelper::place($items, $item, $position);

        return $item;
    }

    /** The following ones moved up; nothing if the article is not in it. */
    public function removeArticle(
        ArticleCollection $collection,
        AbstractArticle $article
    ): void {
        $item = $collection->findItem($article);

        if (null === $item) {
            return;
        }

        $collection->getItems()->removeElement($item);
        PositionHelper::renumber($collection->getItems());
    }

    /**
     * The article read before and the one read after, in a series
     * (`ordered`), among those the public reads; null at either end, and for
     * an article not in it.
     *
     * @return array{previous: ?AbstractArticle, next: ?AbstractArticle}
     */
    public function getNeighbours(
        ArticleCollection $collection,
        AbstractArticle $article
    ): array {
        $articles = $collection->getPublishedArticles();
        $index = array_search($article, $articles, true);

        if (false === $index) {
            return ['previous' => null, 'next' => null];
        }

        return [
            'previous' => $articles[$index - 1] ?? null,
            'next' => $articles[$index + 1] ?? null,
        ];
    }
}
