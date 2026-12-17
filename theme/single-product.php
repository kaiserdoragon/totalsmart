<?php
defined('ABSPATH') || exit;
get_header();
?>
<main class="ts-product">
  <?php if (has_post_thumbnail()) : ?>
    <div class="eyecatch">
      <?php the_post_thumbnail('full', ['fetchpriority' => 'high', 'loading' => 'eager']); ?>
    </div>
  <?php endif; ?>

  <?php while (have_posts()) : the_post(); ?>
    <div class="breadcrumbs--wrap">
      <?php get_template_part('include/common', 'breadcrumb'); ?>
    </div>
    <article class="ts-product--inner">
      <h1 class="ts-product--ttl"><?php echo esc_html(get_the_title()); ?></h1>
      <?php get_template_part('template-parts/product-gallery'); ?>
      <div class="ts-product--content">
        <?php the_content(); ?>
      </div>
      <?php $archive = get_post_type_archive_link('product'); ?>
      <?php if ($archive) : ?>
        <a class="btn_link" href="<?php echo esc_url($archive); ?>">取り扱い商品一覧へ</a>
      <?php endif; ?>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>