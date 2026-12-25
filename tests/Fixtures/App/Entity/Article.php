<?php

namespace Wexample\SymfonyEditorial\Tests\Fixtures\App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyEditorial\Entity\AbstractArticle;
use Wexample\SymfonyEditorial\Entity\Traits\ArticleAuthorshipsTrait;
use Wexample\SymfonyEditorial\Repository\ArticleRepository;

/**
 * The application's article, as the fixture declares it: nothing of its own
 * beside what the package gives.
 */
#[ORM\Entity(repositoryClass: ArticleRepository::class)]
#[ORM\Table(name: 'editorial_article')]
#[ORM\Index(columns: ['date_published'])]
class Article extends AbstractArticle
{
    use ArticleAuthorshipsTrait;
}
