<?php
defined('ABSPATH') || exit;
$ts_product_id = get_queried_object_id();
$ts_product_name = wp_strip_all_tags(get_the_title($ts_product_id));
$ts_product_public = !post_password_required($ts_product_id);
if ($ts_product_public) {
  // 管理画面のSEO設定は共通ヘッダーで優先される。
  $ts_product_excerpt = get_the_excerpt($ts_product_id);
  $ts_summary = ts_normalize_meta_text($ts_product_excerpt);
  $GLOBALS['ts_meta_description_override'] = $ts_summary ?: $ts_product_name . 'の詳細ページです。商品選びや導入についてトータルスマートにご相談ください。';
}
get_header();
?>
<main class="ts-product">
  <div class="eyecatch">
    <div class="eyecatch--ttl"><?php the_title(); ?></div>
    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/page/eyecatch_service.jpg" alt="" width="1920" height="600" fetchpriority="high" decoding="async">
  </div>

  <?php while (have_posts()) : the_post(); ?>
    <div class="breadcrumbs--wrap">
      <?php get_template_part('include/common', 'breadcrumb'); ?>
    </div>
    <article class="ts-product--inner">
      <h1 class="ts-product--ttl"><?php echo esc_html(get_the_title()); ?></h1>
      <?php if ($ts_product_public) : ?>
        <?php $ts_categories = get_the_term_list($ts_product_id, 'product_item', '', '、'); ?>
        <?php if (is_string($ts_categories) && '' !== $ts_categories) : ?>
          <p class="u-mb30">カテゴリー　<?php echo wp_kses_post($ts_categories); ?></p>
        <?php endif; ?>
        <?php if (has_excerpt() && '' !== $ts_summary) : ?>
          <p class="u-mb30"><?php echo nl2br(esc_html(wp_strip_all_tags($ts_product_excerpt))); ?></p>
        <?php endif; ?>
        <?php get_template_part('template-parts/product-gallery'); ?>
      <?php endif; ?>
      <div class="ts-product--content">
        <?php the_content(); ?>
      </div>
      <?php $archive = get_post_type_archive_link('product'); ?>
      <?php if ($archive) : ?>
        <a class="btn_link" href="<?php echo esc_url($archive); ?>">取り扱い商品一覧へ</a>
      <?php endif; ?>
    </article>
    <?php if ($ts_product_public && '' !== $ts_product_name) : ?>
      <?php
      $ts_page_url = ts_get_fallback_canonical_url();
      $ts_page = [
        '@context' => 'https://schema.org',
        '@type'    => 'ItemPage',
        'url'      => $ts_page_url,
        'name'     => $ts_product_name,
        'isPartOf' => ['@id' => home_url('/') . '#website'],
      ];
      if ('' !== $ts_summary) {
        $ts_page['description'] = $ts_summary;
      }
      $ts_image = get_the_post_thumbnail_url($ts_product_id, 'full');
      if ($ts_image) {
        $ts_page['image'] = $ts_image;
      }
      ?>
      <script type="application/ld+json">
        <?php echo wp_json_encode($ts_page, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
      </script>
    <?php endif; ?>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>