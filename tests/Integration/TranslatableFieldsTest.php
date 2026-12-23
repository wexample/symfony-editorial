<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

use ReflectionClass;
use Wexample\SymfonyEditorial\Entity\Article;
use Wexample\SymfonyEditorial\Entity\ArticleCollection;
use Wexample\SymfonyEditorial\Entity\Newsletter;
use Wexample\SymfonyEditorial\Entity\Page;
use Wexample\SymfonyEditorial\Entity\Section;
use Wexample\SymfonyEditorial\Entity\Tag;
use Wexample\SymfonyTranslations\Attribute\Translatable;
use Wexample\SymfonyTranslations\Attribute\TranslatableSlug;

/**
 * What each kind serves in the reader's language names fields it maps: a
 * name misspelt would be read as nothing to translate, silently.
 */
class TranslatableFieldsTest extends AbstractEditorialTestCase
{
    public function testTheFieldsNamedAreMapped(): void
    {
        foreach ([Article::class, ArticleCollection::class, Newsletter::class, Page::class, Section::class, Tag::class] as $className) {
            $reflection = new ReflectionClass($className);
            $fields = $this->entityManager->getClassMetadata($className)->getFieldNames();
            $slug = $reflection->getAttributes(TranslatableSlug::class)[0]->newInstance();
            $translatable = $reflection->getAttributes(Translatable::class)[0]->newInstance()->fields;

            foreach ([...$translatable, $slug->field] as $field) {
                $this->assertContains($field, $fields, $className.'::'.$field);
            }

            $this->assertContains($slug->from, $translatable, $className.': the slug is made from a translated field');
        }
    }

    public function testAnArticleIsReadInOtherLanguagesOncePublished(): void
    {
        $article = $this->articles->createNewArticle('Piloter ou subir', 'piloter-ou-subir');
        $this->assertFalse($article->isReadyForTranslation());

        $article->publish();
        $this->assertTrue($article->isReadyForTranslation());
    }
}
