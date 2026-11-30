<?php

/**
 * This file is part of Cecil.
 *
 * (c) Arnaud Ligny <arnaud@ligny.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Cecil\Test\Unit\Collection\Page;

use Cecil\Collection\Page\Page;
use Cecil\Collection\Page\Schema;
use Cecil\Exception\FrontmatterException;
use Cecil\Util;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Finder\SplFileInfo;

class SchemaTest extends TestCase
{
    private function assertInvalid(Schema $schema, array $variables, ?string $section, string $expected, ?string $page = null): void
    {
        try {
            $schema->validate($variables, $section, $page);
            self::fail('Expected front matter exception.');
        } catch (FrontmatterException $e) {
            self::assertStringContainsString($expected, $e->getMessage());
        }
    }

    public function testBuiltinSchemaAcceptsPredefinedVariables(): void
    {
        $variables = [
            'title'     => 'Title',
            'date'      => new \DateTimeImmutable('2024-01-01'),
            'updated'   => '2024-02-01',
            'weight'    => 10,
            'language'  => 'fr',
            'published' => true,
            'draft'     => 'false',
            'excluded'  => '1', // INI front matter
            'menu'      => ['main' => ['weight' => 10, 'name' => 'Home'], 'footer' => null],
            'schedule'  => ['publish' => '2024-01-01', 'expiry' => '2030-01-01'],
            'alias'     => ['old-path'],
            'output'    => 'html',
            'redirect'  => 'https://cecil.app',
            'custom'    => ['any' => 'value'],
        ];

        self::assertSame($variables, (new Schema())->validate($variables));
    }

    public function testBuiltinSchemaAcceptsMenuShorthands(): void
    {
        $schema = new Schema();

        self::assertSame(['menu' => 'main'], $schema->validate(['menu' => 'main']));
        self::assertSame(['menu' => ['main', 'footer']], $schema->validate(['menu' => ['main', 'footer']]));
    }

    public function testBuiltinSchemaRejectsInvalidDate(): void
    {
        $this->assertInvalid(new Schema(), ['date' => 'not a date'], null, "The variable 'date' expects to be a valid date.");
    }

    public function testBuiltinSchemaRejectsInvalidSchedule(): void
    {
        $this->assertInvalid(new Schema(), ['schedule' => '2024-01-01'], null, "'schedule'");
    }

    public function testBuiltinSchemaRejectsInvalidBoolean(): void
    {
        $this->assertInvalid(new Schema(), ['draft' => 'maybe'], null, "The variable 'draft' expects to be a boolean.");
    }

    public function testBuiltinSchemaRejectsInvalidOutput(): void
    {
        $this->assertInvalid(new Schema(), ['output' => ['html' => true]], null, "'output");
    }

    public function testUserSchemaOfAllPagesIsApplied(): void
    {
        $schema = new Schema(['*' => ['title' => ['type' => 'string', 'required' => true]]]);

        $this->assertInvalid($schema, ['description' => 'Desc'], 'blog', "The mandatory variable 'title' is missing.");
        self::assertSame(['title' => 'Title'], $schema->validate(['title' => 'Title']));
    }

    public function testUserSchemaIsAppliedBySection(): void
    {
        $schema = new Schema(['blog' => ['author' => ['type' => 'string', 'required' => true]]]);

        $this->assertInvalid($schema, ['title' => 'Post'], 'blog', "'author' is missing");
        self::assertSame(['title' => 'Page'], $schema->validate(['title' => 'Page'], 'docs'));
        self::assertSame(['title' => 'Page'], $schema->validate(['title' => 'Page']));
    }

    public function testSectionFieldsOverrideFieldsOfAllPages(): void
    {
        $schema = new Schema([
            '*'    => ['subtitle' => ['type' => 'string', 'required' => true]],
            'blog' => ['subtitle' => 'string'],
        ]);

        self::assertSame([], $schema->validate([], 'blog'));
        $this->assertInvalid($schema, [], 'docs', "'subtitle' is missing");
    }

    public function testUserSchemaIsAppliedByPage(): void
    {
        $schema = new Schema([
            '*'    => ['title' => ['type' => 'string', 'required' => true]],
            'blog' => ['author' => ['type' => 'string', 'required' => true]],
            'cv'   => ['skills' => ['type' => 'list', 'required' => true, 'items' => 'string']],
        ]);

        $this->assertInvalid($schema, ['title' => 'CV'], null, "'skills' is missing", 'cv');
        // fields of all pages still apply to the page
        $this->assertInvalid($schema, ['skills' => ['PHP']], null, "'title' is missing", 'cv');
        self::assertSame(['title' => 'CV', 'skills' => ['PHP']], $schema->validate(['title' => 'CV', 'skills' => ['PHP']], null, 'cv'));
        // other pages are not concerned, a page without schema shares the schema of its section
        self::assertSame(['title' => 'About'], $schema->validate(['title' => 'About'], null, 'about'));
        $this->assertInvalid($schema, ['title' => 'Post'], 'blog', "'author' is missing", 'blog/post');
    }

    public function testPageFieldsOverrideFieldsOfSection(): void
    {
        $schema = new Schema([
            '*'           => ['subtitle' => ['type' => 'string', 'default' => 'all']],
            'blog'        => ['subtitle' => ['type' => 'string', 'default' => 'section'], 'author' => ['type' => 'string', 'required' => true]],
            'blog/pinned' => ['subtitle' => ['type' => 'string', 'default' => 'page'], 'author' => 'string'],
        ]);

        self::assertSame(['subtitle' => 'page'], $schema->validate([], 'blog', 'blog/pinned'));
        self::assertSame(['author' => 'Cécile', 'subtitle' => 'section'], $schema->validate(['author' => 'Cécile'], 'blog', 'blog/post'));
        self::assertSame(['subtitle' => 'all'], $schema->validate([], null, 'about'));
    }

    public function testPageKey(): void
    {
        $directory = sys_get_temp_dir() . '/cecil-schema-' . bin2hex(random_bytes(4));
        $keys = [];
        foreach (['cv.md', 'cv.en.md', 'index.md', 'index.fr.md', 'blog/index.md', 'blog/index.fr.md', 'blog/post.md', 'blog/2024/post.fr.md', '1-Mon CV.md'] as $path) {
            $file = "$directory/$path";
            Util\File::getFS()->dumpFile($file, '');
            $folder = \dirname($path);
            $keys[$path] = Schema::pageKey(new Page(new SplFileInfo($file, $folder === '.' ? '' : $folder, $path)));
        }
        Util\File::getFS()->remove($directory);

        self::assertSame([
            'cv.md'                => 'cv',
            'cv.en.md'             => 'cv',
            'index.md'             => 'index',
            'index.fr.md'          => 'index',
            // the ID of the index of a section (`blog`) is the key of the section
            'blog/index.md'        => 'blog/index',
            'blog/index.fr.md'     => 'blog/index',
            'blog/post.md'         => 'blog/post',
            'blog/2024/post.fr.md' => 'blog/2024/post',
            '1-Mon CV.md'          => 'mon-cv',
        ], $keys);
    }

    public function testFormats(): void
    {
        $schema = new Schema(['*' => [
            'website' => ['type' => 'string', 'format' => 'url'],
            'contact' => ['type' => 'string', 'format' => 'email'],
            'links'   => ['type' => 'list', 'items' => ['type' => 'string', 'format' => 'url']],
            // not validated: what the string holds, for the tools that edit the front matter
            'intro'   => ['type' => 'string', 'format' => 'markdown', 'label' => 'Introduction', 'description' => 'Shown above the list.'],
            'summary' => ['type' => 'string', 'format' => 'text'],
            'cover'   => ['type' => 'string', 'format' => 'path'],
        ]]);

        $valid = [
            'website' => 'https://fr.wikipedia.org/wiki/Été',
            'contact' => 'cecile@example.com',
            'links'   => ['https://cecil.app', 'ftp://example.com/file.zip'],
            'intro'   => "## Title\n\nA *text*.",
            'summary' => "Two\nlines.",
            'cover'   => 'images/cover.png',
        ];
        self::assertSame($valid, $schema->validate($valid));
        self::assertSame(['website' => null, 'contact' => null], $schema->validate(['website' => null, 'contact' => null]));
        $this->assertInvalid($schema, ['website' => 'cecil.app'], null, "The variable 'website' expects to be an absolute URL.");
        $this->assertInvalid($schema, ['website' => '/documentation/'], null, "The variable 'website' expects to be an absolute URL.");
        $this->assertInvalid($schema, ['website' => 'https://cecil.app and more'], null, "'website'");
        $this->assertInvalid($schema, ['contact' => 'cecile@'], null, "The variable 'contact' expects to be an email address.");
        $this->assertInvalid($schema, ['links' => ['https://cecil.app', 'cecil.app']], null, "The variable 'links\u{a0}›\u{a0}1' expects to be an absolute URL.");
    }

    public function testUserSchemaTypeShorthand(): void
    {
        $schema = new Schema(['blog' => ['author' => 'string', 'rating' => 'int']]);

        $this->assertInvalid($schema, ['author' => 42], 'blog', "The variable 'author' expects to be null or string, 42 given.");
        $this->assertInvalid($schema, ['rating' => '5'], 'blog', "'rating'");
        self::assertSame(['author' => null], $schema->validate(['author' => null], 'blog'));
    }

    public function testUserSchemaRules(): void
    {
        $schema = new Schema(['blog' => [
            'rating'   => ['type' => 'int', 'min' => 1, 'max' => 5],
            'status'   => ['type' => 'string', 'enum' => ['draft', 'review']],
            'isbn'     => ['type' => 'string', 'pattern' => '\d{13}'],
            'tags'     => ['type' => 'list', 'items' => 'string', 'max' => 2],
            'released' => 'date',
        ]]);

        $this->assertInvalid($schema, ['rating' => 9], 'blog', "The variable 'rating' expects to be in range 1..5, 9 given.");
        $this->assertInvalid($schema, ['status' => 'published'], 'blog', "The variable 'status' expects to be one of 'draft', 'review'.");
        $this->assertInvalid($schema, ['isbn' => '123'], 'blog', "'isbn'");
        $this->assertInvalid($schema, ['tags' => ['a', 'b', 'c']], 'blog', "'tags'");
        $this->assertInvalid($schema, ['tags' => [1]], 'blog', "'tags\u{a0}›\u{a0}0'");
        $this->assertInvalid($schema, ['released' => 'someday'], 'blog', "'released'");

        $valid = ['rating' => 4, 'status' => 'review', 'isbn' => '9782070612758', 'tags' => ['php'], 'released' => '2024-01-01'];
        self::assertSame($valid, $schema->validate($valid, 'blog'));
    }

    public function testUserSchemaDefaultValues(): void
    {
        $schema = new Schema(['blog' => ['status' => ['type' => 'string', 'default' => 'draft']]]);

        self::assertSame(['title' => 'Post', 'status' => 'draft'], $schema->validate(['title' => 'Post'], 'blog'));
        self::assertSame(['status' => 'review'], $schema->validate(['status' => 'review'], 'blog'));
        self::assertSame([], $schema->validate([], 'docs'));
    }

    public function testAllErrorsAreReported(): void
    {
        $schema = new Schema(['blog' => ['author' => ['type' => 'string', 'required' => true]]]);

        try {
            $schema->validate(['date' => 'not a date'], 'blog');
            self::fail('Expected front matter exception.');
        } catch (FrontmatterException $e) {
            self::assertStringContainsString("'date'", $e->getMessage());
            self::assertStringContainsString("'author'", $e->getMessage());
        }
    }

    /**
     * Schema of the illustrations section: a list of images (maps with a file name and an alternative text).
     */
    private function illustrationsSchema(): Schema
    {
        return new Schema([
            '*'             => ['title' => ['type' => 'string', 'required' => true]],
            'illustrations' => [
                'description' => ['type' => 'string', 'required' => true],
                'images'      => [
                    'type'  => 'list',
                    'min'   => 1,
                    'items' => [
                        'type'   => 'map',
                        'fields' => [
                            'file' => ['type' => 'string', 'required' => true, 'pattern' => '^[\w-]+\.(png|jpe?g|gif|webp)$'],
                            'alt'  => ['type' => 'string', 'required' => true, 'min' => 20],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Returns the front matter of an illustration page, with the given second image.
     *
     * @return array<string, mixed>
     */
    private function illustration(mixed $image): array
    {
        return [
            'title'       => 'Abura sumashi • 油すまし',
            'description' => "Peut-être qu'en vous promenant sur un petit chemin montagneux…",
            'date'        => '2026-08-20',
            'images'      => [
                ['file' => '01.png', 'alt' => "L'abura sumashi, yōkai à tête de pomme de terre vêtu d'un mino de paille, traverse une mare sous la pluie."],
                $image,
            ],
        ];
    }

    public function testListOfMapsIsValid(): void
    {
        $schema = $this->illustrationsSchema();
        $image = ['file' => '02.png', 'alt' => "Vue rapprochée de l'abura sumashi souriant, les yeux fermés, qui enjambe les pierres de la mare."];

        self::assertSame($this->illustration($image), $schema->validate($this->illustration($image), 'illustrations'));
        // undeclared keys of items are allowed (open structure)
        $image['credit'] = 'Cécile';
        self::assertSame($this->illustration($image), $schema->validate($this->illustration($image), 'illustrations'));
    }

    public function testListOfMapsRejectsInvalidItems(): void
    {
        $schema = $this->illustrationsSchema();
        $alt = 'Une description suffisamment longue.';

        $this->assertInvalid($schema, $this->illustration(['file' => '02.png']), 'illustrations', "The mandatory variable 'images\u{a0}›\u{a0}1\u{a0}›\u{a0}alt' is missing.");
        $this->assertInvalid($schema, $this->illustration(['file' => '02.png', 'alt' => '']), 'illustrations', "The length of variable 'images\u{a0}›\u{a0}1\u{a0}›\u{a0}alt' expects to be in range 20..");
        $this->assertInvalid($schema, $this->illustration(['file' => '02.png', 'alt' => 'Trop court']), 'illustrations', "The length of variable 'images\u{a0}›\u{a0}1\u{a0}›\u{a0}alt' expects to be in range 20..");
        $this->assertInvalid($schema, $this->illustration(['file' => 'images/illustrations/01.png', 'alt' => $alt]), 'illustrations', "The variable 'images\u{a0}›\u{a0}1\u{a0}›\u{a0}file' expects to match pattern");
        $this->assertInvalid($schema, $this->illustration('01.png'), 'illustrations', "The variable 'images\u{a0}›\u{a0}1' expects to be array, '01.png' given.");
        $this->assertInvalid($schema, $this->illustration(null), 'illustrations', "The variable 'images\u{a0}›\u{a0}1' expects to be array, null given.");
        $this->assertInvalid($schema, ['images' => []] + $this->illustration(null), 'illustrations', "The length of variable 'images' expects to be in range 1.., 0 items given.");
    }

    public function testListItemsDefinitionRulesApplyToItems(): void
    {
        $schema = new Schema(['*' => [
            // rules of the list apply to the count of items, rules of `items` apply to each item
            'tags'    => ['type' => 'list', 'max' => 2, 'items' => ['type' => 'string', 'min' => 3, 'enum' => ['php', 'twig', 'yaml']]],
            'ratings' => ['type' => 'list', 'items' => ['type' => 'int', 'max' => 5]],
            'matrix'  => ['type' => 'list', 'items' => ['type' => 'list', 'items' => 'int']],
        ]]);

        $valid = ['tags' => ['php', 'twig'], 'ratings' => [1, 5], 'matrix' => [[1, 2], [3]]];
        self::assertSame($valid, $schema->validate($valid));
        $this->assertInvalid($schema, ['tags' => ['php', 'twig', 'yaml']], null, "The length of variable 'tags' expects to be in range ..2, 3 items given.");
        $this->assertInvalid($schema, ['tags' => ['css']], null, "The variable 'tags\u{a0}›\u{a0}0' expects to be one of 'php', 'twig', 'yaml'.");
        $this->assertInvalid($schema, ['ratings' => [3, 9]], null, "The variable 'ratings\u{a0}›\u{a0}1' expects to be in range ..5, 9 given.");
        $this->assertInvalid($schema, ['ratings' => [null]], null, "'ratings\u{a0}›\u{a0}0'");
        $this->assertInvalid($schema, ['matrix' => [[1], ['a']]], null, "'matrix\u{a0}›\u{a0}1\u{a0}›\u{a0}0'");
    }

    public function testNestedMaps(): void
    {
        $schema = new Schema(['blog' => [
            'author' => [
                'type'     => 'map',
                'required' => true,
                'fields'   => [
                    'name'    => ['type' => 'string', 'required' => true],
                    'contact' => ['type' => 'map', 'fields' => ['email' => ['type' => 'string', 'pattern' => '.+@.+']]],
                    'links'   => ['type' => 'list', 'items' => ['type' => 'map', 'fields' => ['url' => ['type' => 'string', 'required' => true]]]],
                ],
            ],
        ]]);

        $valid = ['author' => ['name' => 'Cécile', 'contact' => ['email' => 'cecile@example.com'], 'links' => [['url' => 'https://example.com']], 'bio' => 'Illustratrice']];
        self::assertSame($valid, $schema->validate($valid, 'blog'));
        // optional nested fields can be empty
        self::assertSame(['author' => ['name' => 'Cécile', 'contact' => null]], $schema->validate(['author' => ['name' => 'Cécile', 'contact' => null]], 'blog'));

        $this->assertInvalid($schema, [], 'blog', "The mandatory variable 'author' is missing.");
        $this->assertInvalid($schema, ['author' => null], 'blog', "The variable 'author' expects to be array, null given.");
        $this->assertInvalid($schema, ['author' => 'Cécile'], 'blog', "'author'");
        $this->assertInvalid($schema, ['author' => []], 'blog', "The mandatory variable 'author\u{a0}›\u{a0}name' is missing.");
        $this->assertInvalid($schema, ['author' => ['name' => 'C', 'contact' => ['email' => 'nope']]], 'blog', "The variable 'author\u{a0}›\u{a0}contact\u{a0}›\u{a0}email' expects to match pattern");
        $this->assertInvalid($schema, ['author' => ['name' => 'C', 'links' => [['url' => 'a'], ['title' => 'b']]]], 'blog', "The mandatory variable 'author\u{a0}›\u{a0}links\u{a0}›\u{a0}1\u{a0}›\u{a0}url' is missing.");
    }

    public function testNestedDefaultValues(): void
    {
        $schema = new Schema(['*' => [
            'author' => ['type' => 'map', 'fields' => [
                'role'  => ['type' => 'string', 'default' => 'writer'],
                'links' => ['type' => 'list', 'items' => ['type' => 'map', 'fields' => ['rel' => ['type' => 'string', 'default' => 'me']]]],
            ]],
        ]]);

        self::assertSame(
            ['author' => ['links' => [['url' => 'a', 'rel' => 'me'], ['rel' => 'alt']], 'role' => 'writer']],
            $schema->validate(['author' => ['links' => [['url' => 'a'], ['rel' => 'alt']]]])
        );
        self::assertSame(['author' => ['role' => 'editor']], $schema->validate(['author' => ['role' => 'editor']]));
        // a missing or empty map is not created
        self::assertSame([], $schema->validate([]));
        self::assertSame(['author' => null], $schema->validate(['author' => null]));
    }

    public function testMapWithoutFieldsIsUnchanged(): void
    {
        $schema = new Schema(['*' => [
            'meta'   => 'map',
            'social' => ['type' => 'map', 'max' => 1],
            'images' => ['type' => 'list', 'items' => 'map'],
        ]]);

        $valid = ['meta' => ['any' => ['thing']], 'social' => ['x' => 'y'], 'images' => [['file' => '01.png']]];
        self::assertSame($valid, $schema->validate($valid));
        self::assertSame(['meta' => null], $schema->validate(['meta' => null]));
        $this->assertInvalid($schema, ['meta' => 'string'], null, "'meta'");
        $this->assertInvalid($schema, ['social' => ['x' => 1, 'y' => 2]], null, "'social'");
        $this->assertInvalid($schema, ['images' => ['01.png']], null, "'images\u{a0}›\u{a0}0'");
    }

    public function testListItemsTypeKeepsListRules(): void
    {
        // with a type of items, `enum` and `pattern` rules of the list apply to items
        $schema = new Schema(['*' => [
            'tags'  => ['type' => 'list', 'items' => 'string', 'enum' => ['php', 'twig']],
            'codes' => ['type' => 'list', 'items' => 'string', 'pattern' => '[A-Z]{2}', 'min' => 1],
        ]]);

        self::assertSame(['tags' => ['php'], 'codes' => ['FR']], $schema->validate(['tags' => ['php'], 'codes' => ['FR']]));
        $this->assertInvalid($schema, ['tags' => ['css']], null, "The variable 'tags\u{a0}›\u{a0}0' expects to be one of 'php', 'twig'.");
        $this->assertInvalid($schema, ['codes' => ['fr']], null, "'codes\u{a0}›\u{a0}0'");
        $this->assertInvalid($schema, ['codes' => []], null, "'codes'");
    }

    public function testStringLengthIsCountedInCharacters(): void
    {
        $schema = new Schema(['*' => [
            'alt'   => ['type' => 'string', 'min' => 5, 'max' => 10],
            'code'  => ['type' => 'scalar', 'min' => 2, 'max' => 4],
            'names' => ['type' => 'list', 'items' => 'string', 'min' => 1, 'max' => 2],
        ]]);

        // 5 characters, 15 bytes
        self::assertSame(['alt' => '油すまし油'], $schema->validate(['alt' => '油すまし油']));
        // 10 characters, 13 bytes
        self::assertSame(['alt' => 'Éléphantée'], $schema->validate(['alt' => 'Éléphantée']));
        $this->assertInvalid($schema, ['alt' => '油すまし'], null, "The length of variable 'alt' expects to be in range 5..10, 4 characters given.");
        $this->assertInvalid($schema, ['alt' => 'Éléphantées'], null, "The length of variable 'alt' expects to be in range 5..10, 11 characters given.");
        // a scalar: length of a string, value of a number
        self::assertSame(['code' => 'été', 'names' => ['a', 'b']], $schema->validate(['code' => 'été', 'names' => ['a', 'b']]));
        self::assertSame(['code' => 3], $schema->validate(['code' => 3]));
        $this->assertInvalid($schema, ['code' => 'étés!'], null, "The length of variable 'code' expects to be in range 2..4, 5 characters given.");
        $this->assertInvalid($schema, ['code' => 9], null, "The variable 'code' expects to be in range 2..4, 9 given.");
        // a list: count of items
        $this->assertInvalid($schema, ['names' => ['a', 'b', 'c']], null, "The length of variable 'names' expects to be in range 1..2, 3 items given.");
    }

    private function blocksSchema(): Schema
    {
        return new Schema(['index' => [
            'blocks' => [
                'type'  => 'list',
                'items' => [
                    'type'   => 'map',
                    'fields' => [
                        'type'    => ['type' => 'string', 'required' => true],
                        'items'   => ['type' => 'list', 'when' => ['type' => 'links'], 'required' => true],
                        'options' => ['type' => 'map', 'when' => ['type' => ['links', 'gallery']], 'fields' => ['columns' => 'int']],
                        'title'   => ['type' => 'string', 'when' => ['type' => 'links', 'featured' => true], 'default' => 'Featured'],
                    ],
                ],
            ],
        ]]);
    }

    public function testConditionalFieldsAreAllowedWhenConditionIsMet(): void
    {
        $schema = $this->blocksSchema();
        $blocks = ['blocks' => [
            ['type' => 'content'],
            ['type' => 'links', 'items' => ['a'], 'options' => ['columns' => 2]],
            ['type' => 'gallery', 'options' => ['columns' => 3]],
            ['type' => 'social', 'items' => null], // an empty field is not set
        ]];

        self::assertSame($blocks, $schema->validate($blocks, null, 'index'));
    }

    public function testConditionalFieldIsRejectedWhenConditionIsNotMet(): void
    {
        $schema = $this->blocksSchema();

        $this->assertInvalid($schema, ['blocks' => [['type' => 'content'], ['type' => 'social', 'items' => ['a']]]], null, "The variable 'blocks\u{a0}›\u{a0}1\u{a0}›\u{a0}items' is allowed only when `type` is `links`.", 'index');
        $this->assertInvalid($schema, ['blocks' => [['type' => 'content', 'options' => ['columns' => 1]]]], null, "The variable 'blocks\u{a0}›\u{a0}0\u{a0}›\u{a0}options' is allowed only when `type` is one of `links`, `gallery`.", 'index');
        $this->assertInvalid($schema, ['blocks' => [['type' => 'links', 'items' => [], 'title' => 'Links']]], null, "The variable 'blocks\u{a0}›\u{a0}0\u{a0}›\u{a0}title' is allowed only when `type` is `links` and `featured` is `true`.", 'index');
    }

    public function testConditionalFieldIsRequiredOnlyWhenConditionIsMet(): void
    {
        $schema = $this->blocksSchema();

        self::assertSame(['blocks' => [['type' => 'content']]], $schema->validate(['blocks' => [['type' => 'content']]], null, 'index'));
        $this->assertInvalid($schema, ['blocks' => [['type' => 'links']]], null, "The mandatory variable 'blocks\u{a0}›\u{a0}0\u{a0}›\u{a0}items' is missing (required when `type` is `links`).", 'index');
        $this->assertInvalid($schema, ['blocks' => [['type' => 'links', 'items' => null]]], null, "The mandatory variable 'blocks\u{a0}›\u{a0}0\u{a0}›\u{a0}items' is missing", 'index');
    }

    public function testConditionalFieldDefaultValueIsAppliedOnlyWhenConditionIsMet(): void
    {
        $schema = $this->blocksSchema();
        $blocks = ['blocks' => [
            ['type' => 'links', 'items' => [], 'featured' => 'yes'],
            ['type' => 'links', 'items' => []],
        ]];

        $variables = $schema->validate($blocks, null, 'index');
        self::assertSame('Featured', $variables['blocks'][0]['title']);
        self::assertArrayNotHasKey('title', $variables['blocks'][1]);
    }

    public function testConditionalFieldWithBooleanStringCondition(): void
    {
        // `no` is a string in the configuration (YAML 1.2) and a boolean in the front matter: both are casted
        $schema = new Schema(['*' => ['reason' => ['type' => 'string', 'when' => ['display' => 'no']]]]);

        self::assertSame(['display' => 'no', 'reason' => 'Draft'], $schema->validate(['display' => 'no', 'reason' => 'Draft']));
        self::assertSame(['display' => false, 'reason' => 'Draft'], $schema->validate(['display' => false, 'reason' => 'Draft']));
        $this->assertInvalid($schema, ['display' => 'yes', 'reason' => 'Draft'], null, "The variable 'reason' is allowed only when `display` is `no`.");
    }

    public function testConditionIgnoresDefaultValuesOfSiblings(): void
    {
        $schema = new Schema(['*' => [
            'kind'  => ['type' => 'string', 'default' => 'links'],
            'items' => ['type' => 'list', 'when' => ['kind' => 'links'], 'required' => true, 'default' => []],
        ]]);

        // validation and default values agree: the condition is not met without `kind`
        self::assertSame(['kind' => 'links'], $schema->validate([]));
        self::assertSame(['kind' => 'links', 'items' => []], $schema->validate(['kind' => 'links', 'items' => []]));
        $this->assertInvalid($schema, ['items' => ['a']], null, "The variable 'items' is allowed only when `kind` is `links`.");
    }

    public function testConditionalVariableOfPage(): void
    {
        $schema = new Schema(['*' => ['gallery' => ['type' => 'list', 'when' => ['layout' => 'gallery']]]]);

        self::assertSame(['layout' => 'gallery', 'gallery' => ['a']], $schema->validate(['layout' => 'gallery', 'gallery' => ['a']]));
        $this->assertInvalid($schema, ['gallery' => ['a']], null, "The variable 'gallery' is allowed only when `layout` is `gallery`.");
    }
}
