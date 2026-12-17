<?php
defined('ABSPATH') || exit;
get_header();
?>
<main class="ts-product">
  <div class="eyecatch">
    <div><?php the_title(); ?></div>
    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/page/eyecatch_service.jpg" alt="" width="1920" height="600" fetchpriority="high" decoding="async">
  </div>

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