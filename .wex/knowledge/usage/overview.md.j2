`wexample/symfony-editorial` is what a media publishes, as entities of its own: articles, the sections and tags they are filed under, the collections and series gathering them, the pages it keeps besides, the issues of its newsletter. What any written content shares — its publication date, its address — is `wexample/symfony-content`'s; its pictures are `wexample/symfony-media`'s; its authors are the application's users. Installing it creates its tables (`editorial_*`): an application that only wants a publication date on an entity of its own installs symfony-content alone.

## The entities

| Entity | What it is |
|---|---|
| `AbstractArticle` | Something written (symfony-content's `AbstractWritingEntity`: a title, a body in markdown, `dateCreated`, and `dateModified` dated by each save that changes it), with a summary and a cover; a draft until it has a publication date (`PublishableEntityTrait`), at an address of its own (`SluggedEntityTrait`). The application's own article extends it (see below). |
| `ArticleAuthor` | Who signed an article, at their place in its byline (`position`, from 1). |
| `Section` | One of the few subjects a media is organised by, in the order of its menu (`position`), with a description. An article belongs to one at most. |
| `Tag` | A word articles of any section share, with a description — what a profile's readers will find. Its `family` sets apart those listed on their own — `profile` for the readers an article is written for; null for a plain subject. |
| `ArticleCollection` | Something written too (`AbstractWritingEntity`: its title and its editorial in markdown), gathering articles around one question, whatever their section, through `ArticleCollectionItem`. A series is a collection whose articles are episodes read in their order (`ordered`). Published on its own: a published collection still shows only the published ones of its articles. |

| `Page` | Something written too, kept besides the articles — a legal notice, an editorial line, an offer —: filed under nothing, signed by nobody, published and at an address like them. |
| `Newsletter` | An issue of the newsletter, kept to be read on the site once sent: its subject as its title, its preheader as its summary, its text in markdown, published at the date it was sent — the archive is `findPublished()`, the latest first. Sending it is the mailing tool's business. |

Every one of them is read in the reader's language (symfony-translations' `#[Translatable]`), its slug with it (`#[TranslatableSlug]`); what is published only once it is.

Articles, collections and pages carry symfony-seo's fields too (`SeoEntityTrait`, `SeoImageEntityTrait`): a title and a description for search results, a picture for shared links, each an override of the page's own.

Every entity with an address is created with its slug, which symfony-content's `SlugService` makes unique:

```php
$slug = $slugService->createUniqueSlug($articleRepository, $title);
$article = $articleRepository->saveNewArticle($title, $slug);
```

## Its authors: the application's users

An author is one of the application's users, a guest contributor included: the package points at `UserEntityInterface` (symfony-helpers), which the application resolves to its own User class:

```yaml
doctrine:
  orm:
    resolve_target_entities:
      Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface: App\Entity\User
```

The byline is kept by `ArticleService`, as a collection's articles are by `ArticleCollectionService`:

```php
$articleService->addAuthor($article, $carole);              // last in the byline
$articleService->addAuthor($article, $guest, position: 1);  // first — or moved there if already in it
$articleService->removeAuthor($article, $guest);            // the gap closed
$article->getAuthors();                                     // the users, in the byline's order
```

## Reading them

`ArticleRepository`: `findPublished()`, `findPublishedBySection()`, `findPublishedByTag()`, `findPublishedByAuthor($user)` — the latest first, a page of them with `limit` and `offset` —, and `createPublishedQueryBuilder()` for an application to narrow down further. `ArticleCollectionRepository::findPublishedByArticle()` gives the collections an article stands in.

A page showing one of them asks symfony-content's `PublicationAccessService::denyUnlessViewable()`: a draft is not found for the public, and read by those who write.

## A collection's articles

`ArticleCollectionService` keeps them in line, numbered from 1 without a gap, each once:

```php
$collectionService->addArticle($collection, $article);              // at the end
$collectionService->addArticle($collection, $article, position: 1); // first, the others moved down — or moved there if already in it
$collectionService->removeArticle($collection, $article);           // the gap closed
['previous' => $previous, 'next' => $next] = $collectionService->getNeighbours($collection, $article);
```

`ArticleCollection::getArticles()` lists them in their order, drafts included; `getPublishedArticles()` those the public reads, which is also what `getNeighbours()` walks — the episode after the last published one is not offered.

## The application's article

The article is the application's own entity, so that it can carry what it
needs besides — a picture drawn in Zdog (symfony-zdog's `ZdogCoverEntityTrait`),
anything else — without the package knowing of it. It extends
`AbstractArticle`, keeps the table and the byline the package gives, and is
what `ArticleInterface` — the byline's and the collections' side — resolves to:

```php
#[ORM\Entity(repositoryClass: ArticleRepository::class)]
#[ORM\Table(name: 'editorial_article')]
#[ORM\Index(columns: ['date_published'])]
class Article extends AbstractArticle
{
    // The byline: a one-to-many, which Doctrine does not let a mapped
    // superclass hold.
    use ArticleAuthorshipsTrait;
}
```

```yaml
doctrine:
    orm:
        resolve_target_entities:
            Wexample\SymfonyEditorial\Interface\ArticleInterface: App\Entity\Article
```

`ArticleRepository` creates and reads that class (`createNewArticle()`,
`saveNewArticle()`). What names an entity by its class — a translation, a
comment — names the application's.
