<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

use DateTimeImmutable;
use Wexample\SymfonyEditorial\Entity\Dossier;
use Wexample\SymfonyEditorial\Repository\DossierRepository;
use Wexample\SymfonyEditorial\Service\DossierService;

/**
 * A series of three episodes, the last one still a draft.
 */
class DossierTest extends AbstractEditorialTestCase
{
    private DossierService $service;

    private DossierRepository $dossiers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = self::getContainer()->get('test.dossier_service');
        $this->dossiers = self::getContainer()->get('test.dossier_repository');
    }

    public function testArticlesAreAddedAtTheEndOrAtThePlaceGiven(): void
    {
        $dossier = $this->series();
        $intro = $this->article('Intro');

        $this->service->addArticle($dossier, $intro, position: 1);

        $this->assertSame(['Intro', 'Basics', 'Stakes', 'ROI'], $this->titles($dossier->getArticles()));
        $this->assertSame([1, 2, 3, 4], $this->positions($dossier));
    }

    public function testAnArticleAlreadyInItIsMovedNotAddedTwice(): void
    {
        $dossier = $this->series();
        $roi = $dossier->getArticles()[2];

        $this->service->addArticle($dossier, $roi, position: 1);

        $this->assertSame(['ROI', 'Basics', 'Stakes'], $this->titles($dossier->getArticles()));
        $this->assertSame([1, 2, 3], $this->positions($dossier));
    }

    public function testRemovingAnArticleClosesTheGap(): void
    {
        $dossier = $this->series();

        $this->service->removeArticle($dossier, $dossier->getArticles()[0]);

        $this->assertSame(['Stakes', 'ROI'], $this->titles($dossier->getArticles()));
        $this->assertSame([1, 2], $this->positions($dossier));
    }

    public function testThePublicReadsThePublishedEpisodesAndMovesFromOneToTheNext(): void
    {
        $dossier = $this->series();
        [$basics, $stakes, $roi] = $dossier->getArticles();

        $this->assertSame(['Basics', 'Stakes'], $this->titles($dossier->getPublishedArticles()));
        $this->assertSame(['previous' => null, 'next' => $stakes], $this->service->getNeighbours($dossier, $basics));
        // The last published one leads nowhere: the draft after it is not read yet.
        $this->assertSame(['previous' => $basics, 'next' => null], $this->service->getNeighbours($dossier, $stakes));
        $this->assertSame(['previous' => null, 'next' => null], $this->service->getNeighbours($dossier, $roi));
    }

    public function testTheOrderSurvivesTheDatabase(): void
    {
        $dossier = $this->series();
        $this->service->addArticle($dossier, $dossier->getArticles()[2], position: 1);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $reloaded = $this->dossiers->findOneBySlug('automation');

        $this->assertSame(['ROI', 'Basics', 'Stakes'], $this->titles($reloaded->getArticles()));
    }

    public function testTheDossiersAnArticleBelongsTo(): void
    {
        $dossier = $this->series();
        $basics = $dossier->getArticles()[0];
        $draft = $this->dossiers->saveNewDossier('Unpublished', 'unpublished');
        $this->service->addArticle($draft, $basics);
        $this->entityManager->flush();

        $this->assertSame([$dossier], $this->dossiers->findPublishedByArticle($basics));
    }

    private function series(): Dossier
    {
        $dossier = $this->dossiers->createNewDossier('Automation', 'automation')
            ->setOrdered(true)
            ->setDatePublished(new DateTimeImmutable('2026-03-01 09:00:00'));
        $this->entityManager->persist($dossier);

        foreach (['Basics' => '2026-03-01 09:00:00', 'Stakes' => '2026-03-10 09:00:00', 'ROI' => null] as $title => $published) {
            $this->service->addArticle($dossier, $this->article($title, $published));
        }
        $this->entityManager->flush();

        return $dossier;
    }

    /**
     * @return int[]
     */
    private function positions(Dossier $dossier): array
    {
        $positions = array_map(static fn ($item): int => $item->getPosition(), $dossier->getItems()->toArray());
        sort($positions);

        return $positions;
    }
}
