<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SeoMetaIntegrationTest extends TestCase
{
  private int $pageId;
  private int $adminId;
  private array $originalPost;
  private mixed $originalQuery;
  private mixed $originalMainQuery;

  protected function setUp(): void
  {
    $this->originalPost = $_POST;
    $_POST = [];
    $this->originalQuery = $GLOBALS['wp_query'];
    $this->originalMainQuery = $GLOBALS['wp_the_query'];
    $admin = get_user_by('login', 'ci_admin');
    self::assertInstanceOf(WP_User::class, $admin);
    $this->adminId = $admin->ID;
    wp_set_current_user($this->adminId);
    $page = wp_insert_post([
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_title' => 'CI example page',
      'post_content' => 'Synthetic integration fixture.',
    ], true);
    self::assertIsInt($page);
    self::assertGreaterThan(0, $page);
    $this->pageId = $page;
  }

  protected function tearDown(): void
  {
    $_POST = [];
    if (isset($this->pageId)) {
      wp_set_current_user($this->adminId);
      wp_delete_post($this->pageId, true);
    }
    $GLOBALS['wp_query'] = $this->originalQuery;
    $GLOBALS['wp_the_query'] = $this->originalMainQuery;
    wp_set_current_user(0);
    $_POST = $this->originalPost;
  }

  private function queryPage(): void
  {
    $query = new WP_Query(['page_id' => $this->pageId, 'post_type' => 'page']);
    $GLOBALS['wp_query'] = $query;
    $GLOBALS['wp_the_query'] = $query;
    self::assertTrue(is_page());
    self::assertSame($this->pageId, get_queried_object_id());
  }

  private function save(array $fields): void
  {
    $_POST = wp_slash($fields);
    try {
      // Exercise the actual save_post hook registered by the active theme.
      $result = wp_update_post(['ID' => $this->pageId, 'post_content' => 'Updated fixture.'], true);
      self::assertSame($this->pageId, $result);
    } finally {
      $_POST = [];
    }
  }

  public function testSavedMetaUsesPrimaryThenLegacyKey(): void
  {
    update_post_meta($this->pageId, '_seo_title', 'Legacy title');
    update_post_meta($this->pageId, '_ts_seo_title', 'Primary title');
    self::assertSame('Primary title', ts_get_custom_seo_title($this->pageId));
    delete_post_meta($this->pageId, '_ts_seo_title');
    self::assertSame('Legacy title', ts_get_custom_seo_title($this->pageId));
    delete_post_meta($this->pageId, '_seo_title');
    self::assertSame('', ts_get_custom_seo_title($this->pageId));
  }

  public function testRealQueryAndTitleFilterReadSavedMetadata(): void
  {
    update_post_meta($this->pageId, '_ts_seo_title', 'Saved title');
    update_post_meta($this->pageId, '_ts_seo_description', 'Saved description');
    $this->queryPage();
    self::assertSame('Saved title', apply_filters('pre_get_document_title', 'Default title'));
    self::assertSame('Saved description', ts_resolve_saved_seo_description('Default description'));
    delete_post_meta($this->pageId, '_ts_seo_title');
    delete_post_meta($this->pageId, '_ts_seo_description');
    self::assertSame('Default title', apply_filters('pre_get_document_title', 'Default title'));
    self::assertSame('Default description', ts_resolve_saved_seo_description('Default description'));
  }

  public function testMetaNormalizationUsesRealWordPressApis(): void
  {
    self::assertSame('Example & title', ts_normalize_meta_text('<b>Example</b> &amp;  title'));
    $long = str_repeat('あ', 65);
    update_post_meta($this->pageId, '_ts_seo_title', $long);
    self::assertSame(str_repeat('あ', 59) . '…', ts_get_custom_seo_title($this->pageId));
  }

  public function testNoindexReadsDatabaseAndPreservesOtherDirectives(): void
  {
    $this->queryPage();
    $input = ['index' => true, 'follow' => true];
    self::assertSame($input, ts_apply_saved_seo_robots($input));
    update_post_meta($this->pageId, '_ts_seo_noindex', '1');
    self::assertTrue(ts_is_noindex_singular($this->pageId));
    self::assertSame(['follow' => true, 'noindex' => true], ts_apply_saved_seo_robots($input));
    self::assertSame(['nofollow' => true, 'noindex' => true],
      ts_apply_saved_seo_robots(['index' => true, 'follow' => true, 'nofollow' => true]));
  }

  public function testAuthorizedSavePersistsAndClearsValues(): void
  {
    $this->save([
      'ts_seo_meta_box_nonce' => wp_create_nonce('ts_save_seo_meta_box'),
      'ts_seo_title' => '  <b>Saved title</b>  ',
      'ts_seo_description' => "Saved\n description",
      'ts_seo_noindex' => '1',
    ]);
    self::assertSame('Saved title', get_post_meta($this->pageId, '_ts_seo_title', true));
    self::assertSame('Saved description', get_post_meta($this->pageId, '_ts_seo_description', true));
    self::assertSame('1', get_post_meta($this->pageId, '_ts_seo_noindex', true));
    $this->save([
      'ts_seo_meta_box_nonce' => wp_create_nonce('ts_save_seo_meta_box'),
      'ts_seo_title' => '',
      'ts_seo_description' => '',
    ]);
    self::assertFalse(metadata_exists('post', $this->pageId, '_ts_seo_title'));
    self::assertFalse(metadata_exists('post', $this->pageId, '_ts_seo_description'));
    self::assertFalse(metadata_exists('post', $this->pageId, '_ts_seo_noindex'));
  }

  public function testMissingAndInvalidNonceDoNotChangeMetadata(): void
  {
    update_post_meta($this->pageId, '_ts_seo_title', 'Original');
    $this->save(['ts_seo_title' => 'Unapproved']);
    self::assertSame('Original', get_post_meta($this->pageId, '_ts_seo_title', true));
    $this->save(['ts_seo_meta_box_nonce' => 'invalid-ci-nonce', 'ts_seo_title' => 'Unapproved']);
    self::assertSame('Original', get_post_meta($this->pageId, '_ts_seo_title', true));
  }

  public function testValidNonceWithoutEditPermissionDoesNotChangeMetadata(): void
  {
    update_post_meta($this->pageId, '_ts_seo_title', 'Original');
    $user = wp_insert_user([
      'user_login' => 'ci_subscriber_' . $this->pageId,
      'user_email' => 'subscriber-' . $this->pageId . '@example.invalid',
      'user_pass' => wp_generate_password(32),
      'role' => 'subscriber',
    ]);
    self::assertIsInt($user);
    wp_set_current_user($user);
    self::assertFalse(current_user_can('edit_post', $this->pageId));
    $nonce = wp_create_nonce('ts_save_seo_meta_box');
    self::assertNotFalse(wp_verify_nonce($nonce, 'ts_save_seo_meta_box'));
    $this->save(['ts_seo_meta_box_nonce' => $nonce, 'ts_seo_title' => 'Unapproved']);
    self::assertSame('Original', get_post_meta($this->pageId, '_ts_seo_title', true));
  }

  public function testOutboundWordPressHttpIsBlocked(): void
  {
    $result = wp_remote_get('https://example.invalid/');
    self::assertInstanceOf(WP_Error::class, $result);
    self::assertSame('ci_http_blocked', $result->get_error_code());
    self::assertTrue(has_filter('pre_wp_mail'));
    // No actual mail is sent, including during WordPress installation.
    self::assertTrue(wp_mail('fixture@example.invalid', 'CI fixture', 'Synthetic message'));
  }
}
