<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

use Wexample\SymfonyEditorial\Tests\Fixtures\App\Entity\Member;
use Wexample\SymfonyMedia\Entity\Media;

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
        [$carole, $guest] = $this->members('Carole', 'Guest');
        $byline = self::getContainer()->get('test.article_service');

        $byline->addAuthor($this->article('Hers', '2026-04-01 09:00:00'), $carole);
        $shared = $this->article('Shared', '2026-03-01 09:00:00');
        $byline->addAuthor($shared, $carole);
        $byline->addAuthor($shared, $guest);
        $byline->addAuthor($this->article('Hers unpublished', null), $carole);
        $this->entityManager->flush();

        $this->assertSame(['Hers', 'Shared'], $this->titles($this->articles->findPublishedByAuthor($carole)));
        $this->assertSame(['Shared'], $this->titles($this->articles->findPublishedByAuthor($guest)));
    }

    public function testTheBylineKeepsItsOrder(): void
    {
        [$carole, $lionel, $guest] = $this->members('Carole', 'Lionel', 'Guest');
        $byline = self::getContainer()->get('test.article_service');
        $article = $this->article('Signed');

        $byline->addAuthor($article, $carole);
        $byline->addAuthor($article, $lionel);
        $byline->addAuthor($article, $guest, position: 1);
        $this->assertSame(['Guest', 'Carole', 'Lionel'], $this->names($article->getAuthors()));

        // Signing twice moves, never doubles.
        $byline->addAuthor($article, $carole, position: 3);
        $this->assertSame(['Guest', 'Lionel', 'Carole'], $this->names($article->getAuthors()));

        $byline->removeAuthor($article, $guest);
        $this->assertSame(['Lionel', 'Carole'], $this->names($article->getAuthors()));
        // Numbered again without a gap, whatever order the collection holds them in.
        $positions = array_map(static fn ($authorship): int => $authorship->getPosition(), $article->getAuthorships()->toArray());
        sort($positions);
        $this->assertSame([1, 2], $positions);

        $this->entityManager->flush();
        $this->entityManager->clear();
        $this->assertSame(['Lionel', 'Carole'], $this->names($this->articles->findOneBySlug('signed')->getAuthors()));
    }

    /**
     * @return list<Member>
     */
    private function members(string ...$names): array
    {
        $members = array_map(static fn (string $name): Member => new Member($name), $names);
        array_walk($members, $this->entityManager->persist(...));

        return $members;
    }

    /**
     * @param Member[] $members
     *
     * @return string[]
     */
    private function names(array $members): array
    {
        return array_map(static fn (Member $member): string => $member->getName(), $members);
    }

    public function testItsSeoWordsAndPictureAreKept(): void
    {
        $picture = (new Media('cover-share.png'))->setMimeType('image/png');
        $this->entityManager->persist($picture);
        $this->article('Shared')
            ->setSeoTitle('Piloter ou subir ?')
            ->setSeoDescription('Les arbitrages avant de déployer l’IA.')
            ->setSeoImage($picture);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $article = $this->articles->findOneBySlug('shared');
        $this->assertSame('Piloter ou subir ?', $article->getSeoTitle());
        $this->assertSame('Les arbitrages avant de déployer l’IA.', $article->getSeoDescription());
        $this->assertInstanceOf(Media::class, $article->getSeoImage());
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
