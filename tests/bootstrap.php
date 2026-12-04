<?php

declare(strict_types=1);

// Unit tests only. Never load this bootstrap in a real WordPress instance.
if (defined('ABSPATH') || function_exists('add_filter') || function_exists('add_action')) {
  throw new LogicException('Unit tests must run without WordPress.');
}
define('ABSPATH', __DIR__ . '/fixtures/wordpress/');

final class TotalsmartSeoFixture
{
  public static array $context = [];
  public static array $options = [];
  public static int $queriedId = 0;
  public static array $titles = [];
  public static array $descriptions = [];
  public static array $noindex = [];

  public static function reset(): void
  {
    self::$context = [
      'admin' => false,
      'search' => false,
      '404' => false,
      'singular' => false,
      'home' => false,
    ];
    self::$options = ['show_on_front' => 'posts', 'page_for_posts' => 0];
    self::$queriedId = 0;
    self::$titles = [];
    self::$descriptions = [];
    self::$noindex = [];
  }
}

// Minimal test doubles for the APIs used by seo-meta.php.
// Hook execution and real WordPress behavior are not tested here.
// Declare conditionally so the isolation guard runs before PHP registers the stubs.
if (defined('ABSPATH')) {
  function add_filter(string $hook, callable $callback, int $priority = 10): void {}
  function add_action(string $hook, callable $callback, int $priority = 10): void {}
  function is_admin(): bool { return TotalsmartSeoFixture::$context['admin']; }
  function is_search(): bool { return TotalsmartSeoFixture::$context['search']; }
  function is_404(): bool { return TotalsmartSeoFixture::$context['404']; }
  function is_singular(): bool { return TotalsmartSeoFixture::$context['singular']; }
  function is_home(): bool { return TotalsmartSeoFixture::$context['home']; }
  function get_queried_object_id(): int { return TotalsmartSeoFixture::$queriedId; }
  function get_option(string $name): mixed
  {
    if (!array_key_exists($name, TotalsmartSeoFixture::$options)) {
      throw new LogicException('Unexpected WordPress option: ' . $name);
    }
    return TotalsmartSeoFixture::$options[$name];
  }
  function ts_get_custom_seo_title(int $postId): string
  {
    return TotalsmartSeoFixture::$titles[$postId] ?? '';
  }
  function ts_get_custom_seo_description(int $postId): string
  {
    return TotalsmartSeoFixture::$descriptions[$postId] ?? '';
  }
  function ts_is_noindex_singular(int $postId): bool
  {
    return TotalsmartSeoFixture::$noindex[$postId] ?? false;
  }
}

TotalsmartSeoFixture::reset();
require_once dirname(__DIR__) . '/theme/settings/seo-meta.php';
