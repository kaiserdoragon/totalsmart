<?php
defined('ABSPATH') || exit;
$ids = get_post_meta(get_the_ID(), 'product_gallery', true);
$ids = is_array($ids) ? $ids : [];
$cover_id = (int) get_post_thumbnail_id();
if ($cover_id) {
  array_unshift($ids, $cover_id);
}
$slides = [];
foreach (wp_parse_id_list($ids) as $id) {
  if (!$id || !wp_attachment_is_image($id) || 'trash' === get_post_status($id)) {
    continue;
  }
  $alt = trim((string) get_post_meta($id, '_wp_attachment_image_alt', true));
  $image = wp_get_attachment_image($id, 'full', false, [
    'alt' => $alt ?: get_the_title() . ' 商品画像' . (count($slides) + 1),
    'loading' => $slides ? 'lazy' : 'eager',
    'decoding' => 'async',
  ]);
  if ($image) {
    $slides[$id] = $image;
  }
}
$count = count($slides);
?>
<div class="ts-gallery" role="group" aria-label="商品画像">
  <?php if (!$count) : ?>
    <img
      src="<?php echo esc_url(get_theme_file_uri('/img/top/information.jpg')); ?>"
      alt=""
      width="345"
      height="220"
      loading="lazy"
      decoding="async">
  <?php else : ?>
    <div class="swiper ts-gallery--main">
      <div class="swiper-wrapper">
        <?php foreach ($slides as $image) : ?>
          <div class="swiper-slide"><?php echo $image; // wp_get_attachment_image の出力。 
                                    ?></div>
        <?php endforeach; ?>
      </div>
      <?php if ($count > 1) : ?>
        <button type="button" class="ts-prev" aria-label="前の画像"></button>
        <button type="button" class="ts-next" aria-label="次の画像"></button>
      <?php endif; ?>
    </div>
    <?php if ($count > 1) : ?>
      <div class="swiper ts-gallery--thumbs">
        <div class="swiper-wrapper">
          <?php foreach (array_keys($slides) as $index => $id) : ?>
            <button class="swiper-slide" type="button" aria-label="商品画像<?php echo (int) $index + 1; ?>を表示">
              <?php echo wp_get_attachment_image($id, 'medium', false, ['alt' => '', 'loading' => 'lazy']); ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<section class="ts-product--features">
  <h2>商品の特徴</h2>
  <ul>
    <li>
      <img src="../../wp-content/themes/theme/img/product/test1.jpg" alt="" width="290" height="200" fetchpriority="high" decoding="async">
      <h3>店舗にオフィスの空調環境</h3>
      <p>
        店舗にオフィスの空調環境を快
        適にする、天井埋込タイプの業
        務用エアコンです
      </p>
    </li>
    <li>
      <img src="../../wp-content/themes/theme/img/product/test1.jpg" alt="" width="290" height="200" fetchpriority="high" decoding="async">
      <h3>店舗にオフィスの空調環境</h3>
      <p>
        店舗にオフィスの空調環境を快
        適にする、天井埋込タイプの業
        務用エアコンです
      </p>
    </li>
    <li>
      <img src="../../wp-content/themes/theme/img/product/test1.jpg" alt="" width="290" height="200" fetchpriority="high" decoding="async">
      <h3>店舗にオフィスの空調環境</h3>
      <p>
        店舗にオフィスの空調環境を快
        適にする、天井埋込タイプの業
        務用エアコンです
      </p>
    </li>
  </ul>
</section>