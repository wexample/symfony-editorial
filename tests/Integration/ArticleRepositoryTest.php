<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

/**
 * Two sections, a subject tag and a profile tag, one author.
 */
class ArticleRepositoryTest extends AbstractEditorialTestCase
{
    public function testAnArticleIsFiledInASectionAndUnderTags(): void
    {
        $ai = self::getContainer()->get('test.section_repository')->saveNewSection('AI', 'ai');
        $seo = self::getContainer()->get('test.section_repository')->saveNewSection('SEO', 'seo');
        $tags = self::getContainer()->get('test.tag_repository');
        $actAct = $tags->saveNewTag('AI Act', 'ai-act');
        $decider = $tags->saveNewTag('Decision-maker', 'decision-maker')->setFamily('profile');

        $this->article('Risks', '2026-04-02 09:00:00')->setSection($ai)->addTag($actAct)->addTag($decider);
        $this->article('Canvas', '2026-03-20 09:00:00')->setSection($ai)->addTag($actAct);
        $this->article('Zero click')->setSection($seo)->addTag($decider);
        $this->article('Draft', null)->setSection($ai)->addTag($actAct);
        $this->entityManager->flush();

        $this->assertSame(['Risks', 'Canvas'], $this->titles($this->articles->findPublishedBySection($ai)));
        $this->assertSame(['Risks', 'Canvas'], $this->titles($this->articles->findPublishedByTag($actAct)));
        $this->assertSame(['Risks', 'Zero click'], $this->titles($this->articles->findPublishedByTag($decider)));
        $this->assertSame(['Risks'], $this->titles($this->articles->findPublishedBySection($ai, limit: 1)));
        $this->assertSame(['decision-maker'], array_map(
            static fn ($tag): string => $tag->getSlug(),
            $tags->findByFamily('profile')
        ));
        $this->assertSame(['ai-act'], array_map(
            static fn ($tag): string => $tag->getSlug(),
            $tags->findByFamily(null)
        ));
    }

    public function testTheArticlesOfAnAuthor(): void
    {
        $people = self::getContainer()->get('test.person_repository');
        $carole = $people->saveNewPerson('Carole Lavocat', 'carole-lavocat');
        $guest = $people->saveNewPerson('A Guest', 'a-guest');

        $this->article('Hers', '2026-04-01 09:00:00')->addAuthor($carole);
        $this->article('Shared', '2026-03-01 09:00:00')->addAuthor($carole)->addAuthor($guest);
        $this->article('Hers unpublished', null)->addAuthor($carole);
        $this->entityManager->flush();

        $this->assertSame(['Hers', 'Shared'], $this->titles($this->articles->findPublishedByAuthor($carole)));
        $this->assertSame(['Shared'], $this->titles($this->articles->findPublishedByAuthor($guest)));
    }

    public function testAnArticleIsFoundByItsAddressAndOnlyPublishedOnesAreListed(): void
    {
        $this->article('Out');
        $this->article('Scheduled', '2026-04-05 08:00:00');
        $this->entityManager->flush();

        $this->assertSame('Scheduled', $this->articles->findOneBySlug('scheduled')?->getTitle());
        $this->assertSame(['Out'], $this->titles($this->articles->findPublished()));

        self::mockTime('2026-04-05 08:00:00');
        $this->assertSame(['Scheduled', 'Out'], $this->titles($this->articles->findPublished()));
    }
}
