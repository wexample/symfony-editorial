`wexample/symfony-editorial` is what a media publishes, as entities of its own: articles, the sections and tags they are filed under, the dossiers and series gathering them. What any written content shares — its publication date, its address — is `wexample/symfony-content`'s; its pictures are `wexample/symfony-media`'s, its authors `wexample/symfony-person`'s. Installing it creates its tables (`editorial_*`): an application that only wants a publication date on an entity of its own installs symfony-content alone.

## The entities

| Entity | What it is |
|---|---|
| `Article` | A title, a summary, a body in markdown, a cover; a draft until it has a publication date (`PublishableEntityTrait`), at an address of its own (`SluggedEntityTrait`). Its `dateModified` is set by who revises it — « updated on… » —, never by a save. |
| `Section` | One of the few subjects a media is organised by, in the order of its menu (`position`). An article belongs to one at most. |
| `Tag` | A word articles of any section share. Its `family` sets apart those listed on their own — `profile` for the readers an article is written for; null for a plain subject. |
| `Dossier` | Articles gathered around one question, whatever their section, through `DossierItem`. A series is a dossier whose articles are episodes read in their order (`ordered`). Published on its own: a published dossier still shows only the published ones of its articles. |

Every entity with an address is created with its slug, which symfony-content's `SlugService` makes unique:

```php
$slug = $slugService->createUniqueSlug($articleRepository, $title);
$article = $articleRepository->saveNewArticle($title, $slug);
```

## Reading them

`ArticleRepository`: `findPublished()`, `findPublishedBySection()`, `findPublishedByTag()`, `findPublishedByAuthor()` — the latest first, a page of them with `limit` and `offset` —, and `createPublishedQueryBuilder()` for an application to narrow down further. `DossierRepository::findPublishedByArticle()` gives the dossiers an article stands in.

A page showing one of them asks symfony-content's `PublicationAccessService::denyUnlessViewable()`: a draft is not found for the public, and read by those who write.

## A dossier's articles

`DossierService` keeps them in line, numbered from 1 without a gap, each once:

```php
$dossierService->addArticle($dossier, $article);              // at the end
$dossierService->addArticle($dossier, $article, position: 1); // first, the others moved down — or moved there if already in it
$dossierService->removeArticle($dossier, $article);           // the gap closed
['previous' => $previous, 'next' => $next] = $dossierService->getNeighbours($dossier, $article);
```

`Dossier::getArticles()` lists them in their order, drafts included; `getPublishedArticles()` those the public reads, which is also what `getNeighbours()` walks — the episode after the last published one is not offered.
