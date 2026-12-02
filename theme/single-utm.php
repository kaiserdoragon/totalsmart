<?php
/*
Template Name: UTM
Template Post Type:service
*/

/*
タイトルタグ・メタディスクリプションなどは「header-service.php」を参照
*/

$title     = 'サービス';
$post_id   = get_queried_object_id();
$site_name = get_bloginfo('name');

$service_title       = $post_id ? get_the_title($post_id) : 'UTM';
$service_url         = $post_id ? get_permalink($post_id) : home_url('/');
$service_archive_url = get_post_type_archive_link('service') ?: home_url('/service/');
$service_image_url   = $post_id && has_post_thumbnail($post_id)
  ? get_the_post_thumbnail_url($post_id, 'full')
  : '';
$post_slug = $post_id ? get_post_field('post_name', $post_id) : 'service';

$default_seo_title = sprintf(
  'UTMの導入・購入・入れ替え | 愛知・岐阜・三重・静岡 | %s',
  $site_name
);

$default_description = sprintf(
  '愛知・岐阜・三重・静岡で法人向けUTM（統合脅威管理）の新規導入・入れ替え・リース・購入なら%s。ネットワーク環境や利用端末数、セキュリティ対策の状況、保守内容を確認し、自社に合った機器と契約をご提案します。ウイルス感染や不正アクセス、情報漏えいなどのセキュリティリスク対策をサポートします。現地調査・見積もりは無料です。',
  $site_name
);

$seo_title = function_exists('ts_get_custom_seo_title') ? ts_get_custom_seo_title($post_id) : '';
if ('' === $seo_title) {
  $seo_title = $default_seo_title;
}

$service_description = function_exists('ts_get_custom_seo_description') ? ts_get_custom_seo_description($post_id) : '';
if ('' === $service_description) {
  $service_description = $default_description;
}

$GLOBALS['ts_meta_description_override'] = $service_description;

$service_schema_name = '法人向けUTM（統合脅威管理）の導入・入れ替え・リース・購入';

$faq_items = [
  [
    'question' => 'UTMとはどのような機器ですか？',
    'answer'   => 'UTMとは、ファイアウォールやウイルス対策、不正侵入防御、Webフィルタリングなど、複数のセキュリティ機能を1台に集約したネットワーク機器です。企業のネットワークを経由するさまざまな脅威への対策に活用できます。',
  ],
  [
    'question' => '小規模な事務所でもUTMは必要ですか？',
    'answer'   => '企業規模にかかわらず、インターネットを利用する環境にはセキュリティリスクがあります。顧客情報や契約書、取引先の情報などを取り扱う企業では、UTMの導入も有効な対策の一つです。',
  ],
  [
    'question' => 'ウイルス対策ソフトを導入していてもUTMは必要ですか？',
    'answer'   => 'ウイルス対策ソフトは主に個々のパソコンを保護するものであり、UTMはネットワークを経由する通信に対してセキュリティ対策を行います。それぞれ役割が異なるため、併用することで多層的なセキュリティ対策が可能になります。',
  ],
  [
    'question' => '自社に合ったUTMが分からなくても相談できますか？',
    'answer'   => 'はい。接続端末数や通信環境、業務内容、現在のセキュリティ対策などを確認したうえで、必要な機能と導入・運用コストのバランスを考慮した機種をご提案します。',
  ],
  [
    'question' => '現在使用しているインターネット回線でも導入できますか？',
    'answer'   => '既存のインターネット回線を活用して導入できる場合があります。回線の種類やルーター、ネットワーク構成などを事前に確認し、適切な導入方法をご案内します。',
  ],
  [
    'question' => 'UTMの導入費用はどのくらいかかりますか？',
    'answer'   => '機種や接続端末数、必要なセキュリティ機能、設置・設定内容、ライセンス期間、保守条件などによって異なります。お客様の利用環境を確認したうえで、お見積もりをご案内します。',
  ],
  [
    'question' => 'リースでの導入は可能ですか？',
    'answer'   => 'リースでの導入についてもご相談いただけます。初期費用や月額費用、契約期間などを考慮し、お客様のご予算に合わせた導入プランをご提案します。',
  ],
  [
    'question' => 'UTMの設置作業中にインターネットは使えなくなりますか？',
    'answer'   => 'ネットワークの切り替えや設定作業に伴い、一時的に通信が停止する場合があります。事前に施工内容や日程を調整し、日常業務への影響をできる限り抑えて導入を進めます。',
  ],
  [
    'question' => '現在使用しているUTMの入れ替えも相談できますか？',
    'answer'   => 'はい。既存機器の性能不足やライセンスの更新期限、保守サポートの終了、運用コストの見直しなど、現在の利用状況に合わせた入れ替えのご相談にも対応しています。',
  ],
];

$has_seo_plugin = function_exists('ts_is_major_seo_plugin_active')
  ? ts_is_major_seo_plugin_active()
  : (
    defined('WPSEO_VERSION') ||
    defined('RANK_MATH_VERSION') ||
    defined('AIOSEO_VERSION') ||
    defined('SEOPRESS_VERSION') ||
    defined('SLIM_SEO_VERSION') ||
    class_exists('The_SEO_Framework\\Load') ||
    function_exists('rank_math')
  );

//タイトルタグの差し替え
if (!$has_seo_plugin) {
  add_filter('pre_get_document_title', function ($document_title) use ($seo_title) {
    if (is_singular('service')) {
      return $seo_title;
    }
    return $document_title;
  }, 20);
}

get_header('service');
?>

<main class="single_<?php echo esc_attr($post_slug); ?> single_detail_page">
  <?php
  if (is_singular('service')) :
    $website_id    = home_url('/') . '#website';
    $organization_id = home_url('/') . '#localbusiness';
    $webpage_id    = $service_url . '#webpage';
    $breadcrumb_id = $service_url . '#breadcrumb';
    $service_id    = $service_url . '#service';
    $faq_id        = $service_url . '#faq';

    $service_provider = [
      '@id' => $organization_id,
    ];

    // SEOプラグイン利用時は、テーマ側の LocalBusiness ノードが出ない場合でも provider を自己完結させる。
    if ($has_seo_plugin) {
      $service_provider = [
        '@type' => 'Organization',
        'name'  => $site_name,
        'url'   => home_url('/'),
      ];
    }

    $service_schema = [
      '@type'       => 'Service',
      '@id'         => $service_id,
      'name'        => $service_schema_name,
      'serviceType' => $service_schema_name,
      'description' => $service_description,
      'url'         => $service_url,
      'provider'    => $service_provider,
      'areaServed'  => [
        ['@type' => 'AdministrativeArea', 'name' => '愛知県'],
        ['@type' => 'AdministrativeArea', 'name' => '岐阜県'],
        ['@type' => 'AdministrativeArea', 'name' => '三重県'],
        ['@type' => 'AdministrativeArea', 'name' => '静岡県'],
      ],
    ];

    if ($service_image_url) {
      $service_schema['image'] = $service_image_url;
    }

    $faq_schema = [
      '@type'      => 'FAQPage',
      '@id'        => $faq_id,
      'url'        => $service_url . '#hukugouki_qa',
      'name'       => 'UTMの導入・購入・入れ替えに関するよくある質問',
      'inLanguage' => 'ja-JP',
      'mainEntity' => array_map(function ($faq_item) {
        return [
          '@type'          => 'Question',
          'name'           => $faq_item['question'],
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text'  => $faq_item['answer'],
          ],
        ];
      }, $faq_items),
    ];

    $schema_graph = [$service_schema, $faq_schema];

    if (!$has_seo_plugin) {
      $provider_schema = function_exists('ts_get_local_business_schema')
        ? ts_get_local_business_schema()
        : [
          '@type' => 'LocalBusiness',
          '@id'   => $organization_id,
          'name'  => $site_name,
          'url'   => home_url('/'),
        ];

      $schema_graph = [
        $provider_schema,
        [
          '@type'     => 'WebSite',
          '@id'       => $website_id,
          'url'       => home_url('/'),
          'name'      => $site_name,
          'inLanguage' => 'ja-JP',
          'publisher' => [
            '@id' => $organization_id,
          ],
        ],
        [
          '@type'           => 'BreadcrumbList',
          '@id'             => $breadcrumb_id,
          'itemListElement' => [
            [
              '@type'    => 'ListItem',
              'position' => 1,
              'name'     => 'TOP',
              'item'     => home_url('/'),
            ],
            [
              '@type'    => 'ListItem',
              'position' => 2,
              'name'     => $title,
              'item'     => $service_archive_url,
            ],
            [
              '@type'    => 'ListItem',
              'position' => 3,
              'name'     => $service_title,
              'item'     => $service_url,
            ],
          ],
        ],
        [
          '@type'       => 'WebPage',
          '@id'         => $webpage_id,
          'url'         => $service_url,
          'name'        => $service_schema_name,
          'description' => $service_description,
          'inLanguage'  => 'ja-JP',
          'isPartOf'    => [
            '@id' => $website_id,
          ],
          'breadcrumb'  => [
            '@id' => $breadcrumb_id,
          ],
          'mainEntity'  => [
            '@id' => $service_id,
          ],
          'hasPart'     => [
            '@id' => $faq_id,
          ],
        ],
        $service_schema,
        $faq_schema,
      ];

      if ($service_image_url) {
        $schema_graph[3]['primaryImageOfPage'] = [
          '@type' => 'ImageObject',
          'url'   => $service_image_url,
        ];
      }
    }

    $schema_data = [
      '@context' => 'https://schema.org',
      '@graph'   => $schema_graph,
    ];
  ?>
    <script type="application/ld+json">
      <?php echo wp_json_encode($schema_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
    </script>
  <?php endif; ?>

  <section class="camera_mv utm_mv">
    <div class="utm_mv--contents">
      <div class="camera_mv--block">
        <span class="camera_mv--area">愛知・岐阜・三重・静岡対応</span>
        <p class="camera_mv--lead">UTMの購入・導入を検討中の中小企業様</p>
        <h1 class="camera_mv--ttl">
          <span class="camera_mv--txt">企業の<span class="camera_mv--strong">ネットワーク</span>を守る</span>
          <span class="camera_mv--txt">セキュリティ対策を<span class="camera_mv--strong">1台に</span></span>
        </h1>
        <p class="camera_mv--supplement">企業規模やネットワーク環境に合わせた<br>UTMの導入プランをご提案します</p>
        <ul>
          <li><span>不正アクセス</span><br>の防止</li>
          <li><span>ウイルス感染</span><br>低減</li>
          <li><span>情報漏洩</span><br>低減</li>
          <li><span>セキュリティ管理</span><br>効率化</li>
        </ul>
      </div>
      <div class="camera_mv--image">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/mv_catch_utm.png'); ?>" alt="UTMのイメージ" width="671" height="306" loading="eager" fetchpriority="high" decoding="async">
      </div>
    </div>
    <img class="camera_mv--bg" src="<?php echo esc_url(get_template_directory_uri() . '/img/service/mv_bg.jpg'); ?>" alt="" width="1920" height="750" loading="eager" fetchpriority="high" decoding="async">
  </section>

  <section class="camera_lead hukugouki_lead">
    <div class="container -md">
      <h2>
        UTMの導入で<br>
        このような<span>お悩み</span>はありませんか？
      </h2>
      <ul>
        <li><span>サイバー攻撃</span>や<span>ウイルス感染</span>から会社を守りたい</li>
        <li><span>情報漏洩</span>や<span>社内の機密情報</span>の漏えいが心配</li>
        <li>自社に適した<span>UTMのメーカーや機種が分からない</span></li>
        <li>UTMの<span>導入費用やランニングコストを抑えたい</span></li>
        <li>セキュリティに詳しい人材がいなくて、<span>導入後の運用が不安</span></li>
      </ul>
      <p>
        UTMは、単に安い機種を選べばよいわけではありません。<br>
        利用人数や接続端末数、通信量、必要なセキュリティ機能、<br class="is-hidden_sp">
        ライセンス費用、保守・サポート内容まで含めて、<br class="is-hidden_sp">
        自社のネットワーク環境に適した機種と契約方法を選ぶことが重要です。
      </p>
    </div>
  </section>

  <div class="camera_middle bg_gray">
    <div class="container">
      <p>
        お客様の現場の課題を解決するための<br>
        <span>最適なソリューション</span>をご提供します
      </p>
    </div>
  </div>

  <section class="camera_reason sec" id="hukugouki_reason">
    <div class="container -md">
      <h2 class="single_detail_page--ttl">
        選ばれる<span>4</span>つの理由
      </h2>
      <div class="container camera_reason--inner">
        <ol>
          <li>
            <h3>最適なUTMを提案</h3>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/reason_02.png'); ?>" alt="利用状況に合った複合機提案のイメージ" width="240" height="240" loading="lazy" decoding="async">
            <p>
              UTMは、企業の規模やネットワーク環境によって適した機種が異なります。利用人数や接続端末数、通信量、必要なセキュリティ機能などを丁寧に確認し、お客様の事業内容や課題に合わせて、性能と運用時の使いやすさを考慮した最適なUTMの導入プランをご提案します。
            </p>
          </li>
          <li>
            <h3>費用と性能のバランスを重視</h3>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/reason_03.png'); ?>" alt="複合機のリース・購入相談のイメージ" width="240" height="240" loading="lazy" decoding="async">
            <p>
              UTMの導入では、本体価格だけでなく、ライセンス費用や保守費用などの継続的なコストも重要です。<br>
              必要なセキュリティ機能や通信性能を考慮し、過剰なスペックや不要な費用を抑えながら、お客様のご予算やご要望に合わせた費用対効果の高い導入プランをご提案します。
            </p>
          </li>
          <li>
            <h3>導入から運用までサポート</h3>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/reason_04.png'); ?>" alt="コスト最適化のイメージ" width="240" height="240" loading="lazy" decoding="async">
            <p>
              UTMの機種選定から設置、初期設定、導入後の運用まで一貫してサポートします。セキュリティに関する専門知識がないお客様にも分かりやすくご説明し、導入時の疑問や日々の運用上のお悩みに対応することで、安心してUTMをご利用いただける環境づくりを支援します。
            </p>
          </li>
          <li>
            <h3>愛知・岐阜・三重・静岡に対応</h3>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/reason_01.png'); ?>" alt="東海4県への複合機導入対応のイメージ" width="240" height="240" loading="lazy" decoding="async">
            <p>
              愛知・岐阜・三重・静岡の東海4県に対応し、地域に根差したサービスをご提供します。UTMの購入や導入に関するご相談から、導入後のお困りごとまで、お客様との距離の近さを活かしたきめ細かな対応で、地元中小企業のネットワークセキュリティ対策をサポートします。
            </p>
          </li>
        </ol>
      </div>
    </div>
  </section>

  <section class="utm_assignment sec" id="hukugouki_assignment">
    <div class="container -md">
      <div class="utm_assignment--lead">
        <h2 class="single_detail_page--ttl -double">
          現場の課題を解決する<br>
          <span>3</span>つの提案
        </h2>
        <p>
          UTM（統合脅威管理）は、会社の規模やネットワークの利用環境によって最適な機種が変わります。<br>
          「とにかく高機能な機種」を選ぶのではなく、接続端末数や通信量、拠点数、必要なセキュリティ機能、導入後の運用体制まで考えて選ぶことが大切です。<br>
          当社では、中小企業の現場でよくあるセキュリティ課題に合わせて、事業環境や用途に適したUTMをご提案しています。
        </p>
      </div>
      <article>
        <h3>
          SS7000Ⅲ
        </h3>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/assignment_01_utm.jpg'); ?>" alt="SS7000Ⅲ" width="600" height="400" loading="lazy" decoding="async">
        <div class="utm_assignment--inner">
          <h4>ネットワークセキュリティを強化したい企業へ</h4>
          <ul>
            <li>不正アクセスやウイルス感染のリスクを軽減したい</li>
            <li>社内ネットワークのセキュリティ対策をまとめて行いたい</li>
            <li>導入後のサポート体制も重視したい</li>
          </ul>
          <p>
            「情報漏えいを防ぎたい」「サイバー攻撃への対策を強化したい」<br>
            「でもセキュリティ管理に手間やコストをかけすぎたくない」<br>
            そのような場合には「サクサ SS7000Ⅲ」です。<br>
            <br>
            SS7000Ⅲは、不正アクセス対策、ウイルス検知、Webフィルタリング、情報漏えい対策など、
            複数のセキュリティ機能を1台に集約したUTM（統合脅威管理アプライアンス）です。<br>
            外部からのサイバー攻撃だけでなく、社内からの不正な通信やウイルスの拡散など、
            さまざまなセキュリティリスクの軽減を支援します。<br>
            PCウイルス駆除サービスやサイバー保険サービス、リモート保守サポートが標準で付帯しているため、導入後の万が一のトラブルにも備えられます。<br>
            中小企業のセキュリティ対策では、機能や性能だけでなく、導入・運用コストとサポート体制のバランスを重視することが重要です。<br>
          </p>
        </div>
      </article>
      <article>
        <h3>
          NISG 9000Std
        </h3>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/assignment_02_utm.jpg'); ?>" alt="NISG 9000Std" width="600" height="400" loading="lazy" decoding="async">
        <div class="utm_assignment--inner">
          <h4>ネットワークの安定性と管理のしやすさを重視する企業へ</h4>
          <ul>
            <li>社内ネットワークの状況を一元管理したい</li>
            <li>通信障害による業務停止のリスクを軽減したい</li>
            <li>外出先や別拠点から安全に社内ネットワークへ接続したい</li>
          </ul>
          <p>
            「ネットワークの管理を効率化したい」<br>
            「安定した通信環境を構築したい」<br>
            「セキュリティと業務効率を両立したい」<br>
            そのような場合には「Neusoft NISG 9000Std」です。<br>
            <br>
            NISG 9000Stdは、次世代ファイアウォール機能を備えた中小企業向けのUTMです。<br>
            クラウド管理プラットフォーム「nCloud」に対応しており、機器の遠隔設定やリアルタイム監視、通信ログの管理などを一元的に行うことができます。<br>
            デュアルWANポートを備えているため、異なるインターネット回線を利用した通信障害対策が可能です。<br>
            VPN機能により、外出先や別拠点から社内ネットワークへ安全に接続できる環境の構築にも対応します。<br>
            セキュリティ対策に加え、ネットワークの安定稼働や管理業務の効率化を重視する企業に適した製品です。
          </p>
        </div>
      </article>
      <article>
        <h3>
          IPB-8557
        </h3>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/assignment_03_utm.jpg'); ?>" alt="IPB-8557" width="600" height="400" loading="lazy" decoding="async">
        <div class="utm_assignment--inner">
          <h4>大切な業務データを守り、安定した事業運営を目指す企業へ</h4>
          <ul>
            <li>社内の業務データを安全に保存・共有したい</li>
            <li>機器の故障やランサムウェアによるデータ消失に備えたい</li>
            <li>重要な書類や機密情報を適切に管理したい</li>
          </ul>
          <p>
            「万が一のデータ消失に備えたい」<br>
            「社内のファイル管理を効率化したい」<br>
            「データの保存とセキュリティ対策をまとめて行いたい」<br>
            そのような場合には「ムラテック InformationGuard EX IPB-8557」です。<br>
            <br>
            IPB-8557は、ネットワークストレージ（NAS）とUTMを一体化した製品です。<br>
            3基のハードディスクに同じデータを保存するトリプルミラー方式を選択でき、機器の故障によるデータ消失リスクを軽減します。<br>
            また、自動バックアップや過去のファイルを復元できるロールバック機能を備え、誤操作やランサムウェアによる被害にも備えられます。<br>
            さらに、機密情報を保護するセキュリティーフォルダーや、見積書・請求書などの電子取引データの保存・検索機能も搭載しています。<br>
            サイバー攻撃への対策だけでなく、企業の重要な情報資産の保護、日常業務の効率化、万が一のトラブルに備えた事業継続を重視する企業に適した製品です。<br>
          </p>
        </div>
      </article>
    </div>
  </section>

  <section class="camera_introduction hukugouki_introduction utm_introduction bg_blue">
    <div class="camera_introduction--inner hukugouki_introduction--inner utm_introduction--inner">
      <h2>最適なUTMは環境や利用状況によって変わります</h2>
      <p>
        UTM選びで大切なのは、高性能な機種や多機能な機種をそのまま選ぶことではありません。<br>
        ネットワークに接続する端末数、インターネット回線の通信速度、取り扱う情報の重要性、現在のセキュリティ対策によって、最適な機種は変わります。<br>
        当社では、愛知県・岐阜県・三重県・静岡県の中小企業様向けに、UTMの新規導入・買い替え・リース・購入・セキュリティ環境の見直しに関するご相談に対応しています。<br>
        現在のネットワーク環境や業務上の課題をお聞きしたうえで、必要なセキュリティ性能と導入・運用コストのバランスを考慮し、お客様の事業規模や利用環境に適したUTMをご提案します。
      </p>
    </div>
  </section>

  <section class="camera_construction sec" id="hukugouki_construction">
    <div class="container -md">
      <h2>UTMの導入事例</h2>
      <p>
        UTMの新規導入・入れ替え・リース・コスト見直しのご相談に対応しています。<br>
        事務所の規模、ネットワークの接続端末数、通信環境、必要なセキュリティ機能、保守条件などを確認したうえで、<br class="is-hidden_sp">
        お客様の業務環境に適したUTMをご提案しています。
      </p>
      <article>
        <h3>不動産会社にUTMを導入し、顧客情報の保護を強化</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>愛知県名古屋市 不動産会社様</dt>
            <dd>
              不動産会社のお客様では、顧客の個人情報や契約書、物件情報などを日常的に取り扱っており、メールやインターネットを経由したウイルス感染、情報漏えいへの対策が課題でした。既存のネット
              ワーク環境や接続端末数、業務システムの利用状況を確認したうえで、社内ネットワークを総合的に保護するUTMをご提案。導入後は、不審な通信や危険なWebサイトへのアクセスを制御できる環境が整い、顧客情報や契約データを取り扱う業務のセキュリティ強化につながりました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_01_utm.jpg'); ?>" alt="名古屋市の自動車部品工場に導入したA3カラー複合機" width="500" height="350" loading="lazy" decoding="async">
        </div>
      </article>
      <article>
        <h3>法律事務所にUTMを導入し、セキュリティ管理を効率化</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>岐阜県岐阜市　法律事務所様</dt>
            <dd>
              法律事務所のお客様では、依頼者の個人情報や契約書、案件に関する機密資料を取り扱う一方、専任のIT担当者がおらず、日常的なセキュリティ管理に負担を感じていました。
              既存のネットワーク環境と運用体制を確認したうえで、複数のセキュリティ機能をまとめて管理できるUTMをご提案。導入後は、ネットワーク側のセキュリティ対策を一元化できるようになり、管理の負担を抑えながら本来の業務に集中できる環境が整いました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_02_utm.jpg'); ?>" alt="岐阜市の税理士事務所で複合機コストを見直した事例" width="500" height="350" loading="lazy" decoding="async">
        </div>
      </article>
      <article>
        <h3>卸売会社の事務所にUTMを導入し、業務停止リスクを軽減</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>三重県津市　卸売業様</dt>
            <dd>
              卸売業のお客様では、商品の受発注や在庫管理、取引先との連絡など、多くの業務をインターネットや業務システムに依存しており、ウイルス感染による業務停止が懸念されていました。
              ネットワークの接続端末数や業務システムの利用状況、必要な通信性能を確認したうえで、業務環境に適したUTMをご提案。導入後は、ネットワークを経由する脅威への対策が強化され、安定した事業運営を支えるセキュリティ環境が整いました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_03_utm.jpg'); ?>" alt="四日市市の建設会社に導入した図面対応A3複合機" width="500" height="350" loading="lazy" decoding="async">
        </div>
      </article>
      <article>
        <h3>静岡県静岡市　建設会社様</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>静岡県浜松市　店舗運営会社様</dt>
            <dd>
              建設会社のお客様では、本社や営業所、現場事務所など複数の拠点で業務を行っており、工事関連書類や見積書、工程表などを安全に共有するための通信環境の整備が課題でした。
              各拠点のネットワーク構成や通信状況を確認したうえで、VPN機能を備えたUTMをご提案。
              導入後は、拠点間で暗号化された通信を利用できる環境が整い、セキュリティ対策と情報共有の効率化を両立できるようになりました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_04_utm.jpg'); ?>" alt="浜松市の店舗兼事務所に導入した省スペース型複合機" width="500" height="350" loading="lazy" decoding="async">
        </div>
      </article>
    </div>
  </section>

  <section class="camera_flow bg_gray sec" id="hukugouki_flow">
    <div class="container -md">
      <h2>お問い合わせからUTM導入までの流れ</h2>
      <p>
        現在のネットワーク環境やセキュリティ対策の状況を確認し、<br class="is-hidden_sp">
        お客様の業務環境に適したUTMをご提案します。<br>
        機種の選定から設置・初期設定、導入後のサポートまで対応します。
      </p>
      <article>
        <p class="camera_flow--step">
          <span>STEP</span>
          01
        </p>
        <div class="camera_flow--inner">
          <h3>お問い合わせ・ご相談（無料）</h3>
          <p>
            まずは、お問い合わせフォームまたはお電話よりご相談ください。<br>
            「新しくUTMを導入したい」「UTMを入れ替えたい」「どの機種を選べばよいかわからない」など、検討段階でのご相談も可能です。
            UTMの購入・導入・入れ替えに関するご相談を承っています。
          </p>
        </div>
      </article>
      <article>
        <p class="camera_flow--step">
          <span>STEP</span>
          02
        </p>
        <div class="camera_flow--inner">
          <h3>ヒアリング・機種選定</h3>
          <p>
            現在のネットワーク構成、接続端末数、インターネット回線の通信速度、既存のセキュリティ対策、VPNの利用状況などを確認します。<br>
            そのうえで、必要以上に高性能な機種を選ばないよう、業務内容や事業規模に合ったUTMをご提案します。<br>
            基本的なセキュリティ対策を重視した機種、複数拠点間の通信に適した機種、データ保護・バックアップ機能を備えた機種など、利用環境に合わせて候補を整理します。
          </p>
        </div>
      </article>
      <article>
        <p class="camera_flow--step">
          <span>STEP</span>
          03
        </p>
        <div class="camera_flow--inner">
          <h3>機種のご提案・お見積もり</h3>
          <p>
            ヒアリング内容をもとに、機種構成・リース料金・購入費用・設置設定費用・保守内容などを含めたお見積もりをご案内します。<br>
            月額費用だけでなく、セキュリティライセンスの契約期間や更新費用、保守・サポート条件も含めて確認できるため、導入後の運用コストを把握しやすくなります。<br>
            内容にご納得いただいたうえで、リース契約または購入手続きを進めます。
          </p>
        </div>
      </article>
      <article>
        <p class="camera_flow--step">
          <span>STEP</span>
          04
        </p>
        <div class="camera_flow--inner">
          <h3>ご契約～設置・初期設定</h3>
          <p>
            ご契約後、設置日程を調整し、UTMの設置・導入作業を行います。<br>
            既存のネットワーク環境への接続、ファイアウォール設定、セキュリティ設定、必要に応じたVPN設定など、運用開始に必要な初期設定まで対応します。<br>
            設置後は、インターネット接続や業務システムの通信状況を確認し、基本的な操作方法や運用上の注意点をご案内します。<br>
            日常業務への影響をできる限り抑え、スムーズに運用を開始できるようサポートします。
          </p>
        </div>
      </article>
    </div>
  </section>

  <section class="camera_qa sec" id="hukugouki_qa">
    <div class="container -md">
      <h2>よくある質問</h2>
      <p>
        お問い合わせ前に気になる点を、まとめてお答えします。<br>
        ご不明な点は、お気軽にお問い合わせください。
      </p>
      <dl>
        <?php foreach ($faq_items as $faq_item) : ?>
          <dt><?php echo esc_html($faq_item['question']); ?></dt>
          <dd><?php echo esc_html($faq_item['answer']); ?></dd>
        <?php endforeach; ?>
      </dl>
    </div>
  </section>

  <section class="camera_area bg_skyblue sec" id="hukugouki_area">
    <div class="container -md">
      <h2>
        <span>愛知県・岐阜県・三重県・静岡県</span>
        へ迅速に対応します
      </h2>
      <p>
        当社では、愛知県・岐阜県・三重県・静岡県の中小企業様を中心に、<br class="is-hidden_sp">
        UTMの新規導入・入れ替え・リース・購入・セキュリティ環境の見直しに関するご相談に対応しています。<br>
        対応エリア内であれば、ネットワーク環境の確認から機種選定、お見積もり、<br class="is-hidden_sp">
        設置・初期設定、動作確認まで一貫して対応します。
      </p>
      <article>
        <span>愛知県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_01_utm.jpg'); ?>" alt="愛知県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          名古屋市をはじめ、豊田市、岡崎市、一宮市、豊橋市、春日井市など、<br class="is-hidden_sp">
          事務所・店舗・工場・士業事務所など幅広い業種でご相談いただけます。<br>
          不動産会社や建設会社、卸売業、医療・福祉施設など、<br class="is-hidden_sp">
          顧客情報や機密データを取り扱う企業様には、<br class="is-hidden_sp">
          業務環境やセキュリティ上の課題に合わせたUTMをご提案します。<br>
          ネットワークの接続端末数、通信速度、拠点数、<br class="is-hidden_sp">
          既存のセキュリティ対策や運用コストなどを確認したうえで、<br class="is-hidden_sp">
          必要なセキュリティ性能と費用のバランスを考慮した導入プランをご案内します。
        </p>
      </article>
      <article>
        <span>岐阜県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_02_utm.jpg'); ?>" alt="岐阜県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          岐阜市、大垣市、各務原市、多治見市、可児市など、<br class="is-hidden_sp">
          事務所・工場・士業事務所・店舗などのネットワーク環境に合わせてご提案します。<br>
          <br>
          ・現在のセキュリティ対策で十分なのかわからない<br>
          ・自社にUTMが必要か判断したい<br>
          ・既存のUTMの入れ替えや運用コストを見直したい<br>
          <br>
          といった段階でもご相談可能です。<br>
          接続端末数や通信環境、業務システムの利用状況、既存のセキュリティ対策を確認し、<br class="is-hidden_sp">
          事業規模や業務内容に合ったUTM選びをサポートします。
        </p>
      </article>
      <article>
        <span>三重県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_03_utm.jpg'); ?>" alt="三重県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          津市、四日市市、鈴鹿市、桑名市、松阪市など、<br class="is-hidden_sp">
          建設会社、製造業、店舗、事務所など、<br class="is-hidden_sp">
          業種やネットワーク環境に合わせたご提案が可能です。
          複数の営業所や現場事務所を持つ企業様にはVPN機能を備えたUTMを、<br class="is-hidden_sp">
          重要な業務データを取り扱う企業様には<br class="is-hidden_sp">
          データ保護やバックアップ機能を備えた機種をご提案します。<br>
          導入前に、月額費用・ライセンス契約期間・<br class="is-hidden_sp">
          保守内容・ネットワーク構成を整理し、<br class="is-hidden_sp">
          必要なセキュリティ性能と運用コストのバランスを考慮した<br class="is-hidden_sp">
          UTMの導入をサポートします。
        </p>
      </article>
      <article>
        <span>静岡県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_04_utm.jpg'); ?>" alt="静岡県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          静岡市、浜松市、沼津市、富士市、磐田市など、<br class="is-hidden_sp">
          事務所・店舗・工場・営業所など、<br class="is-hidden_sp">
          さまざまなネットワーク環境に合わせてご案内します。<br>
          新規開設の事務所や、既存のUTMの入れ替え、<br class="is-hidden_sp">
          セキュリティ対策や運用コストを見直したい企業様にも対応可能です。<br>
          接続端末数、インターネット回線の通信速度、<br class="is-hidden_sp">
          拠点間の通信環境、必要なセキュリティ機能などを確認し、<br class="is-hidden_sp">
          自社に合ったUTMの機種選定からお見積もりまでサポートします。
        </p>
      </article>
    </div>
  </section>

</main>

<?php get_footer(); ?>