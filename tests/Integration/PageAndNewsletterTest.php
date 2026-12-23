<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

use DateTimeImmutable;
use Wexample\SymfonyEditorial\Repository\NewsletterRepository;
use Wexample\SymfonyEditorial\Repository\PageRepository;

class PageAndNewsletterTest extends AbstractEditorialTestCase
{
    public function testAPageIsFoundByItsSlugAndReadOncePublished(): void
    {
        $pages = self::getContainer()->get(PageRepository::class);
        $page = $pages->saveNewPage('Mentions légales', 'mentions-legales');
        $page->setBody('Éditeur : Wexample.');
        $this->entityManager->flush();

        $this->assertSame($page, $pages->findOneBySlug('mentions-legales'));
        $this->assertSame([], $pages->findPublished());

        $page->publish();
        $this->entityManager->flush();
        $this->assertSame([$page], $pages->findPublished());
    }

    public function testTheArchiveListsTheIssuesSentTheLatestFirst(): void
    {
        $newsletters = self::getContainer()->get(NewsletterRepository::class);
        $october = $newsletters->saveNewNewsletter('Octobre', 'octobre')->setDatePublished(new DateTimeImmutable('2025-10-01 06:00'));
        $november = $newsletters->saveNewNewsletter('Novembre', 'novembre')->setDatePublished(new DateTimeImmutable('2025-11-03 06:00'));
        $newsletters->saveNewNewsletter('Décembre', 'decembre')->setSummary('À venir');
        $this->entityManager->flush();

        $this->assertSame([$november, $october], $newsletters->findPublished());
    }
}
