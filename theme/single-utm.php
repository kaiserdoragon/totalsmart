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
    'question' => '複合機とコピー機の違いは何ですか？',
    'answer'   => 'コピー機は主に紙の原稿を複写する機器ですが、複合機はコピーに加えて、プリント、スキャン、FAXなど複数の機能を1台で利用できるオフィス機器です。中小企業では、見積書・請求書・契約書・図面・社内資料などを扱う機会が多いため、コピーだけでなく印刷やスキャンまでまとめて使える複合機が選ばれるケースが多くあります。',
  ],
  [
    'question' => '複合機とプリンターの違いは何ですか？',
    'answer'   => 'プリンターは、パソコンやスマートフォンからデータを印刷することが主な役割です。一方、複合機は印刷だけでなく、コピー、スキャン、FAX、A3印刷、ネットワーク共有など、法人利用に必要な機能をまとめて使える点が特徴です。印刷枚数が多い会社や、複数人で共有して使う事務所では、家庭用・小型プリンターよりも複合機の方が業務に合う場合があります。',
  ],
  [
    'question' => '複合機は購入とリースのどちらがよいですか？',
    'answer'   => '購入は初期費用が必要ですが、機器を所有でき、長く使うほど総支払額を抑えやすい方法です。リースは初期費用を抑えて月額費用を平準化しやすい一方、原則として契約途中で解約できません。機種、本体構成、契約期間、カウンター料金、保守内容を含めた総コストで比較することが大切です。',
  ],
  [
    'question' => '卓上複合機と床置き複合機の違いは何ですか？',
    'answer'   => '卓上複合機は、設置スペースを抑えやすく、A4中心の業務や小規模オフィスに向いています。床置き複合機は、A3対応、大容量給紙、印刷速度、複数人での共有利用などに強く、事務所全体で使う場合に向いています。A3を使うか、月間印刷枚数がどの程度あるか、設置スペースに余裕があるかによって選び方が変わります。',
  ],
  [
    'question' => '複合機の設置や初期設定も相談できますか？',
    'answer'   => 'はい、複合機の搬入・設置・初期設定までご相談いただけます。設置場所の確認、ネットワーク接続、プリンター設定、スキャン設定など、業務で使い始めるために必要な内容を確認しながら進めます。対応内容は機種や契約条件によって異なるため、事前にお見積もり時にご案内します。',
  ],
  [
    'question' => '保守や故障時の対応もありますか？',
    'answer'   => '複合機は導入後の保守内容も重要です。トナー、部品交換、故障時の対応、メンテナンス範囲などは契約内容によって異なります。導入前に保守条件を確認することで、運用開始後のトラブルや想定外の費用を防ぎやすくなります。',
  ],
  [
    'question' => 'まだ導入するか決まっていなくても相談できますか？',
    'answer'   => 'はい、検討段階でもご相談いただけます。「複合機が必要か判断したい」「リース料金の目安を知りたい」「今の費用が高いのか確認したい」「A3対応機と卓上型で迷っている」といった段階でも問題ありません。現在の状況をお聞きしたうえで、無理のない導入方法をご案内します。',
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
        <li>を効セキュリティに詳しい人材がいなくて、<span>導入後の運用が不安</span></li>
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
          複合機は、会社の規模や使い方によって最適な機種が変わります。<br>
          「とにかく高機能な機種」を選ぶのではなく、印刷枚数、A3利用の有無、設置スペース、<br class="is-hidden_sp">
          スキャン・FAXの利用頻度まで考えて選ぶことが大切です。<br>
          当社では、中小企業の現場でよくある課題に合わせて、<br class="is-hidden_sp">
          用途に合った複合機をご提案しています。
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
      <h2>複合機の導入事例</h2>
      <p>
        複合機の新規導入・入れ替え・リース・コスト見直しのご相談に対応しています。<br>
        事務所の規模、印刷枚数、A3利用の有無、設置スペース、保守条件などを確認したうえで、<br class="is-hidden_sp">
        現場に合った複合機をご提案しています。
      </p>
      <article>
        <h3>製造業の事務所にA3カラー複合機を導入</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>愛知県名古屋市 自動車部品工場様</dt>
            <dd>
              自動車部品工場のお客様では、見積書・納品書・図面・検査書類など、
              日常的に紙資料を扱う場面が多く、既存のプリンターではA3資料の
              印刷やスキャンに対応しづらいことが課題でした。<br>
              月間の印刷枚数やA3利用の頻度、設置スペースを確認したうえで、
              A3対応のカラー複合機をご提案。<br>
              導入後は、コピー・プリント・スキャンを1台に集約でき、
              図面や社内資料の出力、書類共有がスムーズになりました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_01_hukugouki.jpg'); ?>" alt="名古屋市の自動車部品工場に導入したA3カラー複合機" width="500" height="348" loading="lazy" decoding="async">
        </div>
      </article>
      <article>
        <h3>士業事務所の複合機コストを見直し</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>岐阜県岐阜市　税理士事務所様</dt>
            <dd>
              顧問先の資料、申告書類、契約書、控え書類などの印刷・コピーが
              日常的に発生していましたが、現在利用している複合機の
              月額リース料やカウンター料金が適正なのか判断しづらい状況でした。<br>
              印刷枚数、カラー利用の頻度、A3利用の有無、保守内容を
              確認したうえで、業務量に合った複合機プランをご提案。<br>
              導入後は、必要な機能を確保しながら、毎月の費用構造を見直す
              ことができました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_02_hukugouki.jpg'); ?>" alt="岐阜市の税理士事務所で複合機コストを見直した事例" width="500" height="348" loading="lazy" decoding="async">
        </div>
      </article>
      <article>
        <h3>建設業の事務所に図面対応のA3複合機を導入</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>三重県四日市市　建設会社様</dt>
            <dd>
              見積書・請求書・工程表・図面などを印刷する機会が多く、
              A3対応の複合機が必要でした。一方で、事務所スペースには限りが
              あり、設置場所や使いやすさも考慮する必要がありました。<br>
              業務内容、A3利用の頻度、図面出力の有無、設置スペースを確認し、
              日常業務で使いやすいA3カラー複合機をご提案。<br>
              導入後は、書類作成から図面の印刷・スキャンまでを社内で
              対応しやすくなり、事務作業の効率化につながりました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_03_hukugouki.jpg'); ?>" alt="四日市市の建設会社に導入した図面対応A3複合機" width="500" height="348" loading="lazy" decoding="async">
        </div>
      </article>
      <article>
        <h3>店舗兼事務所に省スペース型の複合機を導入</h3>
        <div class="camera_construction--inner">
          <dl>
            <dt>静岡県浜松市　店舗運営会社様</dt>
            <dd>
              請求書・納品書・販促資料・社内資料などの印刷は必要でしたが、
              A3印刷の頻度は少なく、床置きの大型複合機を導入すべきか
              迷われていました。設置スペース、月間印刷枚数、A3利用の有無、
              スキャン利用の頻度を確認したうえで、過剰なスペックにならない
              省スペース型の複合機をご提案。<br>
              導入後は、日常的な印刷・コピー・スキャン業務を無理なく
              行えるようになり、店舗兼事務所の限られたスペースでも使いやすい環境を整えることができました。
            </dd>
          </dl>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/construction_04_hukugouki.jpg'); ?>" alt="浜松市の店舗兼事務所に導入した省スペース型複合機" width="500" height="348" loading="lazy" decoding="async">
        </div>
      </article>
    </div>
  </section>

  <section class="camera_flow bg_gray sec" id="hukugouki_flow">
    <div class="container -md">
      <h2>お問い合わせから複合機導入までの流れ</h2>
      <p>
        複合機の新規導入・入れ替え・コスト見直しまで、専門知識がない方にもわかりやすくご案内します。<br>
        現在の利用状況やご希望を確認したうえで、<br class="is-hidden_sp">
        機種選定からお見積もり、設置・初期設定までスムーズに対応します。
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
            「新しく複合機を導入したい」「今のリース料金を見直したい」「どの機種を選べばよいかわからない」など、検討段階でのご相談も可能です。<br>
            複合機の購入・リース・入れ替えに関するご相談を承っています。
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
            現在の印刷枚数、A3利用の有無、カラー印刷の頻度、設置スペース、FAX・スキャンの利用状況などを確認します。<br>
            そのうえで、必要以上に高い機種を選ばないよう、業務内容に合った複合機をご提案します。<br>
            A3対応の床置き複合機、省スペース型の卓上複合機、コスト重視のリースプランなど、利用環境に合わせて候補を整理します。
          </p>
        </div>
      </article>
      <article>
        <p class="camera_flow--step">
          <span>STEP</span>
          03
        </p>
        <div class="camera_flow--inner">
          <h3>お見積もり・ご契約</h3>
          <p>
            ヒアリング内容をもとに、機種構成・リース料金・購入費用・保守内容などを含めたお見積もりをご案内します。月額費用だけでなく、カウンター料金や保守条件も含めて確認できるため、導入後の費用感を把握しやすくなります。内容にご納得いただいたうえで、リース契約または購入手続きを進めます。
          </p>
        </div>
      </article>
      <article>
        <p class="camera_flow--step">
          <span>STEP</span>
          04
        </p>
        <div class="camera_flow--inner">
          <h3>搬入・設置・初期設定</h3>
          <p>
            ご契約後、設置日程を調整し、複合機の搬入・設置を行います。<br>
            設置場所の確認、ネットワーク接続、プリンター設定、スキャン設定など、業務で使い始めるために必要な初期設定まで対応します。<br>
            設置後は、基本的な使い方や注意点をご案内し、スムーズに運用を開始できるようサポートします。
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
        東海エリアに密着した法人向け複合機の導入・入れ替え支援会社として、<br>
        愛知県・岐阜県・三重県・静岡県で機種選定、見積もり、設置・初期設定、導入後の保守相談まで対応しています。
      </p>
      <article>
        <span>愛知県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_01_hukugouki.jpg'); ?>" alt="愛知県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          名古屋市をはじめ、豊田市、岡崎市、一宮市、豊橋市、春日井市など、<br class="is-hidden_sp">
          事務所・店舗・工場・士業事務所など幅広い業種でご相談いただけます。<br>
          製造業や自動車関連企業、営業所、店舗運営会社など、<br class="is-hidden_sp">
          紙資料やA3書類を扱う機会が多い企業様には、<br class="is-hidden_sp">
          利用状況に合わせたA3対応複合機をご提案可能です。<br>
          月間印刷枚数、カラー印刷の頻度、設置スペース、<br class="is-hidden_sp">
          現在のリース料金などを確認したうえで、<br class="is-hidden_sp">
          必要以上に高い機種を選ばない導入プランをご案内します。
        </p>
      </article>
      <article>
        <span>岐阜県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_02_hukugouki.jpg'); ?>" alt="岐阜県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          岐阜市、大垣市、各務原市、多治見市、可児市など、<br class="is-hidden_sp">
          事務所・工場・士業事務所・店舗などの利用環境に合わせてご提案します。<br>
          「今の複合機コストが適正かわからない」「A3対応機が必要か判断したい」<br class="is-hidden_sp">
          「リースと購入のどちらがよいか知りたい」といった段階でもご相談可能です。<br>
          印刷枚数や利用人数、スキャン・FAXの使用状況を確認し、<br class="is-hidden_sp">
          業務に合った複合機選びをサポートします。
        </p>
      </article>
      <article>
        <span>三重県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_03_hukugouki.jpg'); ?>" alt="三重県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          津市、四日市市、鈴鹿市、桑名市、松阪市など、<br class="is-hidden_sp">
          建設会社、製造業、店舗、事務所など、業種や設置環境に合わせたご提案が可能です。<br>
          図面や資料の印刷が多い企業様にはA3対応複合機を、<br class="is-hidden_sp">
          A4中心で設置スペースを抑えたい企業様には省スペース型の複合機をご提案します。<br>
          導入前に、月額費用・カウンター料金・保守内容・設置場所を整理し、<br class="is-hidden_sp">
          無理のない複合機導入をサポートします。
        </p>
      </article>
      <article>
        <span>静岡県</span>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/service/area_04_hukugouki.jpg'); ?>" alt="静岡県の対応エリアイメージ" width="600" height="360" loading="lazy" decoding="async">
        <p>
          静岡市、浜松市、沼津市、富士市、磐田市など、<br class="is-hidden_sp">
          事務所・店舗・工場・営業所など、さまざまな利用環境に合わせてご案内します。<br>
          新規開設の事務所や、現在利用中の複合機の費用を見直したい企業様にも対応可能です。
          A3利用の有無、月間印刷枚数、カラー印刷の頻度、設置スペースなどを確認し、<br class="is-hidden_sp">
          自社に合った複合機の機種選定からお見積もりまでサポートします。
        </p>
      </article>
    </div>
  </section>

</main>

<?php get_footer(); ?>