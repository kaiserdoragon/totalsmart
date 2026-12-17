<?php
defined('ABSPATH') || exit;
get_header();
?>
<main class="ts-product">
  <div class="eyecatch">
    <?php if (has_post_thumbnail()): ?>
      <?php the_post_thumbnail('full', ['alt' => get_the_title() . 'のアイキャッチ画像', 'fetchpriority' => 'high']); ?>
    <?php else: ?>
    <?php endif; ?>
    <h1><?php the_title(); ?></h1>
  </div>
  <div class="breadcrumbs--wrap">
    <?php get_template_part('include/common', 'breadcrumb'); ?>
  </div>
  <?php while (have_posts()) : the_post(); ?>
    <article class="ts-product__inner">
      <div class="ts-product__intro">
        <?php get_template_part('template-parts/product-gallery'); ?>
        <div class="ts-product__summary">
          <h1><?php echo esc_html(get_the_title()); ?></h1>
          <?php if (has_excerpt()) : ?>
            <div class="ts-product__lead"><?php the_excerpt(); ?></div>
          <?php endif; ?>
          <a class="btn_link" href="<?php echo esc_url(home_url('/contact_corporate/')); ?>">この商品について相談する</a>
        </div>
      </div>
      <div class="post_content"><?php the_content(); ?></div>
      <?php $archive = get_post_type_archive_link('product'); ?>
      <?php if ($archive) : ?>
        <a class="btn_link" href="<?php echo esc_url($archive); ?>">取り扱い商品一覧へ</a>
      <?php endif; ?>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>