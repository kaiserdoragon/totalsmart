<?php
// 商品一覧とトップページで共有する商品カード。
$ts_taxonomy_slug = 'product_item';
$ts_product_url = get_permalink();
$ts_product_title = get_the_title();
$terms = get_the_terms(get_the_ID(), $ts_taxonomy_slug);
$top_term_name = '';

if (is_array($terms) && !empty($terms)) {
  $term = $terms[0];
  $ancestors = get_ancestors($term->term_id, $ts_taxonomy_slug, 'taxonomy');
  $root = $ancestors ? get_term(end($ancestors), $ts_taxonomy_slug) : $term;
  $top_term_name = $root instanceof WP_Term ? $root->name : $term->name;
}
?>
<a href="<?php echo esc_url($ts_product_url); ?>">
  <?php if ('' !== $top_term_name) : ?>
    <span class="product_page--cat">
      <?php echo esc_html($top_term_name); ?>
    </span>
  <?php endif; ?>
  <div class="product_page--image">
    <?php if (has_post_thumbnail()) : ?>
      <?php
      the_post_thumbnail('medium_large', [
        'alt'      => '',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    <?php else : ?>
      <img
        src="<?php echo esc_url(get_theme_file_uri('/img/product/dummy.jpg')); ?>"
        alt=""
        width="345"
        height="220"
        loading="lazy"
        decoding="async">
    <?php endif; ?>
  </div>
  <?php
  $terms = get_the_terms(get_the_ID(), 'product_tag');

  if ($terms && ! is_wp_error($terms)) : ?>
    <div class="product_page--tag">
      <?php foreach ($terms as $term) : ?>
        <span><?php echo esc_html($term->name); ?></span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <h2><?php echo esc_html($ts_product_title); ?></h2>

  <?php if (has_excerpt()) : ?>
    <p class="product_page--excerpt">
      <?php
      // 80 ＝ 全角で約40文字分（半角は1、全角は2でカウントされます）
      $excerpt = mb_strimwidth(get_the_excerpt(), 0, 80, '', 'UTF-8');
      echo nl2br(esc_html($excerpt));
      ?>
    </p>
  <?php endif; ?>
  <span class="product_page--btn">詳細はこちら</span>
</a>
