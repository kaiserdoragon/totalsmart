<?php
defined('ABSPATH') || exit;

add_action('add_meta_boxes_product', function () {
  add_meta_box('ts-product-gallery', '商品ギャラリー', 'ts_render_product_gallery', 'product', 'normal', 'default');
});

add_action('admin_enqueue_scripts', function ($hook) {
  if (!in_array($hook, ['post.php', 'post-new.php'], true) || 'product' !== get_current_screen()->post_type) {
    return;
  }

  wp_enqueue_media();
  $js  = 'js/product-gallery-admin.js';
  $css = 'css/product-gallery-admin.css';
  wp_enqueue_script('ts-product-gallery', get_theme_file_uri($js), ['media-editor', 'jquery-ui-sortable'], (string) filemtime(get_theme_file_path($js)), true);
  wp_enqueue_style('ts-product-gallery', get_theme_file_uri($css), [], (string) filemtime(get_theme_file_path($css)));
});

/** @return void */
function ts_render_product_gallery(WP_Post $post)
{
  wp_nonce_field('ts_gallery_' . $post->ID, 'ts_gallery_nonce');
  $images = get_post_meta($post->ID, 'product_gallery', true);
  $ids = is_array($images) ? wp_parse_id_list($images) : [];
  $ids = array_values(array_diff($ids, [(int) get_post_thumbnail_id($post)]));
  ?>
  <p><strong>推奨画像サイズ：横1,920 × 縦1,080 px（16:9）</strong><br>画像はすべて16:9に揃えてください。比率が異なると、表示時に上下または左右が切り取られます。</p>
  <p>商品詳細ではアイキャッチ画像が自動で1枚目に表示されます。追加画像は下の並び順で続きます。アイキャッチ画像が未設定の場合は、追加画像の先頭が1枚目になります。</p>
  <p class="description">ドラッグまたは前後のボタンで並び替えられます。「外す」を押してもメディアライブラリには残ります。</p>
  <input type="hidden" name="ts_gallery_ids" value="<?php echo esc_attr(implode(',', $ids)); ?>">
  <ol class="ts-gallery-list">
    <?php foreach ($ids as $id) : ?>
      <li data-id="<?php echo esc_attr((string) $id); ?>">
        <?php echo wp_get_attachment_image($id, 'thumbnail'); ?>
      </li>
    <?php endforeach; ?>
  </ol>
  <button type="button" class="button ts-gallery-add">商品画像を追加</button>
  <span role="status"></span>
  <?php
}

add_action('save_post_product', function ($post_id) {
  if (!isset($_POST['ts_gallery_nonce'], $_POST['ts_gallery_ids'])
    || !is_string($_POST['ts_gallery_nonce']) || !is_string($_POST['ts_gallery_ids'])
    || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ts_gallery_nonce'])), 'ts_gallery_' . $post_id)
    || !current_user_can('edit_post', $post_id)
    || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
    || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
    return;
  }

  $raw = sanitize_text_field(wp_unslash($_POST['ts_gallery_ids']));
  if ('' === $raw) {
    delete_post_meta($post_id, 'product_gallery');
    return;
  }
  if (!preg_match('/^[0-9]+(?:,[0-9]+)*$/D', $raw)) {
    return;
  }

  $cover = (int) get_post_thumbnail_id($post_id);
  $images = [];
  foreach (wp_parse_id_list($raw) as $id) {
    if ($id !== $cover && 'attachment' === get_post_type($id) && wp_attachment_is_image($id)
      && 'trash' !== get_post_status($id) && current_user_can('read_post', $id)) {
      $images[] = $id;
    }
  }
  if ($images) {
    update_post_meta($post_id, 'product_gallery', $images);
  } else {
    delete_post_meta($post_id, 'product_gallery');
  }
});

// ブロックエディターではアイキャッチ画像が別リクエストで保存されることがある。
function ts_gallery_exclude_cover($meta_id, $post_id, $key, $value)
{
  if ('_thumbnail_id' !== $key || 'product' !== get_post_type($post_id)) {
    return;
  }
  $ids = get_post_meta($post_id, 'product_gallery', true);
  if (is_array($ids) && in_array((int) $value, $ids, true)) {
    $rest = array_values(array_diff($ids, [(int) $value]));
    if ($rest) {
      update_post_meta($post_id, 'product_gallery', $rest);
    } else {
      delete_post_meta($post_id, 'product_gallery');
    }
  }
}
add_action('added_post_meta', 'ts_gallery_exclude_cover', 10, 4);
add_action('updated_post_meta', 'ts_gallery_exclude_cover', 10, 4);
