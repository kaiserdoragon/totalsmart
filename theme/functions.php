<?php
defined('ABSPATH') || exit;

// -------------------------------------
// セキュリティヘッダーの送信
// -------------------------------------
/** @return void */
function add_security_headers()
{
  if (is_admin() || headers_sent()) {
    return;
  }

  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: SAMEORIGIN');
  header('Referrer-Policy: strict-origin-when-cross-origin');

  // HSTS は HTTPS 配信時のみ送信する。HTTPで送ってもブラウザ側では無効。
  if (is_ssl()) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
  }
}
add_action('send_headers', 'add_security_headers');



// -------------------------------------
// head の安全な軽量化
// -------------------------------------
/** @return void */
function ts_cleanup_head_safe()
{
  // WordPress バージョン出力を削除
  remove_action('wp_head', 'wp_generator');

  // 外部エディタ・古いAPI向けのリンクを削除
  remove_action('wp_head', 'rsd_link');
  remove_action('wp_head', 'wlwmanifest_link');

  // 短縮URLを削除
  remove_action('wp_head', 'wp_shortlink_wp_head', 10);

  // 絵文字関連を削除
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('admin_print_styles', 'print_emoji_styles');

  // TinyMCE の絵文字プラグインを除外
  add_filter('tiny_mce_plugins', 'ts_disable_tinymce_wpemoji');

  // 絵文字SVGのURLを無効化
  add_filter('emoji_svg_url', '__return_false');
}
add_action('init', 'ts_cleanup_head_safe');

/**
 * @param mixed $plugins フックからの入力。配列以外は空配列にする。
 * @return array<array-key, mixed>
 */
function ts_disable_tinymce_wpemoji($plugins)
{
  return is_array($plugins) ? array_diff($plugins, ['wpemoji']) : [];
}



// -------------------------------------
//　oEmbed のJS（wp-embed.min.js）を読み込ませない
// -------------------------------------
/** @return void */
function ts_dequeue_wp_embed()
{
  if (is_admin()) {
    return;
  }

  wp_dequeue_script('wp-embed');
}
add_action('wp_enqueue_scripts', 'ts_dequeue_wp_embed', 100);


// -------------------------------------
// 管理用アイコン（dashicons）をフロントで読み込まない
// -------------------------------------
/** @return void */
function ts_deregister_dashicons_for_guests()
{
  if (is_admin()) {
    return;
  }

  if (!is_user_logged_in()) {
    wp_deregister_style('dashicons');
  }
}
add_action('wp_enqueue_scripts', 'ts_deregister_dashicons_for_guests', 100);



// -------------------------------------
//　外部のファイル・モジュールの読み込み External files
// -------------------------------------

//カスタムブロック呼び出し
require_once locate_template('block/functions-include.php', true);

// 初期にインストールさせるプラグイン設定
require_once locate_template('settings/tgmpa.php', true);

// OGP設定
require_once locate_template('settings/ogp.php', true);

// あまり変更しない触らない関数たち（ウィジェットなど）
require_once locate_template('settings/settings-import.php', true);

// 管理画面で保存したSEO設定を各テンプレートへ反映する。
require_once __DIR__ . '/settings/seo-meta.php';

// 商品編集画面の追加画像
require_once __DIR__ . '/settings/product-gallery-admin.php';

// 通常投稿にサンプル投稿を自動追加
require_once locate_template('settings/sample-post.php', true);




// -------------------------------------
//　テーマ機能設定 add_theme_support
// -------------------------------------

if (!isset($content_width)) {
  $content_width = 1000; //テーマ内任意のoEmbedsや画像の最大許容幅
}

/** @return void */
function ts_theme_setup()
{
  // 翻訳ファイル読み込み
  load_theme_textdomain('origintheme', get_template_directory() . '/languages');

  // アイキャッチ画像
  add_theme_support('post-thumbnails');

  // タイトルタグをWordPress管理にする
  add_theme_support('title-tag');

  // メニュー登録
  register_nav_menus([
    'global-menu' => 'グローバルナビゲーション',
  ]);

  // 任意の画像サイズ
  add_image_size('custom-size', 300, 200, true);
  add_image_size('info-thumb', 345, 220, true);
  add_image_size('service-thumb', 212, 212, true);
  add_image_size('works-thumb', 352, 308, true);
}
add_action('after_setup_theme', 'ts_theme_setup');





// -------------------------------------
// タイトルタグのカスタマイズ
// -------------------------------------

/**
 * @param string $title
 * @return string
 */
function custom_pre_get_document_title($title)
{
  $site_name = get_bloginfo('name');

  if (is_page('contact_corporate')) {
    return 'お問い合わせ | ' . $site_name;
  }

  if (is_page('contact_corporate-confirm')) {
    return 'お問い合わせ確認画面 | ' . $site_name;
  }

  if (is_page(array('contact_corporate-thanks', 'cleaning_thanks', 'shuuri_thanks', 'airconchangelp_thanks'))) {
    return 'お問い合わせありがとうございました | ' . $site_name;
  }

  return $title;
}
add_filter('pre_get_document_title', 'custom_pre_get_document_title');

/** @return string */
function custom_document_title_separator()
{
  return '|';
}
add_filter('document_title_separator', 'custom_document_title_separator', 10, 0);

/**
 * @param array<string, string> $title
 * @return array<string, string>
 */
function edit_document_title_parts($title)
{
  unset($title['tagline']);
  return $title;
}
add_filter('document_title_parts', 'edit_document_title_parts');





// -------------------------------------
// テーマによるSEO設定（SEOプラグイン未使用を前提）
// -------------------------------------

if (!function_exists('ts_normalize_meta_text')) {
  /**
   * @param mixed $text 保存値などの未検証入力。スカラー以外は空文字列にする。
   * @param int|string $limit
   * @return string
   */
  function ts_normalize_meta_text($text, $limit = 160)
  {
    if (!is_scalar($text)) {
      return '';
    }

    $text = html_entity_decode((string) $text, ENT_QUOTES, get_bloginfo('charset') ?: 'UTF-8');
    $text = wp_strip_all_tags(strip_shortcodes($text));
    $text = trim((string) preg_replace('/\s+/u', ' ', $text));
    $limit = max(1, (int) $limit);

    // 文字数で統一し、省略記号も上限に含める。
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
      if (mb_strlen($text, 'UTF-8') > $limit) {
        return rtrim(mb_substr($text, 0, $limit - 1, 'UTF-8')) . '…';
      }
    } elseif (preg_match('/^(.{' . ($limit - 1) . '}).{2}/us', $text, $matches)) {
      // mbstring がない環境でも、UTF-8の文字を途中で切断しない。
      return rtrim($matches[1]) . '…';
    }

    return $text;
  }
}

if (!function_exists('ts_get_custom_seo_text')) {
  /**
   * @param int|string|false|null $post_id
   * @param array<array-key, string> $meta_keys
   * @param int|string $limit
   * @return string
   */
  function ts_get_custom_seo_text($post_id, $meta_keys, $limit)
  {
    $post_id = (int) $post_id;
    if ($post_id <= 0) {
      return '';
    }

    // 現在の管理画面の保存キーを優先し、旧キーとの互換性も維持する。
    foreach ($meta_keys as $meta_key) {
      $value = get_post_meta($post_id, $meta_key, true);
      if (is_string($value) && $value !== '') {
        return ts_normalize_meta_text($value, $limit);
      }
    }

    return '';
  }
}

if (!function_exists('ts_get_custom_seo_title')) {
  /**
   * @param int|string|false|null $post_id
   * @return string
   */
  function ts_get_custom_seo_title($post_id)
  {
    return ts_get_custom_seo_text($post_id, array('_ts_seo_title', 'ts_seo_title', '_seo_title', 'seo_title'), 60);
  }
}

if (!function_exists('ts_get_custom_seo_description')) {
  /**
   * @param int|string|false|null $post_id
   * @return string
   */
  function ts_get_custom_seo_description($post_id)
  {
    return ts_get_custom_seo_text($post_id, array('_ts_seo_description', 'ts_seo_description', '_meta_description', 'meta_description', 'description'), 160);
  }
}

if (!function_exists('ts_is_noindex_singular')) {
  /**
   * @param int|string|false|null $post_id
   * @return bool
   */
  function ts_is_noindex_singular($post_id = 0)
  {
    $post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
    if ($post_id <= 0) {
      return false;
    }

    return get_post_meta($post_id, '_ts_seo_noindex', true) === '1';
  }
}

if (!function_exists('ts_get_noindex_page_slugs')) {
  /**
   * 検索結果に表示させない固定ページのスラッグ。
   * robots は ts_adjust_robots_meta()、description は header.php で参照する。
   *
   * @return list<string>
   */
  function ts_get_noindex_page_slugs()
  {
    return array(
      'attention',
      'contact_corporate-confirm',
      'contact_corporate-thanks',
      'recruit-confirm',
      'recruit-thanks',
      'cleaning_thanks',
      'shuuri_thanks',
      'airconchangelp_thanks',
    );
  }
}

if (!function_exists('ts_get_fallback_meta_description')) {
  /** @return string */
  function ts_get_fallback_meta_description()
  {
    if (is_search() || is_404()) {
      return '';
    }

    if (is_singular()) {
      $post_id = get_queried_object_id();

      $custom_description = ts_get_custom_seo_description($post_id);
      if ($custom_description !== '') {
        return $custom_description;
      }

      if (has_excerpt($post_id)) {
        $excerpt = ts_normalize_meta_text(get_the_excerpt($post_id));
        if ($excerpt !== '') {
          return $excerpt;
        }
      }

      $post = get_post($post_id);
      if ($post && !empty($post->post_content)) {
        return ts_normalize_meta_text($post->post_content);
      }
    }

    if (is_category() || is_tag() || is_tax()) {
      $term = get_queried_object();
      if ($term && !empty($term->description)) {
        return ts_normalize_meta_text($term->description);
      }
    }

    if (is_front_page() || is_home()) {
      return ts_normalize_meta_text(get_bloginfo('description'));
    }

    return '';
  }
}

if (!function_exists('ts_get_fallback_canonical_url')) {
  /** @return string|false */
  function ts_get_fallback_canonical_url()
  {
    if (is_search() || is_404()) {
      return '';
    }

    if (is_singular()) {
      // WordPress標準のcanonicalを使用し、分割投稿・コメントのページ番号にも対応する。
      return wp_get_canonical_url(get_queried_object_id()) ?: '';
    }

    if (is_paged()) {
      return get_pagenum_link(max(1, (int) get_query_var('paged')));
    }

    if (is_front_page()) {
      return home_url('/');
    }

    if (is_home()) {
      $page_for_posts = (int) get_option('page_for_posts');
      return $page_for_posts ? get_permalink($page_for_posts) : home_url('/');
    }

    if (is_category() || is_tag() || is_tax()) {
      $term_link = get_term_link(get_queried_object());
      return is_wp_error($term_link) ? '' : $term_link;
    }

    if (is_post_type_archive()) {
      $post_type = get_query_var('post_type');
      if (is_array($post_type)) {
        $post_type = reset($post_type);
      }
      return $post_type ? (get_post_type_archive_link($post_type) ?: '') : '';
    }

    if (is_author()) {
      $author = get_queried_object();
      return !empty($author->ID) ? get_author_posts_url($author->ID) : '';
    }

    return '';
  }
}


// WordPress本体の singular canonical とテーマ側canonicalの重複を避ける。
add_action('wp', function () {
  if (!is_admin()) {
    remove_action('wp_head', 'rel_canonical');
  }
}, 0);

if (!function_exists('ts_add_seo_meta_box')) {
  /** @return void */
  function ts_add_seo_meta_box()
  {
    $post_types = get_post_types(array('public' => true), 'names');
    foreach ($post_types as $post_type) {
      add_meta_box(
        'ts_seo_settings',
        'SEO設定',
        'ts_render_seo_meta_box',
        $post_type,
        'normal',
        'default'
      );
    }
  }
}
add_action('add_meta_boxes', 'ts_add_seo_meta_box');

if (!function_exists('ts_render_seo_meta_box')) {
  /**
   * @param WP_Post $post
   * @return void
   */
  function ts_render_seo_meta_box($post)
  {
    wp_nonce_field('ts_save_seo_meta_box', 'ts_seo_meta_box_nonce');

    $seo_title       = get_post_meta($post->ID, '_ts_seo_title', true);
    $seo_description = get_post_meta($post->ID, '_ts_seo_description', true);
    $noindex         = get_post_meta($post->ID, '_ts_seo_noindex', true) === '1';
?>
    <p>
      <label for="ts_seo_title"><strong>SEOタイトル</strong></label><br>
      <input type="text" id="ts_seo_title" name="ts_seo_title" value="<?php echo esc_attr($seo_title); ?>" class="widefat" maxlength="60">
      <span class="description">未入力の場合は通常のタイトルタグを使用します。目安は30〜60文字です。</span>
    </p>
    <p>
      <label for="ts_seo_description"><strong>メタディスクリプション</strong></label><br>
      <textarea id="ts_seo_description" name="ts_seo_description" class="widefat" rows="4" maxlength="160"><?php echo esc_textarea($seo_description); ?></textarea>
      <span class="description">未入力の場合は各テンプレートの既定値や抜粋・本文を使用します。目安は80〜160文字です。</span>
    </p>
    <p>
      <label>
        <input type="checkbox" name="ts_seo_noindex" value="1" <?php checked($noindex); ?>>
        このページを検索結果に表示させない（noindex）
      </label>
    </p>
  <?php
  }
}

if (!function_exists('ts_save_seo_meta_box')) {
  /**
   * @param int $post_id
   * @return void
   */
  function ts_save_seo_meta_box($post_id)
  {
    if (
      !isset($_POST['ts_seo_meta_box_nonce'])
      || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ts_seo_meta_box_nonce'])), 'ts_save_seo_meta_box')
    ) {
      return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
      return;
    }

    if (!current_user_can('edit_post', $post_id)) {
      return;
    }

    $seo_title = isset($_POST['ts_seo_title'])
      ? ts_normalize_meta_text(sanitize_text_field(wp_unslash($_POST['ts_seo_title'])), 60)
      : '';

    $seo_description = isset($_POST['ts_seo_description'])
      ? ts_normalize_meta_text(sanitize_textarea_field(wp_unslash($_POST['ts_seo_description'])), 160)
      : '';

    if ($seo_title !== '') {
      update_post_meta($post_id, '_ts_seo_title', $seo_title);
    } else {
      delete_post_meta($post_id, '_ts_seo_title');
    }

    if ($seo_description !== '') {
      update_post_meta($post_id, '_ts_seo_description', $seo_description);
    } else {
      delete_post_meta($post_id, '_ts_seo_description');
    }

    if (!empty($_POST['ts_seo_noindex'])) {
      update_post_meta($post_id, '_ts_seo_noindex', '1');
    } else {
      delete_post_meta($post_id, '_ts_seo_noindex');
    }
  }
}
add_action('save_post', 'ts_save_seo_meta_box');

if (!function_exists('ts_get_local_business_schema')) {
  /**
   * サイト内で共通利用する事業者情報を返す。
   *
   * 同一事業者をページごとに別の @id で定義すると、検索エンジンが
   * 別エンティティとして解釈する可能性があるため、#localbusiness に統一する。
   *
   * @param array<string, mixed> $overrides ページ固有の上書き値。
   * @return array<string, mixed>
   */
  function ts_get_local_business_schema($overrides = array())
  {
    $home_url = home_url('/');

    $schema = array(
      '@type'         => 'LocalBusiness',
      '@id'           => $home_url . '#localbusiness',
      'name'          => 'トータルスマート株式会社',
      'alternateName' => 'Total Smart Co., Ltd.',
      'url'           => $home_url,
      'logo'          => get_theme_file_uri('/img/common/logo.png'),
      'image'         => array(
        get_theme_file_uri('/img/top/company.png'),
      ),
      'description'   => '名古屋市を中心に愛知・岐阜・三重・静岡で、防犯カメラ、LED照明、光回線、業務用エアコン、OA機器などオフィス・店舗の設備工事を一括対応する総合設備会社です。',
      'foundingDate'  => '2014-09',
      'telephone'     => '+81-52-932-5450',
      'faxNumber'     => '+81-52-932-5451',
      'priceRange'    => '要見積',
      'address'       => array(
        '@type'           => 'PostalAddress',
        'postalCode'      => '461-0002',
        'addressRegion'   => '愛知県',
        'addressLocality' => '名古屋市東区',
        'streetAddress'   => '代官町16-17 代官町ビルディング2F',
        'addressCountry'  => 'JP',
      ),
      'geo'           => array(
        '@type'    => 'GeoCoordinates',
        'latitude' => 35.178535,
        'longitude' => 136.919224,
      ),
      'hasMap'        => 'https://maps.app.goo.gl/Dh57s5aHyVMs9oi68',
      'openingHoursSpecification' => array(
        array(
          '@type'     => 'OpeningHoursSpecification',
          'dayOfWeek' => array(
            'https://schema.org/Monday',
            'https://schema.org/Tuesday',
            'https://schema.org/Wednesday',
            'https://schema.org/Thursday',
            'https://schema.org/Friday',
          ),
          'opens'  => '09:00:00',
          'closes' => '18:00:00',
        ),
      ),
      'areaServed'    => array(
        array('@type' => 'AdministrativeArea', 'name' => '愛知県'),
        array('@type' => 'AdministrativeArea', 'name' => '岐阜県'),
        array('@type' => 'AdministrativeArea', 'name' => '三重県'),
        array('@type' => 'AdministrativeArea', 'name' => '静岡県'),
      ),
      'contactPoint'  => array(
        array(
          '@type'             => 'ContactPoint',
          'telephone'         => '+81-52-932-5450',
          'contactType'       => 'customer service',
          'areaServed'        => 'JP',
          'availableLanguage' => array('ja'),
        ),
      ),
    );

    if (!empty($overrides)) {
      $schema = array_replace($schema, $overrides);
    }

    return apply_filters('ts_local_business_schema', $schema, $overrides);
  }
}

if (!function_exists('ts_output_website_schema_json_ld')) {
  /** @return void */
  function ts_output_website_schema_json_ld()
  {
    if (is_admin() || !is_front_page()) {
      return;
    }

    $schema = array(
      '@context' => 'https://schema.org',
      '@type'    => 'WebSite',
      '@id'      => home_url('/') . '#website',
      'url'      => home_url('/'),
      'name'     => get_bloginfo('name'),
      'inLanguage' => 'ja-JP',
      'publisher' => array(
        '@id' => home_url('/') . '#localbusiness',
      ),
    );

    $description = ts_normalize_meta_text(get_bloginfo('description'), 160);
    if ($description !== '') {
      $schema['description'] = $description;
    }

    $schema['potentialAction'] = array(
      '@type'       => 'SearchAction',
      'target'      => home_url('/?s={search_term_string}'),
      'query-input' => 'required name=search_term_string',
    );

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>' . "\n";
  }
}
add_action('wp_head', 'ts_output_website_schema_json_ld', 20);

if (!function_exists('ts_output_fallback_seo_meta')) {
  /** @return void */
  function ts_output_fallback_seo_meta()
  {
    if (is_admin()) {
      return;
    }

    // description は使用中のヘッダー・テンプレートから出力し、重複を防ぐ。
    $canonical = ts_get_fallback_canonical_url();
    if ($canonical !== '') {
      echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";
    }
  }
}
add_action('wp_head', 'ts_output_fallback_seo_meta', 1);

if (!function_exists('ts_adjust_robots_meta')) {
  /**
   * @param array<string, bool|string> $robots
   * @return array<string, bool|string>
   */
  function ts_adjust_robots_meta($robots)
  {
    if (is_admin()) {
      return $robots;
    }

    $robots['max-image-preview'] = 'large';
    // 値付きで出力されるよう文字列で指定する（数値だと「max-snippet」だけになる）。
    $robots['max-snippet']       = '-1';
    $robots['max-video-preview'] = '-1';

    // 管理画面の投稿別noindexは settings/seo-meta.php で適用する。
    if (is_search() || is_404() || is_page(ts_get_noindex_page_slugs())) {
      unset($robots['index']);
      $robots['noindex'] = true;
    }

    // WordPressのサイト全体の非公開設定などによるnofollowを優先する。
    if (!empty($robots['nofollow'])) {
      unset($robots['follow']);
    }

    return $robots;
  }
}
add_filter('wp_robots', 'ts_adjust_robots_meta', 20);





// -------------------------------------
//　読み込まれるcss関連
// -------------------------------------

add_action('wp_enqueue_scripts', function () {

  $lp_pages = ['cleaninglp', 'shuurilp', 'cleaning_thanks', 'shuuri_thanks', 'airconchangelp', 'airconchangelp_thanks'];
  $is_lp    = is_page($lp_pages);

  $uri  = fn($file) => get_theme_file_uri($file);
  $path = fn($file) => get_theme_file_path($file);

  $enqueue = function ($handle, $file, $deps = [], $media = 'all') use ($uri, $path) {
    $p = $path($file);
    if (!is_file($p) || !is_readable($p)) {
      // 欠損時も依存関係を保ち、他のCSSの読み込みを妨げない。
      // URLなしの登録のため、欠損ファイルへのlinkタグは出力されない。
      wp_register_style($handle, false, $deps, null, $media);
      wp_enqueue_style($handle);
      return;
    }
    wp_enqueue_style($handle, $uri($file), $deps, (string) filemtime($p), $media);
  };

  // ─────────────────────────────
  // 全体CSSだけ（LPには適応されない）
  // ─────────────────────────────
  if (!$is_lp) {
    $enqueue('mytheme-reset',      'css/reset.css', []);
    $enqueue('mytheme-swiper',     'css/swiper-bundle.min.css', ['mytheme-reset']);
    $enqueue('mytheme-scrollhint', 'css/scroll-hint.css',        ['mytheme-reset']);
    $enqueue('mytheme-theme',      'style.css', ['mytheme-reset', 'mytheme-swiper', 'mytheme-scrollhint']);
    $enqueue('mytheme-custom',     'css/style.css', ['mytheme-theme']);
    if (is_front_page()) {
      $enqueue('ts-product-slider', 'css/product-slider.css', ['mytheme-custom']);
    }
    return;
  }

  // ─────────────────────────────
  // LP専用CSSだけ（クリーニング、修理、交換・買い替えなど）
  // ─────────────────────────────
  if (is_page(['cleaninglp', 'cleaning_thanks'])) {
    $folder = 'cleaninglp';

    $enqueue('lp-cleaning-reset',      "{$folder}/css/reset.css", []);
    $enqueue('lp-cleaning-scrollhint', "{$folder}/css/scroll-hint.css", ['lp-cleaning-reset']);
    $enqueue('lp-cleaning-main',       "{$folder}/css/style.css", ['lp-cleaning-reset', 'lp-cleaning-scrollhint']);

    return;
  }

  if (is_page(['shuurilp', 'shuuri_thanks'])) {
    $folder = 'shuurilp';

    $enqueue('lp-shuuri-reset', "{$folder}/css/reset.css", []);
    $enqueue('lp-shuuri-main',  "{$folder}/css/style.css", ['lp-shuuri-reset']);

    return;
  }

  if (is_page(['airconchangelp', 'airconchangelp_thanks'])) {
    $folder = 'airconchangelp';

    $enqueue('lp-airconchange-reset',      "{$folder}/css/reset.css", []);
    $enqueue('lp-airconchange-scrollhint', "{$folder}/css/scroll-hint.css", ['lp-airconchange-reset']);
    $enqueue('lp-airconchange-main',       "{$folder}/css/style.css", ['lp-airconchange-reset', 'lp-airconchange-scrollhint']);

    return;
  }
}, 20);


// -------------------------------------
//　type='text/css' を削除（任意・微小な省バイト）
// -------------------------------------

add_filter('style_loader_tag', function ($tag) {
  return preg_replace('~\s+type=["\'][^"\']++["\']~', '', $tag);
}, 9);


// -------------------------------------
//　読み込まれるjs関連
// -------------------------------------

// LP（特定のスラッグ）により条件判定させてJSを読み込み準備をする
if (!function_exists('theme_is_lp_page')) {
  /** @return bool */
  function theme_is_lp_page()
  {
    return is_page(array('cleaninglp', 'shuurilp', 'cleaning_thanks', 'shuuri_thanks', 'airconchangelp', 'airconchangelp_thanks'));
  }
}

if (!function_exists('theme_enqueue_js_only_optimized_assets')) {

  /** @return void */
  function theme_enqueue_js_only_optimized_assets()
  {

    // 管理画面・ログイン・REST/AJAX/cron・WP-CLI 等には影響させない
    if (
      is_admin()
      || (defined('WP_CLI') && WP_CLI)
      || (isset($GLOBALS['pagenow']) && $GLOBALS['pagenow'] === 'wp-login.php')
      || (function_exists('wp_doing_ajax') && wp_doing_ajax())
      || (function_exists('wp_is_serving_rest_request') && wp_is_serving_rest_request())
      || (function_exists('wp_doing_cron') && wp_doing_cron())
    ) {
      return;
    }

    // 子テーマ互換：stylesheet_* を使う
    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();

    // 共通ヘルパー：ローカルJSを（存在すれば）登録・enqueue
    $register_local_script = function ($handle, $relative_path, $deps = array(), $strategy = 'defer') use ($theme_dir, $theme_uri) {
      $relative_path = ltrim($relative_path, '/');
      $full_path     = $theme_dir . '/' . $relative_path;

      if (!file_exists($full_path)) {
        return false;
      }

      $src = $theme_uri . '/' . $relative_path;
      $ver = filemtime($full_path);

      wp_register_script($handle, $src, $deps, $ver, true);

      // WP 6.3+ の loading strategy（旧版では無害に無視される）
      if (!empty($strategy) && function_exists('wp_script_add_data')) {
        wp_script_add_data($handle, 'strategy', $strategy);
      }

      wp_enqueue_script($handle);
      return true;
    };

    // ===== LPページ：全体JSを読まない。LP専用だけ読む =====
    if (theme_is_lp_page()) {

      // LPグループ判定（thanks も同フォルダ運用）
      $folder = '';
      if (is_page(array('cleaninglp', 'cleaning_thanks'))) {
        $folder = 'cleaninglp';
      } elseif (is_page(array('shuurilp', 'shuuri_thanks'))) {
        $folder = 'shuurilp';
      } elseif (is_page(array('airconchangelp', 'airconchangelp_thanks'))) {
        $folder = 'airconchangelp';
      } else {
        return;
      }

      // LP用ScrollHintを常時用意し、.js-scrollable追加時に利用できる状態にする。
      $scrollhint_handle = "lp-{$folder}-scrollhint";
      $scrollhint_loaded = $register_local_script(
        $scrollhint_handle,
        "{$folder}/js/scroll-hint.min.js",
        array(),
        'defer'
      );

      $deps = array('jquery');
      if ($scrollhint_loaded) {
        $deps[] = $scrollhint_handle;
      }

      // LP用メインJS
      $register_local_script(
        "lp-{$folder}-scripts",
        "{$folder}/js/scripts.js",
        $deps,
        'defer'
      );

      return;
    }

    // ===== 全体JS（※LP以外でのみ読み込み）=====
    $register_local_script('swiperjs',     'js/swiper-bundle.min.js', array(), 'defer');
    $register_local_script('scrollhint',   'js/scroll-hint.min.js',   array(), 'defer');
    $register_local_script('mainscripts',  'js/scripts.js',           array('jquery'), 'defer');
    $register_local_script('slider',       'js/slider.js',            array('jquery', 'swiperjs'), 'defer');

    if (is_front_page()) {
      $register_local_script('ts-product-slider', 'js/product-slider.js', ['swiperjs'], 'defer');
    }

    if (is_singular('product')) {
      $register_local_script('ts-product-view', 'js/product-gallery.js', ['swiperjs'], 'defer');
    }

    if (is_page('costaircon')) {
      $register_local_script('prohibited',  'js/simulation.js',         array('jquery'), 'defer');
    }

    // post_type が 'information' の詳細ページの時だけ読み込む
    if (is_singular('information')) {
      $register_local_script('mokujijs', 'js/mokuji.js', array('jquery'), 'defer');
    }
  }

  add_action('wp_enqueue_scripts', 'theme_enqueue_js_only_optimized_assets', 20);


  /**
   * scriptタグへ defer を付与（全体JSのみ）
   *
   * @param string $tag
   * @param string $handle
   * @return string|null
   */
  function theme_add_defer_attribute_safe($tag, $handle)
  {

    global $wp_version;
    if (isset($wp_version) && version_compare($wp_version, '6.3', '>=')) {
      return $tag;
    }

    if (
      is_admin()
      || (function_exists('wp_doing_ajax') && wp_doing_ajax())
      || (function_exists('wp_is_serving_rest_request') && wp_is_serving_rest_request())
      || (function_exists('wp_doing_cron') && wp_doing_cron())
    ) {
      return $tag;
    }

    // defer を付けたくないハンドル
    $exclude_handles = array(
      'jquery',
      'jquery-core',
      'jquery-migrate',
      'wp-emoji-release',
      'wp-embed',
    );
    if (in_array($handle, $exclude_handles, true)) {
      return $tag;
    }

    // defer を付けたいハンドル（全体JSのみ）
    $defer_handles = array('mainscripts', 'slider', 'prohibited', 'swiperjs', 'scrollhint', 'mokujijs');
    if (!in_array($handle, $defer_handles, true)) {
      return $tag;
    }

    if (
      stripos($tag, ' defer') !== false
      || stripos($tag, ' async') !== false
      || preg_match('/\btype\s*=\s*[\'"]module[\'"]/i', $tag)
    ) {
      return $tag;
    }

    return preg_replace('/<script(\s)/i', '<script defer$1', $tag, 1);
  }

  add_filter('script_loader_tag', 'theme_add_defer_attribute_safe', 10, 2);
}


// -------------------------------------
//   管理画面で変更可能なメニュー機能
// -------------------------------------

// 出力されるメニューのHTMLタグ設定 add_globalmenu();をテンプレート側に書いて表示
/** @return void */
function add_globalmenu()
{
  wp_nav_menu(array(
    'theme_location' => 'global-menu', //メニューの位置（どのメニューか）
    'menu' => '',
    'container' => 'nav', // ulを囲う要素を指定。div or nav。なしの場合には false
    'container_class' => '', // containerに適用するCSSクラス名
    'container_id' => 'gnav', // コンテナに適用するCSS ID名
    'menu_class' => '', // メニューを構成するul要素につけるCSSクラス名
    'fallback_cb' => 'wp_page_menu', // メニューが存在しない場合にコールバック関数を呼び出す
    'before' => '', // メニューアイテムのリンクの前に挿入するテキスト
    'after' => '', // メニューアイテムのリンクの後に挿入するテキスト
    'echo' => true, // メニューをHTML出力する（true）かPHPの値で返す（false）か
    'depth' => 1, // 何階層まで表示するか。0は全階層、1は親メニューまで、2は子メニューまで…という感じ
  ));
}


// -------------------------------------
//  投稿機能設定 post functions
// -------------------------------------

// ====== newsを通常投稿のアーカイブページにする(投稿タイプは「post」) ======
/*
 * 投稿にアーカイブ(投稿一覧)を持たせるようにします。
 * ※ 記載後にパーマリンク設定で「変更を保存」してください。
 */
/**
 * @param array<string, mixed> $args
 * @param string $post_type
 * @return array<string, mixed>
 */
function post_has_archive($args, $post_type)
{
  if ('post' === $post_type) {
    $args['rewrite'] = true;
    $args['has_archive'] = 'news'; // ページ名
  }
  return $args;
}

add_filter('register_post_type_args', 'post_has_archive', 10, 2);
// 投稿記事のURLに/news/を含めたい場合は https://yamatonamiki.com/blog/178/ 参照の上用変更

// ページネーション表示
/** @return void */
function wp_pagination()
{
  global $wp_query;
  $big = 999999999;

  $links = paginate_links(array(
    'base' => str_replace((string) $big, '%#%', esc_url(get_pagenum_link($big))),
    'format' => '?paged=%#%',
    'current' => max(1, get_query_var('paged')),
    'prev_text' => '<span>≪</span>',
    'next_text' => '<span>≫</span>',
    'total' => $wp_query->max_num_pages
  ));

  if (is_string($links)) {
    echo wp_kses_post($links);
  }
}


// -------------------------------------
//  抜粋表示設定 the_excerpt();
// -------------------------------------
remove_filter('the_excerpt', 'wpautop'); // 自動挿入のpタグを抜粋欄から消す

// 抜粋表示時のリンク表示を設定
/** @return string */
function custom_view_more()
{
  global $post;
  return '<a class="link_more" href="' . get_permalink($post->ID) . '">' . '' . '</a>';
}

add_filter('excerpt_more', 'custom_view_more', 10, 0);

// 抜粋文字数設定（不具合時は WP Multibyte Patch プラグインを入れる）
/** @return int */
function custom_excerpt_length()
{
  return 40; //単語数：日本語の場合は2倍の文字数
}

add_filter('excerpt_length', 'custom_excerpt_length', 999, 0);


// -------------------------------------
//  プラグイン関連設定  settings for plugin
// -------------------------------------

if (function_exists('bcn_display_list')) {

  // デフォルトのHOMEパンくずを除去（HOMEが最後に入っている前提）
  add_action('bcn_after_fill', 'foo_pop');
  /**
   * @param bcn_breadcrumb_trail $trail
   * @return void
   */
  function foo_pop($trail)
  {
    array_pop($trail->breadcrumbs);
  }

  // 静的にパンくずを追加／特定固定ページは作り直す
  add_action('bcn_after_fill', 'my_static_breadcrumb_adder');
  /**
   * @param bcn_breadcrumb_trail $breadcrumb_trail
   * @return void
   */
  function my_static_breadcrumb_adder($breadcrumb_trail)
  {

    // ---- ここから：ご希望の固定ページフロー（TOP > ○○ のみ） ----
    if (is_page()) {
      $page_id = get_queried_object_id();
      $slug    = $page_id ? get_post_field('post_name', $page_id) : '';

      // thanks / confirm / contact_ の優先順（slugが複合するケース対策）
      $label = '';
      if ($slug !== '') {
        if (strpos($slug, 'thanks') !== false) {
          $label = 'お問い合わせありがとうございました';
        } elseif (strpos($slug, 'confirm') !== false) {
          $label = '確認画面';
        } elseif (strpos($slug, 'contact_') !== false) {
          $label = 'お問い合わせ';
        }
      }

      if ($label !== '') {
        // いったん全消しして、2階層だけ作り直す（空のままreturnしない）
        $breadcrumb_trail->breadcrumbs = array();

        // 現在ページ（リンクなし）
        // bcn_breadcrumb は引数末尾で linked を指定できる（例: trueでリンクあり）
        $breadcrumb_trail->add(
          new bcn_breadcrumb($label, '', array('page'), '', null, false)
        );

        // TOP（リンクあり）※最後にaddすると表示上は先頭（TOP）になりやすい
        $breadcrumb_trail->add(
          new bcn_breadcrumb(
            'TOP',
            '<a title="%title%." href="%link%">%htitle%</a>',
            array('home'),
            home_url('/'),
            null,
            true
          )
        );
        return;
      }
    }


    // 既存：投稿詳細／カテゴリ／タグに「お知らせ」を挿入
    if (is_singular('post') || is_category() || is_tag()) {
      $breadcrumb_trail->add(
        new bcn_breadcrumb(
          'お知らせ',
          '<a title="%title%." href="%link%">%htitle%</a>',
          array(),
          home_url('/news/'),
          null,
          true
        )
      );
    }

    // 1つめ（常に表示されるTOP）
    $breadcrumb_trail->add(
      new bcn_breadcrumb(
        'TOP',
        '<a title="%title%." href="%link%">%htitle%</a>',
        array('home'),
        home_url('/'),
        null,
        true
      )
    );
  }
}

// ---------------------------------------------
//  投稿タイプごとに一覧・アーカイブページにて表示件数を変更する
//  （よくある質問、お役立ち情報、取り扱い商品など）
// ---------------------------------------------

/**
 * @param WP_Query $query
 * @return void
 */
function my_customize_query_total_posts($query)
{
  // 管理画面、またはメインクエリではない場合は何もしない
  if (is_admin() || ! $query->is_main_query()) {
    return;
  }

  $post_types = ['question', 'information', 'introduction', 'post', 'product'];

  if ($query->is_post_type_archive($post_types) || $query->is_home() || $query->is_category() || $query->is_tax(['infomation_item', 'question_cat', 'product_item'])) {
    $query->set('posts_per_page', 9);
  }
}
add_action('pre_get_posts', 'my_customize_query_total_posts');


// ---------------------------------------------
//  カスタム追加設定 additional functions
// ---------------------------------------------

/** @return void */
function categories_label()
{
  global $post;

  // 1. 設定マップ：投稿タイプ => [タクソノミー名, 追加クラス名]
  $post_type_settings = [
    'introduction' => [
      'taxonomy'    => 'introduction_cat',
      'extra_class' => 'introduction_cat'
    ],
    'information'  => [
      'taxonomy'    => 'information_cat',
      'extra_class' => 'information_cat'
    ],
    'question'  => [
      'taxonomy'    => 'question_cat',
      'extra_class' => 'question_cat'
    ],
    // 新しい投稿タイプが増えたらここに行を追加するだけ
    // 'gallery' => ['taxonomy' => 'gallery_cat', 'extra_class' => 'gallery_cat'],
  ];

  // 2. 現在の投稿タイプ設定を取得（未登録ならデフォルトの「category/news_cat」を使用）
  $current_type = get_post_type($post);
  $setting = isset($post_type_settings[$current_type])
    ? $post_type_settings[$current_type]
    : ['taxonomy' => 'category', 'extra_class' => 'news_cat'];

  $taxonomy    = $setting['taxonomy'];
  $extra_class = $setting['extra_class'];

  // 3. タームの取得
  $terms = get_the_terms($post->ID, $taxonomy);

  if (!$terms || is_wp_error($terms)) {
    return;
  }

  // 4. 親カテゴリーが先に来るように並び替え
  usort($terms, function ($a, $b) {
    return $a->parent - $b->parent;
  });

  // 5. HTML出力
  foreach ($terms as $term) {
    $class_attr = sprintf('cat_label cat_%s %s', $term->slug, $extra_class);
    $term_link  = get_term_link($term);
    if (is_wp_error($term_link)) {
      continue;
    }

    printf(
      '<li><a href="%s" class="%s">%s</a></li>',
      esc_url($term_link),
      esc_attr($class_attr),
      esc_html($term->name)
    );
  }
}

// -------------------------------------
// お知らせページ名称変更
// -------------------------------------
/**
 * @param string $translated
 * @param string $text
 * @param string $domain
 * @return string
 */
function custom_gettext($translated, $text, $domain)
{
  $custom_translates = array(
    'default' => array(
      '投稿' => 'お知らせ',
      '投稿編集' => 'お知らせ編集',
      '投稿一覧' => 'お知らせ一覧',
      '投稿を検索' => 'お知らせを検索',
      '投稿を表示' => 'お知らせを表示',
      '投稿は見つかりませんでした。' => 'お知らせは見つかりませんでした。',
      'ゴミ箱内に投稿が見つかりませんでした。' => 'ゴミ箱内にお知らせは見つかりませんでした。',
      '投稿を更新しました。<a href="%s">投稿を表示する</a>' => 'お知らせを更新しました。<a href="%s">お知らせを表示する</a>',
      'この投稿を先頭に固定表示' => 'このお知らせを先頭に固定表示'
    )
  );
  if (isset($custom_translates[$domain][$translated])) {
    $translated = $custom_translates[$domain][$translated];
  }
  return $translated;
}

add_filter('gettext', 'custom_gettext', 10, 3);

/** @return string */
function trans_custom_gettext()
{
  $args = func_get_args();
  $translated = $args[0];
  $text = $args[1];
  $domain = array_pop($args);
  $translated = custom_gettext($translated, $text, $domain);
  return $translated;
}

add_filter('gettext_with_context', 'trans_custom_gettext', 10, 4);
add_filter('ngettext', 'trans_custom_gettext', 10, 5);
add_filter('ngettext_with_context', 'trans_custom_gettext', 10, 6);


// -------------------------------------
// ショートコードで許可済みのPHPファイルだけを呼び出す
// -------------------------------------
// 使用例: [myphp file="common-breadcrumb"]
// .php付きも許可: [myphp file="common-breadcrumb.php"]
/**
 * @param mixed $params 未検証のショートコード属性。許可する値は関数内で検証する。
 * @return string
 */
function Include_my_php($params = array())
{
  $file = is_array($params) ? ($params['file'] ?? '') : '';

  // 追加時は安全性を確認し、識別子と固定ファイル名を明示的に登録する。
  $allowed_files = array(
    'common-breadcrumb'     => 'common-breadcrumb.php',
    'common-breadcrumb.php' => 'common-breadcrumb.php',
  );

  if (!is_string($file) || !isset($allowed_files[$file])) {
    return '';
  }

  // 従来と同じく親テーマ内を参照し、入力値をパスに連結しない。
  $theme_dir = realpath(get_template_directory());
  if ($theme_dir === false) {
    return '';
  }

  $include_dir = $theme_dir . DIRECTORY_SEPARATOR . 'include' . DIRECTORY_SEPARATOR;
  $file_path = realpath($include_dir . $allowed_files[$file]);

  // シンボリックリンクなどでinclude/の外側へ出るファイルも拒否する。
  if (
    $file_path === false
    || strpos($file_path, $include_dir) !== 0
    || !is_file($file_path)
    || !is_readable($file_path)
  ) {
    return '';
  }

  ob_start();
  try {
    include $file_path;
    return (string) ob_get_contents();
  } finally {
    // 例外発生時もこの関数が開始した出力バッファを閉じる。
    ob_end_clean();
  }
}
add_shortcode('myphp', 'Include_my_php');



// -------------------------------------
// Snow Monkey Form 送信完了後にサンクスページへリダイレクト
// -------------------------------------
add_action(
  'wp_enqueue_scripts',
  function () {
    // セキュリティ: 管理画面では実行しない
    if (is_admin()) {
      return;
    }

    // JavaScriptコードをバッファリング開始
    ob_start();
  ?>
  <script>
    window.addEventListener(
      'load', // ページ全体の読み込み完了後に実行
      function() {
        // 対象のフォーム要素を取得（'snow-monkey-form-9' の部分は実際のフォームIDに合わせてください）
        const form = document.getElementById('snow-monkey-form-756');

        // フォーム要素が存在する場合のみ処理を実行
        if (form) {
          // Snow Monkey Forms の送信イベントを監視
          form.addEventListener(
            'smf.submit', // Snow Monkey Forms が発行するカスタムイベント
            function(event) {
              // セキュリティ: イベントオブジェクトの検証
              if (!event || !event.detail || typeof event.detail.status !== 'string') {
                return;
              }

              // 送信ステータスが 'complete' (完了) の場合のみ処理を実行
              if ('complete' === event.detail.status) {
                // 指定したサンクスページへリダイレクト
                // '/thanks/' の部分は実際のサンクスページのスラッグ等に合わせてください
                window.location.href = '<?php echo esc_url(home_url("/airconchangelp_thanks/")); ?>';
              }
            }
          );
        }
      }
    );
  </script>
  <?php
    // バッファリングしたJavaScriptコードを取得
    $data = ob_get_clean();

    // セキュリティ: データの検証
    if (empty($data)) {
      return;
    }

    // <script> タグを除去（wp_add_inline_script が自動で追加するため）
    $data = str_replace(['<script>', '</script>'], '', $data);

    // snow-monkey-forms スクリプトの後に追加
    wp_add_inline_script(
      'snow-monkey-forms', // Snow Monkey Forms のスクリプトハンドル名
      $data,
      'after' // snow-monkey-forms スクリプトの後に出力
    );
  },
  11 // 優先度を少し高く設定 (デフォルトは10)
);


// -------------------------------------
// YubinBangoライブラリ（郵便番号と住所連動）
// -------------------------------------
/** @return void */
function ts_enqueue_yubinbango()
{
  if (is_admin()) {
    return;
  }

  // 住所自動入力を使うページだけに限定
  $yubinbango_pages = array(
    'contact',
    'contact_corporate',
    'contact_corporate-confirm',
    'recruit',
    'recruit-confirm',
    'cleaninglp',
    'shuurilp',
    'airconchangelp'
  );

  if (! is_page($yubinbango_pages)) {
    return;
  }

  // 外部サイトに依存しないよう、テーマ内に置いたライブラリと住所データを使う。
  // 住所データの更新手順は js/yubinbango/README.md を参照。
  $rel_path  = 'js/yubinbango/yubinbango.js';
  $file_path = get_theme_file_path($rel_path);
  if (!file_exists($file_path)) {
    return;
  }

  wp_enqueue_script(
    'yubinbango',
    get_theme_file_uri($rel_path),
    array(),
    (string) filemtime($file_path),
    true
  );

  // yubinbango.js が住所データを読み込む先
  wp_add_inline_script(
    'yubinbango',
    'window.tsYubinbangoDataUrl = ' . wp_json_encode(get_theme_file_uri('js/yubinbango/data')) . ';',
    'before'
  );
}
add_action('wp_enqueue_scripts', 'ts_enqueue_yubinbango', 20);

// ---------------------------------------------------------
// サービス一覧（service）ページの並び替えの制御と表示件数の制御
// ---------------------------------------------------------
add_action('pre_get_posts', function ($q) {
  if (is_admin() || !$q->is_main_query()) return;

  // archive-service.php（post_type=service のアーカイブ）だけ
  if ($q->is_post_type_archive('service')) {
    $q->set('posts_per_page', 25);

    // 並び替え用SQLを追加
    add_filter('posts_clauses', 'service_archive_orderby_service_cat_description', 10, 2);
  }
});

/**
 * @param array<string, string> $clauses
 * @param WP_Query $q
 * @return array<string, string>
 */
function service_archive_orderby_service_cat_description($clauses, $q)
{
  if (is_admin() || !$q->is_main_query() || !$q->is_post_type_archive('service')) {
    return $clauses;
  }

  global $wpdb;

  // service_cat の term_taxonomy.description を join
  $clauses['join'] .= "
    LEFT JOIN {$wpdb->term_relationships} AS tr_sc
      ON ({$wpdb->posts}.ID = tr_sc.object_id)
    LEFT JOIN {$wpdb->term_taxonomy} AS tt_sc
      ON (tr_sc.term_taxonomy_id = tt_sc.term_taxonomy_id AND tt_sc.taxonomy = 'service_cat')
  ";

  // 1投稿=複数タームでも壊れないように集約（1投稿=1ターム運用ならそのままでOK）
  $clauses['fields']  .= ", MIN(tt_sc.description) AS service_cat_desc";
  $clauses['groupby'] = "{$wpdb->posts}.ID";

  // NULL（ターム未設定）を後ろにしたい場合
  $clauses['orderby'] = "
    (service_cat_desc IS NULL) ASC,
    service_cat_desc ASC,
    {$wpdb->posts}.post_date DESC
  ";

  // description を数字で運用しているなら、上の orderby をこれに置換（01,02…運用でもOK）
  // $clauses['orderby'] = "CAST(service_cat_desc AS UNSIGNED) ASC, {$wpdb->posts}.post_date DESC";

  return $clauses;
}


// -------------------------------------
// よくある質問のリアルタイム検索機能
// -------------------------------------


add_action('wp_enqueue_scripts', function () {

  if (is_post_type_archive('question') || is_tax('question_cat') || is_page('question')) {

    $rel_path  = '/js/question-live-search.js';
    $file_path = get_theme_file_path($rel_path);
    $ver       = file_exists($file_path) ? filemtime($file_path) : false;

    wp_enqueue_script(
      'question-live-search',
      get_theme_file_uri($rel_path),
      [],
      $ver,   // nullにしない（キャッシュが残りやすい）
      true
    );

    $term_slug = '';
    if (is_tax('question_cat')) {
      $qo = get_queried_object();
      $term_slug = !empty($qo->slug) ? $qo->slug : '';
    }

    wp_localize_script('question-live-search', 'QuestionSearch', [
      'ajaxurl' => admin_url('admin-ajax.php'),
      'nonce'   => wp_create_nonce('question_search'),
      'term'    => $term_slug,
      // JS側の挙動調整用
      'minLen'  => 1,
      'limit'   => 30,
    ]);
  }
});


// ===== リアルタイム検索：AJAX受け口 =====
add_action('wp_ajax_question_live_search', 'question_live_search');
add_action('wp_ajax_nopriv_question_live_search', 'question_live_search');

/** @return void */
function question_live_search()
{
  check_ajax_referer('question_search', 'nonce'); // nonce検証

  $keyword = isset($_POST['keyword']) ? sanitize_text_field(wp_unslash($_POST['keyword'])) : '';
  $term    = isset($_POST['term'])    ? sanitize_text_field(wp_unslash($_POST['term']))    : '';

  $keyword = trim($keyword);

  // 検索語ごとに一時データ（transient）を保存すると wp_options が肥大化するため、
  // サーバー側ではキャッシュしない。同じ検索語の結果はブラウザ側のJSで再利用している。

  $args = [
    'post_type'              => 'question',
    'post_status'            => 'publish',
    'posts_per_page'         => 30,
    'no_found_rows'          => true,
    'ignore_sticky_posts'    => true,
    'update_post_meta_cache' => false,
  ];

  // 空文字なら「最新30件」、キーワードありなら通常検索
  if ($keyword !== '') {
    $args['s'] = $keyword;
  } else {
    $args['orderby'] = 'date';
    $args['order']   = 'DESC';
  }

  if ($term !== '') {
    $args['tax_query'] = [[
      'taxonomy' => 'question_cat',
      'field'    => 'slug',
      'terms'    => $term,
    ]];
  }

  $q = new WP_Query($args);

  ob_start();
  if ($q->have_posts()) {
    while ($q->have_posts()) {
      $q->the_post();
      $terms = get_the_terms(get_the_ID(), 'question_cat');
  ?>
      <li>
        <a href="<?php the_permalink(); ?>">
          <div class="front-news--info">
            <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
              <?php foreach ($terms as $t) : ?>
                <span class="front-news--cat_label -<?php echo esc_attr($t->slug); ?>">
                  <?php echo esc_html($t->name); ?>
                </span>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
          <p><?php echo esc_html(get_the_title()); ?></p>
        </a>
      </li>
<?php
    }
  } else {
    echo '<li class="no-result">該当する記事がありません。</li>';
  }

  wp_reset_postdata();

  $html = ob_get_clean();

  wp_send_json_success(['html' => $html]);
}


// 【管理画面】お役立ち情報の並び方を最新投稿順に
add_action('pre_get_posts', function ($query) {

  // 管理画面のメイン一覧だけを対象
  if (! is_admin() || ! $query->is_main_query()) {
    return;
  }

  // information の投稿一覧だけを対象
  if ('information' !== $query->get('post_type')) {
    return;
  }

  // 日付やタイトルを手動クリックした場合は、その並び順を優先
  if (isset($_GET['orderby'])) {
    return;
  }

  // 初期表示は投稿日が新しい順
  $query->set('orderby', 'date');
  $query->set('order', 'DESC');
}, 999);


// WordPressに登録されているユーザーの情報を取得API制御
add_filter('rest_pre_dispatch', function ($result, $server, $request) {

  if (
    !is_user_logged_in() &&
    preg_match('#^/wp/v2/users(?:/|$)#i', $request->get_route())
  ) {
    return new WP_Error(
      'rest_users_blocked',
      'ユーザー情報へのアクセスは禁止されています。',
      array('status' => 403)
    );
  }

  return $result;
}, 10, 3);



// -------------------------------------
// Snow Monkey Formsの管理者宛てメールに送信日時追加
// -------------------------------------

add_filter(
  'snow_monkey_forms/custom_mail_tag',
  function ($value, $name) {
    if ('send_datetime' === $name) {
      return wp_date('Y/m/d H:i:s');
    }
    return $value;
  },
  10,
  2
);


// 1. product専用のタグ（カスタムタクソノミー）を追加
add_action('init', function () {
  register_taxonomy('product_tag', 'product', [
    'label'             => '取り扱い商品タグ', // 管理画面に表示される名前
    'hierarchical'      => false,     // falseでタグ形式（trueだとカテゴリー形式）
    'public'            => true,
    'show_ui'           => true,      // 管理画面にメニューを表示
    'show_admin_column' => true,      // 投稿一覧にタグの列を表示
    'show_in_rest'      => true,      // ブロックエディタ（Gutenberg）に表示
  ]);
});

// 2. 管理画面の「product」一覧にタグの絞り込みドロップダウンを追加
add_action('restrict_manage_posts', function ($post_type) {
  if ($post_type !== 'product') {
    return;
  }
  $taxonomy = 'product_tag';
  $selected = isset($_GET[$taxonomy]) ? sanitize_text_field(wp_unslash($_GET[$taxonomy])) : '';

  wp_dropdown_categories([
    'show_option_all' => 'すべての商品タグ',
    'taxonomy'        => $taxonomy,
    'name'            => $taxonomy,
    'orderby'         => 'name',
    'selected'        => $selected,
    'show_count'      => true,
    'hide_empty'      => false,
    'value_field'     => 'slug',
  ]);
});
