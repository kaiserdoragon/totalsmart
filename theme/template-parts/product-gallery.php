<?php
defined('ABSPATH') || exit;
$ids = get_post_meta(get_the_ID(), 'product_gallery', true);
$ids = is_array($ids) ? $ids : [];
array_unshift($ids, get_post_thumbnail_id());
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
    <p class="ts-gallery__empty">商品画像は準備中です</p>
  <?php else : ?>
    <div class="swiper ts-gallery__main">
      <div class="swiper-wrapper">
        <?php foreach ($slides as $image) : ?>
          <div class="swiper-slide"><?php echo $image; // wp_get_attachment_image の出力。 ?></div>
        <?php endforeach; ?>
      </div>
      <?php if ($count > 1) : ?>
        <button type="button" class="ts-prev" aria-label="前の画像">‹</button>
        <button type="button" class="ts-next" aria-label="次の画像">›</button>
      <?php endif; ?>
    </div>
    <?php if ($count > 1) : ?>
      <div class="swiper ts-gallery__thumbs">
        <div class="swiper-wrapper">
          <?php foreach (array_keys($slides) as $index => $id) : ?>
            <button class="swiper-slide" type="button" aria-label="商品画像<?php echo (int) $index + 1; ?>を表示">
              <?php echo wp_get_attachment_image($id, 'medium', false, ['alt' => '', 'loading' => 'lazy']); ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="ts-controls">
        <p class="ts-count">1 / <?php echo (int) $count; ?></p>
        <button type="button" class="ts-toggle">一時停止</button>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
