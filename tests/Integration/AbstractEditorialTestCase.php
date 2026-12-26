<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;
use Wexample\SymfonyEditorial\Repository\ArticleRepository;
use Wexample\SymfonyEditorial\Tests\Fixtures\App\Entity\Article;

/**
 * A schema of its own for each test, read on 3 April 2026.
 */
abstract class AbstractEditorialTestCase extends KernelTestCase
{
    use ClockSensitiveTrait;

    protected EntityManagerInterface $entityManager;

    protected ArticleRepository $articles;

    protected function setUp(): void
    {
        self::bootKernel();
        self::mockTime('2026-04-03 10:00:00');

        $this->entityManager = self::getContainer()->get('doctrine')->getManager();
        (new SchemaTool($this->entityManager))->createSchema($this->entityManager->getMetadataFactory()->getAllMetadata());
        $this->articles = self::getContainer()->get('test.article_repository');
    }

    /**
     * @param string|null $published when it came out; null, a draft
     */
    protected function article(
        string $title,
        ?string $published = '2026-03-01 09:00:00'
    ): Article {
        $article = $this->articles->createNewArticle($title, strtolower(str_replace(' ', '-', $title)));
        $article->setDatePublished(null === $published ? null : new DateTimeImmutable($published));
        $this->entityManager->persist($article);

        return $article;
    }

    /**
     * @param Article[] $articles
     *
     * @return string[]
     */
    protected function titles(array $articles): array
    {
        return array_map(static fn (Article $article): string => (string) $article->getTitle(), $articles);
    }
}
