<?php

namespace Wexample\SymfonyEditorial\Tests\Integration;

use ReflectionClass;
use Wexample\SymfonyEditorial\Tests\Fixtures\App\Entity\Article;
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
            $fields = $this->entityManager->getClassMetadata($className)->getFieldNames();
            $slug = $this->attribute($className, TranslatableSlug::class);
            $translatable = $this->attribute($className, Translatable::class)->fields;

            foreach ([...$translatable, $slug->field] as $field) {
                $this->assertContains($field, $fields, $className.'::'.$field);
            }

            $this->assertContains($slug->from, $translatable, $className.': the slug is made from a translated field');
        }
    }

    /**
     * Where the services read it: on the class, or on a parent — an
     * application's article inherits AbstractArticle's.
     */
    private function attribute(
        string $className,
        string $attributeClass
    ): object {
        $reflection = new ReflectionClass($className);

        do {
            $attribute = $reflection->getAttributes($attributeClass)[0] ?? null;
        } while (null === $attribute && ($reflection = $reflection->getParentClass()));

        $this->assertNotNull($attribute, $className.' has no #['.$attributeClass.']');

        return $attribute->newInstance();
    }

    public function testAnArticleIsReadInOtherLanguagesOncePublished(): void
    {
        $article = $this->articles->createNewArticle('Piloter ou subir', 'piloter-ou-subir');
        $this->assertFalse($article->isReadyForTranslation());

        $article->publish();
        $this->assertTrue($article->isReadyForTranslation());
    }
}
