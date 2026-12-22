<?php
/*------------------------------------*\
取り扱い商品一覧ページ
\*------------------------------------*/

$ts_archive_title       = '取り扱い商品';
$ts_archive_slug        = 'product';
$ts_taxonomy_slug       = 'product_item';
$ts_archive_img_file    = 'eyecatch_default.jpg';
$ts_archive_base_url    = get_post_type_archive_link('product') ?: home_url('/product/');
$ts_is_tax              = is_tax($ts_taxonomy_slug);
$ts_current_term        = $ts_is_tax ? get_queried_object() : null;
$ts_term_url            = $ts_current_term instanceof WP_Term ? get_term_link($ts_current_term) : null;
$ts_archive_url         = is_string($ts_term_url) ? $ts_term_url : $ts_archive_base_url;
$ts_doc_title           = ($ts_is_tax && $ts_current_term instanceof WP_Term)
  ? $ts_current_term->name . 'の取り扱い商品'
  : $ts_archive_title;
$ts_intro = $ts_current_term instanceof WP_Term
  ? wp_strip_all_tags(strip_shortcodes($ts_current_term->description))
  : '店舗・オフィス向けの取り扱い商品をカテゴリー別にご覧いただけます。<br>設置環境に合わせた商品選びや導入についてご相談ください。';
$ts_archive_description = ts_normalize_meta_text($ts_intro);
if ('' === $ts_archive_description) {
  $ts_archive_description = $ts_doc_title . '一覧です。各商品の詳細や導入についてご相談いただけます。';
}
$ts_site_name           = get_bloginfo('name');

$ts_current_paged = max(1, (int) get_query_var('paged'));
if ($ts_current_paged > 1) {
  $ts_archive_description = $ts_current_paged . 'ページ目｜' . $ts_archive_description;
  $ts_archive_url = get_pagenum_link($ts_current_paged, false);
}
$ts_page_title = $ts_doc_title . ($ts_current_paged > 1 ? ' ' . $ts_current_paged . 'ページ目' : '');

$GLOBALS['ts_meta_description_override'] = $ts_archive_description;

/**
 * このアーカイブ専用の title を付与
 */
add_filter('pre_get_document_title', function ($title) use ($ts_page_title, $ts_site_name, $ts_taxonomy_slug) {
  if (!(is_post_type_archive('product') || is_tax($ts_taxonomy_slug))) {
    return $title;
  }

  return $ts_page_title . ' | ' . $ts_site_name;
}, 20);

// canonical は functions.php の共通処理で出力する。

get_header();
?>

<div class="eyecatch -archive">
  <div><?php echo esc_html($ts_archive_title); ?></div>
  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/img/page/' . $ts_archive_img_file); ?>"
    alt="<?php echo esc_attr($ts_archive_title); ?>"
    width="1920"
    height="600"
    fetchpriority="high"
    decoding="async">
</div>

<main class="<?php echo esc_attr($ts_archive_slug . '_page'); ?>">

  <div class="breadcrumbs--wrap">
    <?php get_template_part('include/common', 'breadcrumb'); ?>
  </div>

  <div class="archive_page">
    <div class="product_page--inner">
      <section>
        <h1 class="ttl">
          <?php echo esc_html($ts_doc_title); ?>
          <span><?php echo esc_html(strtoupper($ts_archive_slug)); ?></span>
        </h1>
        <?php if (1 === $ts_current_paged && '' !== trim($ts_intro)) : ?>
          <p class="ttl--lead"><?php echo wp_kses($ts_intro, ['br' => ['class' => true]]); ?></p>
        <?php endif; ?>

        <?php
        $ts_product_terms = get_terms([
          'taxonomy'   => $ts_taxonomy_slug,
          'hide_empty' => false,
        ]);

        if (!is_array($ts_product_terms)) {
          $ts_product_terms = [];
        }

        $ts_product_other_terms = [];
        foreach ($ts_product_terms as $key => $ts_product_term) {
          if ('その他' === trim($ts_product_term->name)) {
            $ts_product_other_terms[] = $ts_product_term;
            unset($ts_product_terms[$key]);
          }
        }
        $ts_product_terms = array_merge($ts_product_terms, $ts_product_other_terms);
        ?>

        <?php if ($ts_product_terms) : ?>
          <ul class="category_list">
            <li<?php echo !$ts_is_tax ? ' class="is-active"' : ''; ?>>
              <a href="<?php echo esc_url($ts_archive_base_url); ?>">すべて</a>
              </li>

              <?php foreach ($ts_product_terms as $ts_product_term) : ?>
                <?php $ts_product_term_url = get_term_link($ts_product_term); ?>
                <?php if (!is_wp_error($ts_product_term_url)) : ?>
                  <li<?php echo is_tax($ts_taxonomy_slug, $ts_product_term->term_id) ? ' class="is-active"' : ''; ?>>
                    <a href="<?php echo esc_url($ts_product_term_url); ?>">
                      <?php echo esc_html($ts_product_term->name); ?>
                    </a>
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php
        $ts_item_list_elements = [];
        ?>

        <?php if (have_posts()) : ?>
          <ul class="<?php echo esc_attr($ts_archive_slug . '_page--item'); ?>">
            <?php while (have_posts()) : the_post(); ?>
              <?php
              $terms = get_the_terms(get_the_ID(), $ts_taxonomy_slug);
              $top_term_name = '';

              if (is_array($terms) && !empty($terms)) {
                $term = $terms[0];
                $ancestors = get_ancestors($term->term_id, $ts_taxonomy_slug, 'taxonomy');
                $root = $ancestors ? get_term(end($ancestors), $ts_taxonomy_slug) : $term;
                $top_term_name = $root instanceof WP_Term ? $root->name : $term->name;
              }

              $ts_product_url = get_permalink();
              $ts_product_title = get_the_title();
              $ts_item_list_elements[] = [
                '@type'    => 'ListItem',
                'position' => count($ts_item_list_elements) + 1,
                'item'     => [
                  '@id'  => $ts_product_url,
                  'name' => $ts_product_title,
                ],
              ];
              ?>
              <li>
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
              </li>
            <?php endwhile; ?>
          </ul>
        <?php else : ?>
          <p>商品が見つかりませんでした。</p>
        <?php endif; ?>
      </section>

      <?php global $wp_query; ?>
      <?php if ($wp_query->max_num_pages > 1) : ?>
        <nav class="pagination" aria-label="取り扱い商品のページ送り">
          <?php wp_pagination(); ?>
        </nav>
      <?php endif; ?>
    </div>
  </div>

  <?php
  $ts_breadcrumb_items = [
    [
      '@type'    => 'ListItem',
      'position' => 1,
      'name'     => 'TOP',
      'item'     => home_url('/'),
    ],
    [
      '@type'    => 'ListItem',
      'position' => 2,
      'name'     => $ts_archive_title,
      'item'     => $ts_archive_base_url,
    ],
  ];

  if ($ts_current_term instanceof WP_Term && is_string($ts_term_url)) {
    $ts_breadcrumb_items[] = [
      '@type'    => 'ListItem',
      'position' => 3,
      'name'     => $ts_current_term->name,
      'item'     => $ts_term_url,
    ];
  }

  $ts_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
      [
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $ts_breadcrumb_items,
      ],
      [
        '@type'       => 'CollectionPage',
        '@id'         => $ts_archive_url . '#webpage',
        'url'         => $ts_archive_url,
        'name'        => $ts_page_title,
        'description' => $ts_archive_description,
        'isPartOf'    => [
          '@type' => 'WebSite',
          '@id'   => home_url('/') . '#website',
          'url'   => home_url('/'),
          'name'  => $ts_site_name,
        ],
        'mainEntity'  => [
          '@id' => $ts_archive_url . '#itemlist',
        ],
      ],
      [
        '@type'           => 'ItemList',
        '@id'             => $ts_archive_url . '#itemlist',
        'name'            => $ts_doc_title . '一覧',
        'numberOfItems'   => count($ts_item_list_elements),
        'itemListElement' => $ts_item_list_elements,
      ],
    ],
  ];
  ?>
  <script type="application/ld+json">
    <?php echo wp_json_encode($ts_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
  </script>
</main>

<?php get_footer(); ?>