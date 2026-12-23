<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

use DateTimeImmutable;
use Wexample\SymfonyEditorial\Entity\ArticleCollection;
use Wexample\SymfonyEditorial\Repository\ArticleCollectionRepository;
use Wexample\SymfonyEditorial\Service\ArticleCollectionService;

/**
 * A series of three episodes, the last one still a draft.
 */
class ArticleCollectionTest extends AbstractEditorialTestCase
{
    private ArticleCollectionService $service;

    private ArticleCollectionRepository $collections;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = self::getContainer()->get('test.article_collection_service');
        $this->collections = self::getContainer()->get('test.article_collection_repository');
    }

    public function testArticlesAreAddedAtTheEndOrAtThePlaceGiven(): void
    {
        $collection = $this->series();
        $intro = $this->article('Intro');

        $this->service->addArticle($collection, $intro, position: 1);

        $this->assertSame(['Intro', 'Basics', 'Stakes', 'ROI'], $this->titles($collection->getArticles()));
        $this->assertSame([1, 2, 3, 4], $this->positions($collection));
    }

    public function testAnArticleAlreadyInItIsMovedNotAddedTwice(): void
    {
        $collection = $this->series();
        $roi = $collection->getArticles()[2];

        $this->service->addArticle($collection, $roi, position: 1);

        $this->assertSame(['ROI', 'Basics', 'Stakes'], $this->titles($collection->getArticles()));
        $this->assertSame([1, 2, 3], $this->positions($collection));
    }

    public function testRemovingAnArticleClosesTheGap(): void
    {
        $collection = $this->series();

        $this->service->removeArticle($collection, $collection->getArticles()[0]);

        $this->assertSame(['Stakes', 'ROI'], $this->titles($collection->getArticles()));
        $this->assertSame([1, 2], $this->positions($collection));
    }

    public function testThePublicReadsThePublishedEpisodesAndMovesFromOneToTheNext(): void
    {
        $collection = $this->series();
        [$basics, $stakes, $roi] = $collection->getArticles();

        $this->assertSame(['Basics', 'Stakes'], $this->titles($collection->getPublishedArticles()));
        $this->assertSame(['previous' => null, 'next' => $stakes], $this->service->getNeighbours($collection, $basics));
        // The last published one leads nowhere: the draft after it is not read yet.
        $this->assertSame(['previous' => $basics, 'next' => null], $this->service->getNeighbours($collection, $stakes));
        $this->assertSame(['previous' => null, 'next' => null], $this->service->getNeighbours($collection, $roi));
    }

    public function testTheOrderSurvivesTheDatabase(): void
    {
        $collection = $this->series();
        $this->service->addArticle($collection, $collection->getArticles()[2], position: 1);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $reloaded = $this->collections->findOneBySlug('automation');

        $this->assertSame(['ROI', 'Basics', 'Stakes'], $this->titles($reloaded->getArticles()));
    }

    public function testTheArticleCollectionsAnArticleBelongsTo(): void
    {
        $collection = $this->series();
        $basics = $collection->getArticles()[0];
        $draft = $this->collections->saveNewArticleCollection('Unpublished', 'unpublished');
        $this->service->addArticle($draft, $basics);
        $this->entityManager->flush();

        $this->assertSame([$collection], $this->collections->findPublishedByArticle($basics));
    }

    private function series(): ArticleCollection
    {
        $collection = $this->collections->createNewArticleCollection('Automation', 'automation')
            ->setOrdered(true)
            ->setDatePublished(new DateTimeImmutable('2026-03-01 09:00:00'));
        $this->entityManager->persist($collection);

        foreach (['Basics' => '2026-03-01 09:00:00', 'Stakes' => '2026-03-10 09:00:00', 'ROI' => null] as $title => $published) {
            $this->service->addArticle($collection, $this->article($title, $published));
        }
        $this->entityManager->flush();

        return $collection;
    }

    /**
     * @return int[]
     */
    private function positions(ArticleCollection $collection): array
    {
        $positions = array_map(static fn ($item): int => $item->getPosition(), $collection->getItems()->toArray());
        sort($positions);

        return $positions;
    }
}
