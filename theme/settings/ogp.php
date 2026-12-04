<?php
defined('ABSPATH') || exit;

/**
 * OGP / Twitter Card を一か所から出力する。
 * SEOプラグインは使用せず、各LPの独自出力制御は維持する。
 *
 * @return void
 */
function output_ogp()
{
  if (is_admin()) {
    return;
  }

  // canonical がない検索結果・404等にホームURLを誤って設定しない。
  $og_url = ts_get_fallback_canonical_url();
  if ($og_url === '') {
    return;
  }

  $og_site_name = get_bloginfo('name');
  // title-tag と同じフィルターを通したタイトルを利用する。
  $og_title     = wp_get_document_title();
  $og_title     = $og_title !== '' ? $og_title : $og_site_name;
  $og_type      = is_singular('post') ? 'article' : 'website';
  $og_image     = get_theme_file_uri('/img/ogp.png');

  $og_description = isset($GLOBALS['ts_meta_description_override'])
    ? (string) $GLOBALS['ts_meta_description_override']
    : '';

  if ('' === trim($og_description)) {
    $og_description = ts_get_fallback_meta_description();
  }

  if ('' === trim((string) $og_description)) {
    $og_description = get_bloginfo('description');
  }

  if (is_singular()) {
    $thumbnail = get_the_post_thumbnail_url(get_queried_object_id(), 'full');
    if ($thumbnail) {
      $og_image = $thumbnail;
    }
  }

  $og_description = ts_normalize_meta_text($og_description, 160);
  $og_description = ts_resolve_saved_seo_description($og_description);
  ?>
  <meta property="og:locale" content="ja_JP">
  <meta property="og:title" content="<?php echo esc_attr($og_title); ?>">
  <meta property="og:type" content="<?php echo esc_attr($og_type); ?>">
  <meta property="og:url" content="<?php echo esc_url($og_url); ?>">
  <meta property="og:image" content="<?php echo esc_url($og_image); ?>">
  <?php if ($og_description !== '') : ?>
    <meta property="og:description" content="<?php echo esc_attr($og_description); ?>">
  <?php endif; ?>
  <meta property="og:site_name" content="<?php echo esc_attr($og_site_name); ?>">

  <meta name="twitter:card" content="<?php echo $og_image ? 'summary_large_image' : 'summary'; ?>">
  <meta name="twitter:title" content="<?php echo esc_attr($og_title); ?>">
  <?php if ($og_description !== '') : ?>
    <meta name="twitter:description" content="<?php echo esc_attr($og_description); ?>">
  <?php endif; ?>
  <?php if ($og_image) : ?>
    <meta name="twitter:image" content="<?php echo esc_url($og_image); ?>">
  <?php endif; ?>
  <?php
}

// <head> 要素に追加
add_action('wp_head', 'output_ogp');