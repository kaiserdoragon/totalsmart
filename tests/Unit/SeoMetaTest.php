<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SeoMetaTest extends TestCase
{
  protected function setUp(): void
  {
    TotalsmartSeoFixture::reset();
  }

  public static function pageContextCases(): array
  {
    return [
      'singular page' => [['singular' => true], 101, 'posts', 202, 101],
      'static posts page' => [['home' => true], 101, 'page', 202, 202],
      'latest posts home' => [['home' => true], 101, 'posts', 202, 0],
      'archive or other context' => [[], 101, 'page', 202, 0],
      'admin takes precedence' => [['admin' => true, 'singular' => true], 101, 'posts', 202, 0],
      'search takes precedence' => [['search' => true, 'singular' => true], 101, 'posts', 202, 0],
      '404 takes precedence' => [['404' => true, 'singular' => true], 101, 'posts', 202, 0],
      'no posts page configured' => [['home' => true], 101, 'page', 0, 0],
    ];
  }

  #[DataProvider('pageContextCases')]
  public function testSeoSettingsPostId(array $context, int $queriedId, string $front, int $postsId, int $expected): void
  {
    TotalsmartSeoFixture::$context = array_replace(TotalsmartSeoFixture::$context, $context);
    TotalsmartSeoFixture::$queriedId = $queriedId;
    TotalsmartSeoFixture::$options = ['show_on_front' => $front, 'page_for_posts' => $postsId];
    self::assertSame($expected, ts_get_seo_settings_post_id());
  }

  public static function savedTextCases(): array
  {
    return [
      'saved title' => ['title', 'Sample title', 'Sample description', true, 'Sample title'],
      'saved description' => ['description', 'Sample title', 'Sample description', true, 'Sample description'],
      'unsupported field' => ['keywords', 'Sample title', 'Sample description', true, ''],
      'missing saved title' => ['title', '', 'Sample description', true, ''],
      'missing saved description' => ['description', 'Sample title', '', true, ''],
      'no eligible page' => ['title', 'Sample title', 'Sample description', false, ''],
    ];
  }

  #[DataProvider('savedTextCases')]
  public function testSavedSeoText(string $field, string $title, string $description, bool $singular, string $expected): void
  {
    TotalsmartSeoFixture::$context['singular'] = $singular;
    TotalsmartSeoFixture::$queriedId = 101;
    TotalsmartSeoFixture::$titles[101] = $title;
    TotalsmartSeoFixture::$descriptions[101] = $description;
    self::assertSame($expected, ts_get_saved_page_seo_text($field));
  }

  public function testSavedTitleAndDescriptionOverrideFallback(): void
  {
    TotalsmartSeoFixture::$context['singular'] = true;
    TotalsmartSeoFixture::$queriedId = 101;
    TotalsmartSeoFixture::$titles[101] = 'Sample title';
    TotalsmartSeoFixture::$descriptions[101] = 'Sample description';
    self::assertSame('Sample title', ts_resolve_saved_seo_title('Default title'));
    self::assertSame('Sample description', ts_resolve_saved_seo_description('Default description'));
  }

  public function testMissingSavedTextPreservesFallback(): void
  {
    TotalsmartSeoFixture::$context['singular'] = true;
    TotalsmartSeoFixture::$queriedId = 101;
    self::assertSame('Default title', ts_resolve_saved_seo_title('Default title'));
    self::assertSame('Default description', ts_resolve_saved_seo_description('Default description'));
  }

  public function testSavedZeroStringIsNotEmpty(): void
  {
    TotalsmartSeoFixture::$context['singular'] = true;
    TotalsmartSeoFixture::$queriedId = 101;
    TotalsmartSeoFixture::$titles[101] = '0';
    self::assertSame('0', ts_resolve_saved_seo_title('Default title'));
  }

  public function testStaticPostsPageUsesCorrectSavedValue(): void
  {
    TotalsmartSeoFixture::$context['home'] = true;
    TotalsmartSeoFixture::$queriedId = 101;
    TotalsmartSeoFixture::$options = ['show_on_front' => 'page', 'page_for_posts' => 202];
    TotalsmartSeoFixture::$titles = [101 => 'Wrong page', 202 => 'Posts page'];
    self::assertSame('Posts page', ts_resolve_saved_seo_title('Default title'));
  }

  public static function robotsCases(): array
  {
    return [
      'saved noindex removes index' => [false, true, true, ['index' => true, 'follow' => true], ['follow' => true, 'noindex' => true]],
      'noindex not set' => [false, true, false, ['index' => true, 'follow' => true], ['index' => true, 'follow' => true]],
      'preserve existing noindex' => [false, true, false, ['noindex' => true, 'follow' => true], ['noindex' => true, 'follow' => true]],
      'nofollow removes follow' => [false, false, false, ['follow' => true, 'nofollow' => true], ['nofollow' => true]],
      'preserve other directives' => [false, true, true, ['index' => true, 'max-image-preview' => 'large'], ['max-image-preview' => 'large', 'noindex' => true]],
      'admin untouched' => [true, true, true, ['index' => true, 'nofollow' => true, 'follow' => true], ['index' => true, 'nofollow' => true, 'follow' => true]],
      'archive not using queried id' => [false, false, true, ['index' => true], ['index' => true]],
      'empty robots' => [false, false, false, [], []],
    ];
  }

  #[DataProvider('robotsCases')]
  public function testSavedSeoRobots(bool $admin, bool $singular, bool $noindex, array $input, array $expected): void
  {
    TotalsmartSeoFixture::$context['admin'] = $admin;
    TotalsmartSeoFixture::$context['singular'] = $singular;
    TotalsmartSeoFixture::$queriedId = 101;
    TotalsmartSeoFixture::$noindex[101] = $noindex;
    self::assertSame($expected, ts_apply_saved_seo_robots($input));
  }
}
