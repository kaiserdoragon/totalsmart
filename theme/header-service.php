<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php echo esc_attr(get_bloginfo('charset')); ?>">
  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-TKC4PWHS');
  </script>
  <!-- End Google Tag Manager -->

  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="format-detection" content="telephone=no">

  <?php
  $ts_has_seo_plugin = ts_is_major_seo_plugin_active();
  $ts_meta_desc = '';

  if (!$ts_has_seo_plugin) {
    $ts_meta_desc = ts_normalize_meta_text($GLOBALS['ts_meta_description_override'] ?? '', 160);

    if ('' === $ts_meta_desc) {
      $ts_meta_desc = ts_get_fallback_meta_description();
    }

    if ('' === $ts_meta_desc) {
      $ts_object_id = is_singular() ? get_queried_object_id() : 0;
      $title = $ts_object_id ? wp_strip_all_tags(get_the_title($ts_object_id)) : '';
      $ts_meta_desc = $title
        ? "{$title}について。トータルスマート株式会社のサービスページです。"
        : 'トータルスマート株式会社のサービスページです。';
      $ts_meta_desc = ts_normalize_meta_text($ts_meta_desc, 160);
    }

    // 保存済みのSEO設定を優先し、OGP 側にも同じ description を渡す。
    $ts_meta_desc = ts_resolve_saved_seo_description($ts_meta_desc);
    if ('' !== $ts_meta_desc) {
      $GLOBALS['ts_meta_description_override'] = $ts_meta_desc;
    }
  }
  ?>

  <?php if (!current_theme_supports('title-tag')) : ?>
    <title><?php echo esc_html(wp_get_document_title()); ?></title>
  <?php endif; ?>

  <?php if (!$ts_has_seo_plugin && $ts_meta_desc !== '') : ?>
    <meta name="description" content="<?php echo esc_attr($ts_meta_desc); ?>">
  <?php endif; ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Michroma&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript>
    <link href="https://fonts.googleapis.com/css2?family=Michroma&family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
  </noscript>

  <link rel="icon" href="<?php echo esc_url(get_theme_file_uri('/img/icons/favicon.ico')); ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(get_theme_file_uri('/img/icons/apple-touch-icon.png')); ?>">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TKC4PWHS"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->

  <?php
  $service_post = is_singular() ? get_queried_object() : null;
  $service_page_url = $service_post ? get_permalink($service_post) : '';
  $service_nav_map = [
    'camera' => [
      ['anchor' => 'camera_reason', 'label' => '選ばれる4つの理由'],
      ['anchor' => 'camera_assignment', 'label' => '3つの最適解'],
      ['anchor' => 'camera_construction', 'label' => '施工実績'],
      ['anchor' => 'camera_flow', 'label' => '導入・施工までの流れ'],
      ['anchor' => 'camera_qa', 'label' => 'よくある質問'],
      ['anchor' => 'camera_area', 'label' => '対応エリア'],
    ],
    'aircon' => [
      ['anchor' => 'aircon_improvement', 'label' => 'エアコンの症状改善'],
      ['anchor' => 'aircon_reason', 'label' => '選ばれる4つの理由'],
      ['anchor' => 'aircon_construction', 'label' => '施工実績'],
      ['anchor' => 'aircon_flow', 'label' => '導入・施工までの流れ'],
      ['anchor' => 'aircon_qa', 'label' => 'よくある質問'],
      ['anchor' => 'aircon_area', 'label' => '対応エリア'],
    ],
    'airconchange' => [
      ['anchor' => 'airconchange_improvement', 'label' => '機器選定から一括対応'],
      ['anchor' => 'airconchange_reason', 'label' => '選ばれる6つの理由'],
      ['anchor' => 'airconchange_construction', 'label' => '施工・導入実績'],
      ['anchor' => 'airconchange_flow', 'label' => '導入・施工までの流れ'],
      ['anchor' => 'airconchange_qa', 'label' => 'よくある質問'],
      ['anchor' => 'airconchange_area', 'label' => '対応エリア'],
    ],
    'hukugouki' => [
      ['anchor' => 'hukugouki_reason', 'label' => '選ばれる4つの理由'],
      ['anchor' => 'hukugouki_assignment', 'label' => '3つの提案'],
      ['anchor' => 'hukugouki_construction', 'label' => '導入事例'],
      ['anchor' => 'hukugouki_flow', 'label' => '導入までの流れ'],
      ['anchor' => 'hukugouki_qa', 'label' => 'よくある質問'],
      ['anchor' => 'hukugouki_area', 'label' => '対応エリア'],
    ],
    'utm' => [
      ['anchor' => 'utm_reason', 'label' => '選ばれる4つの理由'],
      ['anchor' => 'utm_assignment', 'label' => '3つの提案'],
      ['anchor' => 'utm_construction', 'label' => '導入事例'],
      ['anchor' => 'utm_flow', 'label' => '導入までの流れ'],
      ['anchor' => 'utm_qa', 'label' => 'よくある質問'],
      ['anchor' => 'utm_area', 'label' => '対応エリア'],
    ]
  ];
  // 投稿スラッグが変更されても、選択されたサービステンプレートを優先する。
  $service_nav_key = $service_post ? $service_post->post_name : '';
  if ($service_post) {
    $service_template = get_page_template_slug($service_post->ID);
    foreach (array_keys($service_nav_map) as $key) {
      if ($service_template === 'single-' . $key . '.php') {
        $service_nav_key = $key;
        break;
      }
    }
  }
  $service_nav_items = $service_nav_map[$service_nav_key] ?? [];

  $render_service_nav = static function ($items, $page_url) {
    if (empty($items) || empty($page_url)) {
      return;
    }
  ?>
    <ul>
      <?php foreach ($items as $item) : ?>
        <li>
          <a href="<?php echo esc_url($page_url . '#' . $item['anchor']); ?>">
            <?php echo esc_html($item['label']); ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php
  };

  $render_service_header_buttons = static function () {
  ?>
    <div class="header--btn">
      <a href="tel:0529325450" class="header--tel">052-932-5450
        <span>営業時間 9:00～18:00</span>
      </a>
      <a href="<?php echo esc_url(home_url('/contact_corporate/')); ?>" class="header--contact">
        お問い合わせ
      </a>
    </div>
  <?php
  };
  ?>

  <div class="wrap" id="main-content">
    <header class="header header_single_detail">
      <div class="header--inner">
        <p class="header--logo">
          <small>【愛知県・岐阜県・三重県・静岡県対応】<br>
            防犯・通信・省エネをまとめて任せて、コスト削減
            ならトータルスマート株式会社</small>
          <a href="<?php echo esc_url(home_url('/')); ?>">
            <img
              src="<?php echo esc_url(get_theme_file_uri('/img/common/logo.png')); ?>"
              alt="トータルスマート株式会社"
              width="325"
              height="68"
              decoding="async">
          </a>
        </p>
        <?php $render_service_header_buttons(); ?>
      </div>

      <nav class="header_single_detail--menu">
        <?php $render_service_nav($service_nav_items, $service_page_url); ?>
      </nav>

      <nav class="service_nav" id="service_nav">
        <?php $render_service_nav($service_nav_items, $service_page_url); ?>
        <?php $render_service_header_buttons(); ?>
      </nav>

      <div id="service_nav_btn" class="service_nav_btn">
        <span class="service_nav--line service_nav--line1"></span>
        <span class="service_nav--line service_nav--line2"></span>
        <span class="service_nav--line service_nav--line3"></span>
      </div>
    </header>