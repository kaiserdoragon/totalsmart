# totalsmart 機能別索引・依存関係

作成日：2026-12-04  
更新版：v1.1（計画11分類の基本調査と WPCS 改善後の回帰確認を反映。追加検証は未完了）  
対象ブランチ：`feature/dev_ishii`  
初版のコード確認基準：`474125e71b277d111b625693907148148b9f081e`
FORM-01 / SIM-01 / ADDRESS-01 / EDITOR-01 のコード確認基準：`2c3fae482cc28aad8bef39537713a37318b9a94d`（前基準から索引追加のみ。テーマコードに差分なし）
WPCS 改善後の差分確認基準：`18d4aae6ceff0245979cd62dbf79a23e11272f72`（回帰確認と未確認条件は第14章。全索引の再調査ではない）

## 1. 目的と使い方

機能を変更するときに、画面・処理の入口から、テンプレート、関数、フック、設定、配信用ファイル、影響範囲を特定するための索引です。README は開発環境と日常作業の手順、本文書は機能ごとのコード調査・回帰確認に使用します。

1. 変更対象の機能 ID を選ぶ。
2. 関連ファイル・関数名・フック名を VS Code で検索する。
3. WordPress 側の登録内容・稼働コード・依存設定を確認する。
4. 修正の影響範囲を決め、必要な検査・生成・テスト反映を行う。
5. 同じ条件で動作を確認し、結果と確認したコミットを記録する。

行番号は初版の確認コミットでの位置です。更新後は関数名・識別子を優先して検索します。コード上の確認と実機確認は別の記録とし、Git のコミットとテストサーバーの全稼働コードが一致するとは仮定しません。

認証情報、実際の接続先、顧客データ、設定ファイル全文、生のログは記録しません。データ登録・メール送信・外部 API を伴う試験は、対象ごとの分離・隔離確認後に実施します。

## 2. 機能一覧

| ID | 機能 | 状態 |
|---|---|---|
| FAQ-01 | よくある質問の一覧・リアルタイム検索 | コード調査・基本動作4項目確認済み |
| COMMON-01 | 共通ヘッダー・フッター・ナビゲーション・パンくず | コード調査・基本動作9項目確認済み |
| ASSET-01 | CSS・JavaScript の読み込み条件 | コード調査・主要アセットの読み込み4項目確認済み |
| INFO-01 | お役立ち情報・分類・関連記事 | コード調査・基本動作6項目確認済み |
| SERVICE-01 | サービス一覧・詳細・並び順 | コード調査・基本動作6項目確認済み（ユーザー報告） |
| SEO-01 | タイトル・SEOメタ・OGP・構造化データ | コード調査・代表6ページのタグ出力件数確認済み（ユーザー報告）。JSON文法・保存・意味検証は未実施 |
| LP-01 | LP・完了ページ | コード調査・LP本体の表示6項目確認済み（ユーザーのチェック欄6/6）。送信・完了ページは環境分離確認まで保留 |
| FORM-01 | 問い合わせ・採用・フォーム完了処理 | コード調査・基本表示6項目確認済み（ユーザー報告）。送信・確認/完了遷移・通知・計測は保留 |
| SIM-01 | 業務用エアコンの費用シミュレーション | コード調査・基本動作7項目確認済み（ユーザー報告）。算定基準・全入力条件は未検証 |
| ADDRESS-01 | 郵便番号からの住所入力 | コード調査・基本動作7項目確認済み（ユーザー報告）。異常系・データ更新は未検証 |
| EDITOR-01 | 管理画面・投稿編集・ブロック | コード調査・基本表示6項目確認済み（ユーザー報告）。保存・権限・独自ブロックの保存出力は未検証 |

当初計画した11分類すべてが基本確認段階に到達しました。基本確認の報告項目数は67（4+9+4+6+6+6+6+6+7+7+6）。SEO-01 は代表6ページの件数・存在確認、LP-01 はチェック欄6/6、その他もユーザー報告等に基づきます。独立したテストケース67件の合格や全機能の網羅、全条件の動作保証を意味しません。各分類の未確認事項と保留条件を参照してください。

## 3. FAQ-01：よくある質問の一覧・リアルタイム検索

### 3.1 機能の概要

FAQ の一覧・カテゴリー一覧を表示し、検索語の入力に応じて AJAX で公開済みの FAQ を検索して一覧を更新します。検索語を消すと初期表示へ戻ります。

### 3.2 コードの入口と依存関係

| 役割 | ファイル（リポジトリルートからの相対パス） | 識別子・確認箇所 |
|---|---|---|
| FAQ 一覧 | [`theme/archive-question.php`](../theme/archive-question.php) | `question_cat`、検索欄 `js-question-search`、結果一覧 `js-question-results`、`wp_pagination()`（155〜188行付近） |
| FAQ カテゴリー | [`theme/taxonomy-question_cat.php`](../theme/taxonomy-question_cat.php) | `archive-question.php` を読み込む（6行付近） |
| FAQ 詳細 | [`theme/single.php`](../theme/single.php) | `$is_question`、`categories_label()`（詳細側の確認先） |
| 検索スクリプト読み込み | [`theme/functions.php`](../theme/functions.php) | `wp_enqueue_scripts`、`question-live-search`、`QuestionSearch`（1415〜1446行付近） |
| AJAX 受付と検索 | [`theme/functions.php`](../theme/functions.php) | `question_live_search()`（1450〜1523行付近） |
| 一覧の件数 | [`theme/functions.php`](../theme/functions.php) | `my_customize_query_total_posts()`（1065行付近）、`pre_get_posts` |
| 分類ラベル（詳細等） | [`theme/functions.php`](../theme/functions.php) | `categories_label()`（1086行付近） |
| 検索 JS 原本 | [`theme/js/_question-live-search.js`](../theme/js/_question-live-search.js) | `request()`、`debounce()`、入力イベント |
| 検索 JS 配信用 | [`theme/js/question-live-search.js`](../theme/js/question-live-search.js) | 実際の enqueue 対象。原本変更後に再生成 |
| 一覧用 SCSS | [`theme/scss/pages/_archive.scss`](../theme/scss/pages/_archive.scss) | `.question-search`、一覧関連スタイル |
| CSS の生成入口 | [`theme/scss/style.scss`](../theme/scss/style.scss) | `@use "pages/archive"` |
| 配信用 CSS | [`theme/css/style.css`](../theme/css/style.css) | 通常ページ用 CSS。読み込み条件は `functions.php` の CSS enqueue 処理 |
| 共通パンくず | [`theme/include/common-breadcrumb.php`](../theme/include/common-breadcrumb.php) | `bcn_display_list()` が存在する場合に呼び出す |

### 3.3 処理経路

```text
FAQ 一覧 / question_cat の分類一覧
  -> archive-question.php
  -> 検索入力欄・初期結果一覧・ページネーション
  -> functions.php の enqueue と wp_localize_script
  -> QuestionSearch を使用する js/question-live-search.js
  -> WordPress admin-ajax.php（POST）
  -> wp_ajax_question_live_search / wp_ajax_nopriv_question_live_search
  -> question_live_search()
  -> nonce 検証・検索語と分類の取得・WP_Query
  -> 公開済み question 投稿の結果 HTML（最大30件）
  -> JSON 応答を受け、画面の結果一覧を更新
```

| 設定・条件 | コード上の内容 |
|---|---|
| 投稿タイプ | `question` |
| タクソノミー | `question_cat` |
| 通常一覧 | 対象のメインクエリの表示件数を9件に設定 |
| スクリプトの読み込み | FAQ 投稿タイプアーカイブ、`question_cat`、`question` 固定ページを条件に読み込む |
| 検索対象 | 公開済み FAQ。分類が指定されていればその分類で検索 |
| 最小入力文字数 | `QuestionSearch.minLen` は1（前後の空白を除いた文字列） |
| 入力処理 | 150ms の debounce、日本語 IME の変換中は検索を抑制 |
| 検索結果の件数 | PHP 側は最大30件 |
| キャッシュ | この処理ではブラウザ内 Map を使用。PHP の当該ハンドラーは検索語ごとの transient を保存しない |
| 検索語を消した場合 | JS が保存した初期 HTML へ戻し、ページネーションを表示 |
| 外部依存 | WordPress の投稿・分類・AJAX 機能。パンくずは Breadcrumb NavXT の関数が存在する場合に利用 |

`question` と `question_cat` の実際の登録元、登録内容、WordPress 管理画面の設定、実機でのプラグインの有効状態は未確認です。コードから使用されている識別子を確認したもので、特定のプラグインが必須であることを確定したわけではありません。

### 3.4 変更時の影響範囲

- FAQ 一覧・カテゴリー一覧・検索結果・ページネーション・FAQ 詳細への遷移。
- `functions.php` の共通クエリや共通ラベルの変更は、FAQ 以外の投稿一覧や詳細にも影響する可能性があるため、変更前に使用箇所を確認する。
- JS 原本を変更した場合は、README の JS 生成手順に従い配信用 `question-live-search.js` を再生成し、実際の読み込み先を確認する。
- SCSS を変更した場合は、README の Sass 生成手順に従って通常ページ用 CSS を再生成する。共通の一覧スタイルに影響するため、FAQ 以外の一覧も確認する。
- PHP を変更した場合は `composer check` と `composer wpcs:new` を実行し、既存指摘と新規・要確認指摘を区別する。
- テストサイトの操作時は、必要に応じてブラウザの開発者ツールと構築済みの非公開デバッグログを利用する。調査用プラグインを常時追加しない。

### 3.5 基本動作の確認記録

確認日：2026-12-04。確認者：開発者（実機報告）。確認環境：テストサイト。コードの読み取り基準は初版記載のコミットです。実際のサーバー上の全ファイルがそのコミットと同一であることは未確認です。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| FAQ-01-T01 | 通常の FAQ 一覧が表示される | 合格 |
| FAQ-01-T02 | 検索語を入力すると結果が切り替わる | 合格 |
| FAQ-01-T03 | 検索語を消すと元の一覧へ戻る | 合格 |
| FAQ-01-T04 | カテゴリーによる絞り込みが動作する | 合格 |

今回の確認は閲覧・検索のみであり、投稿の作成・更新やプラグインの追加は行っていません。

### 3.6 追加の確認候補（未実施）

| テスト ID | 確認内容 |
|---|---|
| FAQ-01-T05 | 該当なしの検索語で、適切な案内が表示される |
| FAQ-01-T06 | 検索中のページネーション非表示と、検索解除後の再表示 |
| FAQ-01-T07 | 日本語 IME の変換・確定時に検索が正常に動作する |
| FAQ-01-T08 | 検索語の高速変更、検索中の消去、キャッシュ済み検索への切替で古い応答が結果を上書きしない |
| FAQ-01-T09 | カテゴリーを選択した状態の検索結果が、そのカテゴリー内に限定される |
| FAQ-01-T10 | 未ログイン時の検索・関連リンク・ブラウザのコンソール・ネットワーク・PHPログを確認する |
| FAQ-01-T11 | FAQ 詳細へのリンク、カテゴリーラベル、パンくずの表示を確認する |

`request()` には初期表示への復帰やキャッシュ利用時に早期 return する経路があり、通信中のリクエストとの競合については追加の動作確認候補とします。障害が確認されたという意味ではありません。

### 3.7 現時点の判定

FAQ 一覧とリアルタイム検索の基本操作4項目は実機報告により合格。基本的なコードの対応関係を確認済みです。追加条件・異常系・PHPログ・コンソール・設定の登録元は未確認です。機能全体の品質、安全性、全条件の回帰テスト合格は保証していません。

## 4. COMMON-01：共通ヘッダー・フッター・ナビゲーション・パンくず

### 4.1 機能の概要

通常ページの共通ナビゲーション、サービス専用ヘッダー、共通フッター、固定問い合わせボタン、パンくずを管理します。LP は独自の HTML 構成とアセットを持つため、LP-01 と ASSET-01 で別途扱います。

### 4.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| 通常ヘッダー | [`theme/header.php`](../theme/header.php) | `wp_head()`、`wp_body_open()`、`js-gnav_btn`、`js-gnav`。ナビゲーションはテンプレート内のリンクで構成（151〜201行付近） |
| サービス専用ヘッダー | [`theme/header-service.php`](../theme/header-service.php) | `$service_nav_map`、`$service_nav_key`、`$render_service_nav`、`service_nav`、`service_nav_btn`（81〜201行付近） |
| 通常ページの呼び出し例 | [`theme/front-page.php`](../theme/front-page.php)、[`theme/single-service.php`](../theme/single-service.php) | `get_header()`、`get_footer()` |
| サービス専用ヘッダーの呼び出し | [`theme/single-camera.php`](../theme/single-camera.php)、[`theme/single-aircon.php`](../theme/single-aircon.php)、[`theme/single-airconchange.php`](../theme/single-airconchange.php)、[`theme/single-hukugouki.php`](../theme/single-hukugouki.php)、[`theme/single-utm.php`](../theme/single-utm.php) | `get_header('service')`、`get_footer()` |
| 共通フッター | [`theme/footer.php`](../theme/footer.php) | `js_fixed-btn`、`.footer`、`wp_footer()`（1〜65行付近） |
| メニュー登録・出力用関数 | [`theme/functions.php`](../theme/functions.php) | `ts_theme_setup()`、`register_nav_menus()`、`add_globalmenu()`、`wp_nav_menu()`（126〜148、900〜916行付近） |
| パンくず出力 | [`theme/include/common-breadcrumb.php`](../theme/include/common-breadcrumb.php) | `function_exists('bcn_display_list')`、`bcn_display_list()` |
| パンくずの調整 | [`theme/functions.php`](../theme/functions.php) | `bcn_after_fill`、`foo_pop()`、`my_static_breadcrumb_adder()`（976〜1059行付近） |
| JS 原本 | [`theme/js/_scripts.js`](../theme/js/_scripts.js) | `js-gnav_btn`、`servicegnav()`、`getScrollHeaderHeight()`、`js_fixed-btn`（1〜183行付近） |
| JS 配信用 | [`theme/js/scripts.js`](../theme/js/scripts.js) | 通常ページ用 `mainscripts` の読み込み先 |
| 共通スタイル | [`theme/scss/_base.scss`](../theme/scss/_base.scss) | `.header`、`.header_single_detail`、`.footer` など。通常ページ用 SCSS から生成 |
| CSS の生成・配信 | [`theme/scss/style.scss`](../theme/scss/style.scss)、[`theme/css/style.css`](../theme/css/style.css) | `@use "base"`、通常ページ用 CSS |

### 4.3 処理経路と設定

- 通常ページ：`get_header()` → `header.php` → `js-gnav_btn` / `js-gnav` → JS による `is-open` の切り替え。通常ヘッダーのリンクは直接記述されているため、管理画面の `global-menu` を変更すれば通常ナビゲーションも変わるとは限りません。`add_globalmenu()` の全呼び出し先は未確認です。
- サービス専用ページ：`get_header('service')` → `header-service.php`。投稿スラッグを初期キーとし、選択された `single-{key}.php` が対応する場合はテンプレートを優先してナビゲーションの項目を選択します。対象キーは `camera`、`aircon`、`airconchange`、`hukugouki`、`utm`。各リンクは対応するページ内アンカーへ移動します。JS の `servicegnav()` がサービス用メニューのクラスを切り替えます。
- パンくず：テンプレートの `get_template_part('include/common', 'breadcrumb')` → `bcn_display_list()`（関数が存在する場合）。`functions.php` の `bcn_after_fill` フックで HOME を調整し、固定ページの `thanks`、`confirm`、`contact_` を含むスラッグでは TOP と現在ページの構成に組み直します。通常投稿詳細、カテゴリー、タグでは「お知らせ」を追加します。Breadcrumb NavXT の実際のバージョン・設定・有効状態は未確認です。
- フッター：`get_footer()` → `footer.php` → `js_fixed-btn`。JS は画面幅 767px 以下でスクロール量 500px を境に表示クラスを切り替えます。`wp_footer()` によるスクリプト出力も維持します。

### 4.4 変更時の影響範囲

- 通常ヘッダー・フッター・共通 CSS・JS は多数の画面に影響するため、トップ、下層ページ、一覧、詳細、PC・スマートフォンの代表画面で確認する。
- サービス専用ヘッダーのアンカー追加・変更時は、ナビゲーションのキー、対象テンプレートの `id`、PC/SP それぞれのメニュー、リンク先・スクロール位置を照合する。通常の `single-service.php` と専用テンプレートを区別する。
- パンくず変更時は通常投稿・分類・各種固定ページ・確認/完了ページの分岐を確認する。プラグイン依存箇所があるため、無効化・削除を前提にしない。
- JS は原本と配信用を区別し、SCSS は生成後の CSS を確認する。PHP 変更時は `composer check` と `composer wpcs:new` を確認する。LP への影響は ASSET-01、LP-01 で別途確認する。

### 4.5 基本動作の確認記録

確認日：2026-12-04。確認者：開発者（テストサイトでの実機報告）。代表ページでの基本動作を確認しました。コード確認基準は初版記載のコミットであり、サーバー上の全稼働コードとの一致は未確認です。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| COMMON-01-T01 | 通常ページのヘッダー・ナビゲーションが正常に表示される | 合格 |
| COMMON-01-T02 | 通常ページのスマートフォン表示でメニューを開閉できる | 合格 |
| COMMON-01-T03 | 通常ページのナビゲーションのリンク先が正しい | 合格 |
| COMMON-01-T04 | 通常ページのフッターが正常に表示される | 合格 |
| COMMON-01-T05 | 代表的なサービス詳細ページで専用ヘッダーが表示される | 合格 |
| COMMON-01-T06 | サービス詳細ページのページ内リンクで目的の位置へ移動する | 合格 |
| COMMON-01-T07 | サービス詳細ページのスマートフォン表示でメニューを開閉できる | 合格 |
| COMMON-01-T08 | 下層ページのパンくずが正常に表示される | 合格 |
| COMMON-01-T09 | スマートフォンでスクロールすると固定問い合わせボタンが表示される | 合格 |

今回の確認は閲覧・操作のみです。フォーム送信、プラグインの追加、ソースコードの変更は行っていません。

### 4.6 追加の確認候補（未実施）

| テスト ID | 確認内容 |
|---|---|
| COMMON-01-T10 | 5種類のサービス専用テンプレートで全アンカーとナビゲーションの対応を確認 |
| COMMON-01-T11 | 通常メニュー・サービスメニューのキーボード操作、フォーカス、スクリーンリーダー向け状態の確認 |
| COMMON-01-T12 | パンくずの通常投稿・分類・固定ページ・確認/完了ページの分岐を確認（実送信不要） |
| COMMON-01-T13 | スマートフォンで固定ボタンの表示・非表示の境界、画面幅変更、リンク先を確認（電話・送信は実行しない） |
| COMMON-01-T14 | 管理画面のメニュー設定と実際に使われるテンプレートの対応、Breadcrumb NavXT の設定、関連ログ・コンソールを確認 |

通常メニューボタンには初期 `aria-expanded="false"` が設定されていますが、確認した `_scripts.js` の開閉処理ではクラスのみを更新しています。サービス用メニューの操作要素も含め、アクセシビリティの確認候補とします。別の処理で状態が補完される可能性は残り、今回の視覚的な操作確認から問題の有無を確定しません。

### 4.7 現時点の判定

コードの基本的な対応関係と、実機報告による基本動作9項目を確認済みです。全ページ、全アンカー、設定の詳細、アクセシビリティ、ログ・コンソールの確認は未実施です。

## 5. ASSET-01：CSS・JavaScript の読み込み条件

### 5.1 コードの入口

| 役割 | ファイル・識別子 |
|---|---|
| CSS の読み込み条件 | [`theme/functions.php`](../theme/functions.php) の `wp_enqueue_scripts`（652〜715行付近） |
| LP 条件・JS の読み込み | 同 `theme_is_lp_page()`、`theme_enqueue_js_only_optimized_assets()`（733〜839行付近） |
| CSS タグ・旧版 JS の調整 | 同 `style_loader_tag`、`theme_add_defer_attribute_safe()`（722、845〜891行付近） |
| 住所入力 JS | 同 `ts_enqueue_yubinbango()`（1314〜1359行付近）、ADDRESS-01 |
| FAQ 検索 JS | 同 `wp_enqueue_scripts`、`QuestionSearch`（1415〜1446行付近）、FAQ-01 |
| ビルド設定 | [`package.json`](../package.json)、README の Sass/JS 生成手順 |

### 5.2 通常ページと LP の区分

`functions.php` は次の固定ページスラッグで LP を判定します。テンプレート名からの判定ではありません。以下の配信用パスは `theme/` からの相対パスです。

| 条件 | 主な CSS | 主な JS | SCSS の生成入口 |
|---|---|---|---|
| LP 以外 | `css/reset.css`、`css/swiper-bundle.min.css`、`css/scroll-hint.css`、`style.css`、`css/style.css` | `js/swiper-bundle.min.js`、`js/scroll-hint.min.js`、`js/scripts.js`、`js/slider.js` | `scss/style.scss`、`scss/reset.scss` |
| `cleaninglp` / `cleaning_thanks` | `cleaninglp/css/reset.css`、`scroll-hint.css`、`style.css`（同ディレクトリ） | `cleaninglp/js/scroll-hint.min.js`、`cleaninglp/js/scripts.js` | `scss/cleaninglp.scss`、`scss/reset.scss` |
| `shuurilp` / `shuuri_thanks` | `shuurilp/css/reset.css`、`shuurilp/css/style.css` | `shuurilp/js/scripts.js`（ScrollHint JS は基準コミットに存在しない） | `scss/shuurilp.scss`、`scss/reset.scss` |
| `airconchangelp` / `airconchangelp_thanks` | `airconchangelp/css/reset.css`、`scroll-hint.css`、`style.css`（同ディレクトリ） | `airconchangelp/js/scroll-hint.min.js`、`airconchangelp/js/scripts.js` | `scss/airconchangelp.scss`、`scss/reset.scss` |

上記はテーマの該当 enqueue 処理による読み込み条件です。WordPress 本体・プラグイン・テンプレート内の別の読み込み処理は別途確認します。基準コミットで表記した実ファイルの存在を確認しました。修理 LP の ScrollHint は、読み込み処理がファイルの存在を確認してから登録するため、Git 上に存在しないことだけで不具合としません。`shuurilp/js/_scripts.js` は基準コミットに存在しません。修理 LP の原本・生成手順を調べずに他 LP の JS を上書きしないでください。

### 5.3 条件付き JS と依存関係

| 条件 | 読み込み対象 |
|---|---|
| `is_page('costaircon')`（通常ページの分岐） | `js/simulation.js`（ハンドル `prohibited`、jQuery 依存） |
| `is_singular('information')`（通常ページの分岐） | `js/mokuji.js`（ハンドル `mokujijs`、jQuery 依存） |
| FAQ アーカイブ、`question_cat` 分類、`question` 固定ページ | `js/question-live-search.js`、`QuestionSearch` |
| `contact`、`contact_corporate`、`contact_corporate-confirm`、`recruit`、`recruit-confirm`、`cleaninglp`、`shuurilp`、`airconchangelp` | `js/yubinbango/yubinbango.js`、ローカルの `js/yubinbango/data/`。住所データ JS 951ファイル（基準コミット） |

通常メイン JS は jQuery、スライダー JS は jQuery と Swiper に依存します。LP のメイン JS は jQuery と、存在して読み込まれた LP 用 ScrollHint に依存します。通常・LP 用のローカル JS 登録はファイル存在確認、`filemtime()` によるバージョン、フッター出力、`wp_script_add_data()` による `defer` 指定を利用します。WordPress 6.3 以上では旧版向け `script_loader_tag` の追加 defer 処理を行いません。CSS では欠損・読み取り不可ファイルに URL なしのハンドルを登録して依存関係を維持する実装があります。これらはコード上の挙動であり、ブラウザでの実際の読み込み順・HTTP 状態は未確認です。

### 5.4 変更時の影響範囲

- 通常用 CSS と3種類の LP 用 CSS を別々に扱い、対応する npm Script で生成する。ファイル名が同じ `style.css` でもルート、通常 CSS、各 LP の CSS を混同しない。
- JS は原本・配信用・読み込みハンドル・依存関係を確認する。修理 LP は原本の有無を確認する。
- 固定ページスラッグの追加や変更では、テンプレート選択、CSS/JS 読み込み、住所入力、完了ページの条件を横断的に確認する。別スラッグに LP テンプレートを割り当てた場合の挙動は未確認（CODE-02 の確認候補）。
- 変更後はブラウザ開発者ツールの Network で、該当テーマの実際のファイルパス、HTTP 状態、読み込み有無を確認する。必要に応じて Console と非公開 PHP ログを確認する。実際の URL、認証情報、リクエスト内容、Cookie、HAR ファイルを共有しない。

### 5.5 基本動作の確認記録と未確認事項

確認日：2026-12-04。確認者：開発者（テストサイトでの実機報告）。ブラウザ開発者ツールの Network で通常ページと各 LP の主な CSS・JS の読み込み先を確認したとの報告に基づきます。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| ASSET-01-T01 | 通常ページ：通常用 `css/style.css` と `js/scripts.js` を読み込み、LP 用の同名ファイルを読み込まない | 合格 |
| ASSET-01-T02 | クリーニング LP：`cleaninglp/css/style.css` と `cleaninglp/js/scripts.js` を読み込み、通常用や他 LP 用の同名ファイルを読み込まない | 合格 |
| ASSET-01-T03 | 修理 LP：`shuurilp/css/style.css` と `shuurilp/js/scripts.js` を読み込み、通常用や他 LP 用の同名ファイルを読み込まない | 合格 |
| ASSET-01-T04 | 交換 LP：`airconchangelp/css/style.css` と `airconchangelp/js/scripts.js` を読み込み、通常用や他 LP 用の同名ファイルを読み込まない | 合格 |
| ASSET-01-T05 | 対象の通常ページでシミュレーション・目次・FAQ 検索・住所入力の条件付き JS の読み込み有無を確認 | 未確認 |
| ASSET-01-T06 | 3種類の LP 完了ページのスラッグ・テンプレート・アセット条件を確認。実送信は行わない | 未確認 |
| ASSET-01-T07 | CSS/JS のロードエラー・依存関係・コンソール・PHPログを確認する | 未確認 |

コード上の条件・ファイル存在と、代表4ページの主な CSS・JS の読み込み確認は完了です。全アセット、完了ページ、条件付き JS、依存関係、読み込み順、詳細な HTTP 状態、ログ・コンソールの確認は未実施です。

## 6. INFO-01：お役立ち情報・分類・関連記事

### 6.1 機能の概要

トップページの新着記事、記事一覧とカテゴリー別一覧、記事詳細、見出しから生成する目次、関連記事を扱います。投稿タイプは `information` です。タクソノミーはコード内で `infomation_item` と `information_cat` の2種類が使われており、用途を区別します。

### 6.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| トップページの記事表示 | [`theme/front-page.php`](../theme/front-page.php) | `$information_query`、`infomation_item`、最大9件（698〜775行付近） |
| 記事一覧・カテゴリー | [`theme/archive-information.php`](../theme/archive-information.php) | `$ts_taxonomy_slug`、`$ts_information_terms`、`get_term_link()`、`wp_pagination()`（7〜192行付近） |
| カテゴリー別一覧 | [`theme/taxonomy-infomation_item.php`](../theme/taxonomy-infomation_item.php) | `archive-information.php` を読み込む（6行付近） |
| 一覧件数・分類ラベル | [`theme/functions.php`](../theme/functions.php) | `my_customize_query_total_posts()`、`categories_label()`（1065〜1147行付近） |
| 記事詳細・目次の出力先 | [`theme/single.php`](../theme/single.php) | `$is_information`、`categories_label()`、`toc-container`、`toc-list`、`the_content()`（254〜284行付近） |
| 関連記事選定・表示 | [`theme/single.php`](../theme/single.php) | `$related_information_taxonomies`、`$related_information_candidate_query`、`$related_information_scored`、`$related_information_query`（343行以降） |
| 目次 JS の読み込み | [`theme/functions.php`](../theme/functions.php) | `theme_enqueue_js_only_optimized_assets()` 内の `is_singular('information')`、ハンドル `mokujijs`（833〜836行付近） |
| 目次 JS 原本・配信用 | [`theme/js/_mokuji.js`](../theme/js/_mokuji.js)、[`theme/js/mokuji.js`](../theme/js/mokuji.js) | `.detail_page--content` 内の `h2, h3`、`toc-container`、`toc-list`、スクロール処理 |
| 一覧・関連記事・本文スタイル | [`theme/scss/pages/_archive.scss`](../theme/scss/pages/_archive.scss)、[`theme/scss/_post.scss`](../theme/scss/_post.scss) | `.information_page`、`.related_information`、本文見出しなど。通常用 SCSS/CSS に反映 |
| 管理画面の投稿一覧 | [`theme/functions.php`](../theme/functions.php) | `pre_get_posts`（1527〜1547行付近）。information の管理画面メインクエリは、明示的な並び替え指定がなければ投稿日降順 |

### 6.3 処理経路と設定

- トップページ：公開済み `information` を投稿日降順で最大9件取得し、`infomation_item` の取得した先頭タームから親をたどって最上位分類名を表示します。
- 一覧・分類：`archive-information.php` は `infomation_item` を用い、カテゴリー別テンプレートも同じ一覧を読み込みます。分類リンクは空の分類も取得し、「その他」は末尾へ移動します。一覧のメインクエリは `my_customize_query_total_posts()` で9件に設定されます。記事カードの分類名は取得した先頭タームの最上位分類名です。
- 詳細：`single.php` の `information` 分岐により目次領域を出力します。本文の `h2`・`h3` を JS が走査し、既存 ID がなければ `section-{index}` を付与して目次リンクを生成します。見出しがない場合は目次を生成しません。クリック時はヘッダー高と20pxの余白を考慮してスクロールします。
- 関連記事：公開済み `information` の新着最大60件（現在の記事を除外）を候補とし、両タクソノミーで完全一致したタームと共通祖先を数えて加算評価します。スコアが正の候補をスコア降順、同点は投稿日降順に並べ、最大6件を選びます。6件未満なら選択済み記事と現在の記事を除いた新着記事で補完し、選定順に取得・表示します。記事総数や設定によって6件未満になる場合があります。

| 関連記事の加点条件 | 加点 |
|---|---:|
| `infomation_item` の完全一致1件 | 100 |
| `infomation_item` の共通祖先1件 | 25 |
| `information_cat` の完全一致1件 | 50 |
| `information_cat` の共通祖先1件 | 10 |
| 両分類を通じて完全一致が2件以上 | （完全一致数 - 1）× 30 |

加算式なので、個々の一致の重みは異なりますが、主分類の一致が常に補助分類の複数一致より優先されるという厳密な順位規則ではありません。60件より古い記事を含む全件から関連度上位を選ぶ実装でもありません。

### 6.4 変更時の影響範囲・注意点

- 分類名・ターム階層・投稿タイプの変更は、トップページ・一覧・カテゴリーリンク・詳細ラベル・関連記事・管理画面設定に影響する可能性があります。
- 一覧とトップページは `infomation_item`、詳細の共通 `categories_label()` は `information_cat`、関連記事の評価は両方、関連記事カードの分類名は `information_cat` を優先し、未取得またはエラーの場合は存在する `infomation_item` にフォールバックします。これはコード上の使用箇所の差異です（CODE-01）。実際のタクソノミー登録、ターム対応関係、詳細ラベルの表示結果を調べずに文字列を一括置換しないでください。両方の分類が意図的に併用されている可能性があります。
- 関連記事の計算を変更する場合、候補上限、加点条件、同点順、補完、重複・自己記事の除外、DB負荷を確認します。
- `single.php` や `categories_label()` は他の投稿タイプでも利用されるため、information 以外の影響も確認します。目次 JS の変更時は原本と配信用を区別し、SCSS は通常用 CSS を生成します。PHP 変更後は README の静的検査と WPCS 新規指摘確認を実施します。

### 6.5 基本動作の確認記録

確認日：2026-12-04。確認者：開発者（テストサイトでの実機報告）。既存公開記事の閲覧による6項目の報告に基づきます。サーバー上の全稼働コードと基準コミットの一致は未確認です。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| INFO-01-T01 | トップページのお役立ち情報と一覧へのリンクが正常に表示される | 合格 |
| INFO-01-T02 | お役立ち情報一覧で記事・カテゴリーが正常に表示され、カテゴリーを選ぶと絞り込まれる | 合格 |
| INFO-01-T03 | 記事数が十分ある一覧でページネーションが正常に動作する | 合格 |
| INFO-01-T04 | 記事詳細のタイトル・本文・カテゴリー表示が正常 | 合格 |
| INFO-01-T05 | 見出しのある記事で目次が生成され、リンクを選ぶと対応する見出しに移動する | 合格 |
| INFO-01-T06 | 関連記事が最大6件表示され、現在の記事・重複がなくリンク先が正常 | 合格 |

### 6.6 追加の確認候補（未実施）

| テスト ID | 確認内容 |
|---|---|
| INFO-01-T07 | 管理画面の実際のタクソノミー登録と分類の使い分け、記事への割り当てを読み取り確認（CODE-01） |
| INFO-01-T08 | 代表記事で関連記事のスコア順・共通祖先・候補60件上限・補完条件を実データと照合する |
| INFO-01-T09 | 記事数不足・タームなし・見出しなし・親子階層・目次アンカー重複の動作を確認する |
| INFO-01-T10 | 管理画面の初期並び順と手動並び替え、PC/SP表示、Console・PHPログ・クエリ負荷の確認 |

### 6.7 現時点の判定

基準コミットの上記ファイルから機能の基本的なコード経路を確認し、実機報告による基本動作6項目は合格です。タクソノミーの実登録・分類の対応関係・関連記事の選定精度と計算負荷・異常系・ログは未確認です。分類の差異は調査候補であり、障害確定ではありません。

## 7. SERVICE-01：サービス一覧・詳細・並び順

### 7.1 機能の概要

トップページのサービス表示、サービスアーカイブ、通常の詳細ページと5種類の専用詳細テンプレートを扱います。使用される投稿タイプは `service`、分類は `service_cat` です。トップページとアーカイブではクエリの構成・並び順が異なります。

### 7.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| トップページのサービス一覧 | [`theme/front-page.php`](../theme/front-page.php) | `$service_terms`、`$service_posts`、`$services_by_term`、`$displayed_services`（288〜395行付近） |
| サービスアーカイブ | [`theme/archive-service.php`](../theme/archive-service.php) | `have_posts()`、`the_post_thumbnail('service-thumb', ...)`、`get_permalink()`、`wp_pagination()`（72〜122行付近） |
| アーカイブ件数・SQL並び順 | [`theme/functions.php`](../theme/functions.php) | `pre_get_posts`、`posts_clauses`、`service_archive_orderby_service_cat_description()`（1364〜1407行付近） |
| サムネイルサイズ | [`theme/functions.php`](../theme/functions.php) | `ts_theme_setup()` 内の `add_image_size('service-thumb', 212, 212, true)` |
| 標準詳細テンプレート | [`theme/single-service.php`](../theme/single-service.php) | `get_header()`、パンくず、Service 等の構造化データ、`the_content()`、`get_footer()` |
| サービス専用テンプレート | [`theme/single-camera.php`](../theme/single-camera.php)、[`theme/single-aircon.php`](../theme/single-aircon.php)、[`theme/single-airconchange.php`](../theme/single-airconchange.php)、[`theme/single-hukugouki.php`](../theme/single-hukugouki.php)、[`theme/single-utm.php`](../theme/single-utm.php) | `get_header('service')`、`get_footer()`、ページ内アンカー。選択状況は実機で別途確認 |
| 専用ヘッダー・JS | [`theme/header-service.php`](../theme/header-service.php)、[`theme/js/_scripts.js`](../theme/js/_scripts.js)、[`theme/js/scripts.js`](../theme/js/scripts.js) | `$service_nav_map`、`$service_nav_key`、`servicegnav()`（COMMON-01 参照） |
| スタイル・配信用CSS | [`theme/scss/pages/_service.scss`](../theme/scss/pages/_service.scss)、[`theme/scss/pages/_top.scss`](../theme/scss/pages/_top.scss)、[`theme/scss/style.scss`](../theme/scss/style.scss)、[`theme/css/style.css`](../theme/css/style.css) | サービスアーカイブ・専用詳細・トップのスタイルの確認先。通常用CSSを生成 |

### 7.3 処理経路と設定

トップページでは `get_terms()` で `service_cat` の空でないタームを説明欄（description）昇順で取得し、`get_posts()` で公開済み service 投稿を全件取得（`posts_per_page = -1`）、`menu_order` 昇順、投稿日降順で並べます。取得した投稿をターム単位にグループ化し、ターム順に表示します。投稿IDで重複を除外するため、複数タームに属する記事は最初に処理されたタームで一度だけ表示されます。分類未設定または分類取得エラーの投稿はこの表示から除外されます。表示順に ItemList も生成します。

アーカイブでは `pre_get_posts` が公開側の service アーカイブのメインクエリに限り、表示件数を25件とし、`posts_clauses` フィルターを追加します。`service_archive_orderby_service_cat_description()` は投稿とターム関連・分類テーブルを LEFT JOIN し、`MIN(tt_sc.description)` を `service_cat_desc` として投稿ID単位に集約します。NULL は後ろ、description の最小値の昇順、投稿日降順で並び替えます。文字列の並び順であり、数字へのキャストはコメント内の代替例であって有効な実装ではありません。空文字は NULL と同義ではありません。`archive-service.php` がこのメインクエリを表示し、サムネイルがなければ既定画像を使い、ページネーションを出力します。

| 比較軸 | トップページ | サービスアーカイブ |
|---|---|---|
| 件数 | 全公開投稿を取得。表示は分類付き投稿のみ | メインクエリ1ページ25件 |
| 分類順 | `service_cat` の description 昇順 | `MIN(service_cat.description)` 昇順、NULL は後方 |
| 分類内順序 | `menu_order` 昇順、投稿日降順 | 投稿日降順 |
| 複数分類 | IDで重複除外 | 投稿IDで GROUP BY |
| 分類未設定 | 表示しない | NULL 扱いで後方（実データでの確認は未実施） |

両画面の表示順は必ずしも一致しません。意図した運用順序での表示はユーザー報告で確認済みです。実際のターム設定、照合順序、同値の並び順、投稿の `menu_order`、公開投稿数の詳細は未確認です。現時点では仕様差として扱い、不具合と断定しません。

詳細リンクは `get_permalink()` で生成します。標準詳細は `single-service.php` が本文と共通ヘッダー・フッター・パンくずを表示し、専用テンプレートでは専用ヘッダーと対応するアンカーを用います。テンプレート選択の実設定は別途確認します。

### 7.4 変更時の影響範囲

- `service_cat` のターム説明や階層、投稿の分類、`menu_order` の変更時はトップページ・アーカイブ・構造化データ・詳細リンクを確認する。
- SQL変更時は対象が service アーカイブのメインクエリに限られること、重複・NULL・空文字・複数分類・ページネーション、取得件数、SQLエラー・性能を確認する。共有クエリフックのため他画面への副作用も確認する。
- 専用テンプレートやページ内アンカーの変更時は COMMON-01 のナビゲーション・PC/SP 表示と SEO-01 の構造化データも確認する。
- PHP変更後は README の `composer check` と `composer wpcs:new` を確認し、SCSS変更時は通常用CSSを生成する。

### 7.5 基本動作確認結果（2026-12-04、ユーザー報告）

テストサイトの既存公開ページの閲覧のみ。管理画面の分類・並び順の変更、新規投稿・フォーム送信は行わない。実際の期待順序が不明な場合、並び順の正しさは未確認とする。標準詳細とページネーションを含む全6項目について確認済みとの報告を受領した。対象ページの識別子や投稿件数、確認画面は受領していない。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| SERVICE-01-T01 | トップページのサービス一覧が正常に表示され、重複がない | 確認済み（ユーザー報告） |
| SERVICE-01-T02 | サービス一覧ページが正常に表示され、重複がない | 確認済み（ユーザー報告） |
| SERVICE-01-T03 | 両一覧の表示順が意図した運用順序になっている | 確認済み（ユーザー報告） |
| SERVICE-01-T04 | 一覧からサービス詳細へ遷移し、代表的な専用詳細ページが正常に表示される | 確認済み（ユーザー報告） |
| SERVICE-01-T05 | 標準詳細ページが存在する場合、本文と共通部品が正常に表示される | 確認済み（ユーザー報告） |
| SERVICE-01-T06 | 26件以上の対象投稿がある場合、1ページ最大25件でページネーションが正常 | 確認済み（ユーザー報告） |

### 7.6 追加確認候補（未実施）

| テスト ID | 確認内容 |
|---|---|
| SERVICE-01-T07 | 投稿タイプとタクソノミーの登録元、ターム description と menu_order、複数分類・分類なし・空文字の運用を読み取り確認 |
| SERVICE-01-T08 | 5種類の専用テンプレートの割り当て・全リンク・アンカー・PC/SP 表示を確認 |
| SERVICE-01-T09 | 複数分類や同じ説明・投稿日を持つ投稿の並び、ページをまたぐ重複・欠落、構造化データを確認 |
| SERVICE-01-T10 | SQLエラー・実際の取得件数・実行時ログ・クエリ負荷を確認 |

### 7.7 現時点の判定

コードの入口・主要なクエリ条件・表示経路を基準コミットで確認しました。ユーザー報告による基本動作6項目は合格です。実際の登録設定の詳細、全専用テンプレートの網羅確認、SQL性能、異常系・ログは未確認です。

## 8. SEO-01：タイトル・SEOメタ・OGP・構造化データ

### 8.1 機能の概要

ページのタイトル、description、canonical、robots、OGP / Twitter Card、JSON-LD をテーマ側で制御します。管理画面から公開投稿タイプの投稿別 SEO 設定を保存する機能と、テンプレートごとの既定値・専用出力が共存しています。SEO プラグインの現在の稼働有無や他のフィルターの影響は実機で確認が必要です。

### 8.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| タイトルの共通制御 | [`theme/functions.php`](../theme/functions.php) | `ts_theme_setup()` の `title-tag` 対応、`custom_pre_get_document_title()`、`document_title_separator`、`document_title_parts`（126〜189行付近） |
| 文字列正規化・保存値取得 | [`theme/functions.php`](../theme/functions.php) | `ts_normalize_meta_text()`、`ts_get_custom_seo_text()`、`ts_get_custom_seo_title()`、`ts_get_custom_seo_description()`（200〜257行付近） |
| 管理画面での登録・保存 | [`theme/functions.php`](../theme/functions.php) | `ts_add_seo_meta_box()`、`ts_render_seo_meta_box()`、`ts_save_seo_meta_box()`、`add_meta_boxes`、`save_post`（390〜481行付近） |
| 保存値の優先制御 | [`theme/settings/seo-meta.php`](../theme/settings/seo-meta.php) | `ts_get_seo_settings_post_id()`、`ts_get_saved_page_seo_text()`、`ts_resolve_saved_seo_title()`、`ts_resolve_saved_seo_description()` |
| canonical の共通制御 | [`theme/functions.php`](../theme/functions.php) | `ts_get_fallback_canonical_url()`（335〜378行付近）、`wp` で標準 `rel_canonical` を除去、`ts_output_fallback_seo_meta()`（601〜614行付近） |
| robots | [`theme/functions.php`](../theme/functions.php)、[`theme/settings/seo-meta.php`](../theme/settings/seo-meta.php) | `ts_is_noindex_singular()`、`ts_get_noindex_page_slugs()`、`ts_adjust_robots_meta()`（優先度20）、`ts_apply_saved_seo_robots()`（優先度99） |
| 通常・専用ヘッダーの description | [`theme/header.php`](../theme/header.php)、[`theme/header-service.php`](../theme/header-service.php) | `$ts_meta_desc`、`$GLOBALS['ts_meta_description_override']`、`ts_resolve_saved_seo_description()` |
| OGP / Twitter Card | [`theme/settings/ogp.php`](../theme/settings/ogp.php) | `output_ogp()`、`wp_head`、`wp_get_document_title()`、`ts_get_fallback_canonical_url()` |
| 共通構造化データ | [`theme/functions.php`](../theme/functions.php) | `ts_get_local_business_schema()`、`ts_output_website_schema_json_ld()`（493〜598行付近） |
| テンプレート固有の構造化データ | [`theme/front-page.php`](../theme/front-page.php)、[`theme/single.php`](../theme/single.php)、[`theme/archive-information.php`](../theme/archive-information.php)、[`theme/archive-service.php`](../theme/archive-service.php)、[`theme/single-service.php`](../theme/single-service.php) など | `application/ld+json`、`wp_json_encode()`、`@graph`、`@id`、ページ固有の `@type` |
| LP 独自のメタ・構造化データ | [`theme/airconcleaninglp.php`](../theme/airconcleaninglp.php)、[`theme/airconshuurilp.php`](../theme/airconshuurilp.php)、[`theme/airconchangelp.php`](../theme/airconchangelp.php) | `$meta_title`、`$meta_description`、`output_ogp` の除去、独自タグと JSON-LD |
| LP 完了ページ | [`theme/airconcleaninglp_thanks.php`](../theme/airconcleaninglp_thanks.php)、[`theme/airconshuuri_thanks.php`](../theme/airconshuuri_thanks.php)、[`theme/airconchangelp_thanks.php`](../theme/airconchangelp_thanks.php)、[`theme/settings/seo-meta.php`](../theme/settings/seo-meta.php) | `wp_robots_no_robots`、`ts_output_thanks_seo_description()`（テンプレート一致・保存値ありの場合） |

### 8.3 処理経路と設定

**SEO 設定の保存と反映**

`add_meta_boxes` → `ts_add_seo_meta_box()` → `ts_render_seo_meta_box()` → `save_post` → `ts_save_seo_meta_box()` → 投稿メタ保存。nonce、autosave・revision 除外、`edit_post` 権限の確認を経て保存します。タイトルは60文字、description は160文字を上限として正規化し、空欄時は現在のキーを削除します。

保存キーは `_ts_seo_title`、`_ts_seo_description`、`_ts_seo_noindex` です。タイトル・description の取得には旧キーも含むため、現キーを空欄にしても旧キーが残っていればその値が優先される可能性があります。旧キーの実データは未確認です。

`ts_get_seo_settings_post_id()` は個別投稿・固定ページおよび固定ページ指定の投稿一覧を対象とし、検索・404・ターム一覧等のIDを投稿メタの取得に誤用しない構成です。タイトルは `pre_get_document_title` と `document_title` の優先度99で保存値を適用し、description は各ヘッダーや LP が `ts_resolve_saved_seo_description()` を呼びます。LP 完了ページは専用関数が `wp_head` 優先度5で、該当テンプレートかつ保存値がある場合だけ description を出力します。

**canonical / robots / OGP**

- `wp` フックで WordPress 標準の `rel_canonical` を除去し、`wp_head` 優先度1でテーマ側 canonical を出力します。個別ページは `wp_get_canonical_url()`、ページ送りや一覧は対応するURLを使用します。検索・404では空文字を返し、共通 canonical と OGP の出力対象外になります。
- `ts_adjust_robots_meta()` は検索・404・指定スラッグ（確認・完了ページ等）に noindex を設定します。`ts_apply_saved_seo_robots()` は投稿別 noindex を反映し、既存の noindex / nofollow を解除しません。サイト全体の検索エンジン表示設定や他のフィルターの影響があるため、テストサイトの通常ページに noindex が付くこと自体は必ずしも障害ではありません。
- `output_ogp()` は canonical を OGP URL に用い、タイトルは `wp_get_document_title()`、description はテンプレート指定・共通既定値・保存値、画像は既定画像または個別投稿のアイキャッチを使用します。各 LP は共通 OGP を除去し独自タグを出力します。
- クリーニングLPと交換LPは共通 canonical を除去して独自出力、修理LPは共通 canonical を使用する構成です。各 LP に独自の title タグがあり、共通の `title-tag` 対応も存在するため、最終HTMLに title が重複していないか確認します。調査した範囲では LP の title 重複防止を確定できていません。

**構造化データ**

トップページは `ts_output_website_schema_json_ld()` で WebSite を出力し、`front-page.php` でも WebSite を含むグラフを出力します。同一 `@id` の記述を含むことは確認しましたが、JSON-LD の複数ブロックや同一エンティティへの記述が直ちに不正という意味ではありません。実際の値の矛盾、重複、文法、画面内容との整合を別途確認します。各記事・サービス・一覧・FAQ・LP はページ固有の Article / Service / CollectionPage / ItemList / FAQPage 等を出力する構成です。全テンプレートの網羅確認および検索エンジンでの認識状況は未確認です。

### 8.4 変更時の影響範囲

- SEO 保存機能を変更する場合、保存済みキー・旧キーとの互換性、未入力、文字数制限、権限、nonce、autosave、revision、タイトル・description・OGP・robots への反映を確認する。
- 共通ヘッダー・`wp_head` フックを変更する場合、通常ページ、投稿一覧、分類一覧、サービス専用ヘッダー、LP、完了ページ、検索・404におけるタイトル、canonical、description、robots、OGP の個数と内容を確認する。
- canonical / robots の変更はインデックス制御に影響するため、テスト・本番の設定を区別する。試験のためにサイト全体の検索エンジン表示設定を変更しない。
- JSON-LD 変更時は出力の JSON 文法、エンティティの関係、画面の記載と一致する情報、複数の出力箇所を確認する。
- PHP の変更後は README の `composer check` と `composer wpcs:new` を確認する。現工程ではコード・データ・設定を変更しない。

### 8.5 基本動作確認結果（2026-12-04、ユーザー報告）

DevTools Console では Self-XSS 対策の警告が出たため、警告を解除せず、ページのソース表示（Ctrl+U）と文字列検索（Ctrl+F）による読み取り確認へ変更した。確認対象は `title`、`description`、`canonical`、`og:title` の各出力件数（各1件を期待）、`application/ld+json` の存在（1件以上を期待）。6種類のページについて正常との報告を受領した。実際のHTML、件数の個別内訳、稼働コードは受領していない。タグの内容・JSON 文法・robots の設定や意味的妥当性は、この方法だけでは確認済みとしない。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| SEO-01-T01 | トップページ、記事詳細、サービス専用詳細で title / description / canonical が原則各1件、内容が各ページに対応 | 件数正常との報告。内容の妥当性は未確認 |
| SEO-01-T02 | 代表的な通常ページの og:title / og:description / og:url / og:image が適切、canonical と og:url が対応 | og:title の件数のみ正常との報告。他の値は未確認 |
| SEO-01-T03 | 3種類のLPで title / description / canonical / og:title が各1件、他ページ用の内容・二重出力がない | 件数正常との報告。内容は未確認 |
| SEO-01-T04 | トップページ・記事詳細・LPで JSON-LD が存在し、各ブロックが JSON として解析可能 | 存在確認の報告あり。JSON文法は未検証 |
| SEO-01-T05 | 既存の完了ページの robots の noindex を確認する | 保留。GTM 等の計測・副作用の分離確認後に実施 |
| SEO-01-T06 | 検索結果と404で noindex、共通 canonical と og:url が出力されないことを確認する | 未確認 |

| 代表ページ | タグ件数・JSON-LD の存在 |
|---|---|
| トップページ | 正常との報告 |
| お役立ち情報の記事詳細 | 正常との報告 |
| サービス専用詳細 | 正常との報告 |
| クリーニングLP | 正常との報告 |
| 修理LP | 正常との報告 |
| 交換LP | 正常との報告 |

### 8.6 追加確認候補（未実施）

| テスト ID | 確認内容 |
|---|---|
| SEO-01-T07 | 管理画面の既存設定を読み取り、保存値と公開側タグの対応を確認する |
| SEO-01-T08 | 分離済みテスト用データによる設定保存・クリア・旧キー・権限・autosave の回帰確認（別途承認・手順） |
| SEO-01-T09 | 全LP・完了ページ・固定ページ・一覧・ページ送りでタグの重複や欠損、適切な canonical を確認する |
| SEO-01-T10 | JSON-LD の意味的整合、同一 @id、ページ内容との対応、実際の検索エンジン認識、サイト設定とプラグイン等の干渉を確認する |

### 8.7 現時点の判定

基準コミットの主要なSEO処理経路と出力元を確認しました。代表6ページのタグ件数・JSON-LD の存在について正常との実機報告を受領しました。JSON文法、タグの値、保存値、robots、構造化データの意味的妥当性・検索エンジンの認識は未検証です。LP の title 重複は今回の確認対象では報告されていません。トップページの WebSite の複数出力は確認候補であり、障害とは断定しません。

## 9. LP-01：LP・完了ページ

### 9.1 機能の概要

クリーニング、修理、交換・入れ替えの3種類の固定ページテンプレートと、それぞれの完了ページを持つ。通常ページとは異なり、独自の HTML ヘッダー・フッター・CSS・JS と SEO 出力を利用する。コード基準は初版記載のコミット。稼働中の WordPress の固定ページ、プラグイン設定、メール送信先、計測タグの実行条件は別途確認が必要。

### 9.2 コードの入口と依存関係

| LPグループ | 本体テンプレート | 完了テンプレート | enqueue が想定するスラッグ（本体 / 完了） |
|---|---|---|---|
| クリーニング | [`theme/airconcleaninglp.php`](../theme/airconcleaninglp.php) | [`theme/airconcleaninglp_thanks.php`](../theme/airconcleaninglp_thanks.php) | `cleaninglp` / `cleaning_thanks` |
| 修理 | [`theme/airconshuurilp.php`](../theme/airconshuurilp.php) | [`theme/airconshuuri_thanks.php`](../theme/airconshuuri_thanks.php) | `shuurilp` / `shuuri_thanks` |
| 交換・入れ替え | [`theme/airconchangelp.php`](../theme/airconchangelp.php) | [`theme/airconchangelp_thanks.php`](../theme/airconchangelp_thanks.php) | `airconchangelp` / `airconchangelp_thanks` |

上表のスラッグはコード上の想定であり、実際の固定ページとテンプレートの割り当て・完了ページへの遷移成功は未検証。ファイル名とスラッグは必ずしも同じではない。

| 役割 | ファイル・識別子 |
|---|---|
| CSS / JS の切り替え | [`theme/functions.php`](../theme/functions.php) の `wp_enqueue_scripts`（652〜715行）、`theme_is_lp_page()`、`theme_enqueue_js_only_optimized_assets()`（733〜839行）。ASSET-01 参照 |
| CSS 生成入口 | `theme/scss/cleaninglp.scss`、`theme/scss/shuurilp.scss`、`theme/scss/airconchangelp.scss` と共通 `theme/scss/reset.scss`。各LPの `css/style.css`、`css/reset.css` を `package.json` の対応する Sass スクリプトで生成 |
| LPのJS | `theme/cleaninglp/js/_scripts.js` → `scripts.js`、`theme/shuurilp/js/scripts.js`（同フォルダーに `_scripts.js` は存在しない）、`theme/airconchangelp/js/_scripts.js` → `scripts.js` |
| フォーム表示 | クリーニング：`airconcleaninglp.php` 1206行の Contact Form 7 ショートコード（コード内ID 565）。修理：`airconshuurilp.php` 746行の同ショートコード（コード内ID 571）。交換：`airconchangelp.php` 1119行の Snow Monkey Forms ブロック（コード内ID 756） |
| 交換LP完了処理 | `functions.php` 1245〜1307行の `wp_enqueue_scripts` 優先度11、`wp_add_inline_script('snow-monkey-forms', ..., 'after')`、`smf.submit`、`snow-monkey-form-756` |
| SEO・完了ページ | SEO-01 の共通フックとLP独自出力。完了テンプレートに `wp_robots_no_robots` のフィルターあり。完了ページの noindex は実機未確認 |
| 計測 | 本体・完了テンプレートに Google Tag Manager 読み込み処理が存在。実際のタグ・イベント・送信先・テスト/本番の分離は未確認。計測IDや非公開設定は記録しない |
| 郵便番号 | `functions.php` の `ts_enqueue_yubinbango()`。本体の3スラッグが対象。ADDRESS-01 で別途調査 |

### 9.3 処理経路と条件

- 固定ページの割り当てテンプレートでLP本体のHTMLを出力し、`wp_head()`・`wp_body_open()`・`wp_footer()` を呼ぶ。`functions.php` は固定ページのスラッグでLPグループを判定し、そのグループ用のアセットを選択する。スラッグ・テンプレートが不整合の場合は意図しないアセット読み込みの可能性がある（既存 CODE-02）。
- 3種類の本体に `id="contact"` のフォーム領域があり、クリーニングと修理は Contact Form 7 のショートコード、交換は Snow Monkey Forms のブロックを `the_content` フィルター経由で出力する。コード中のIDは稼働中のフォーム設定との一致未検証。
- 交換LPは、`window` の load 後に `snow-monkey-form-756` を探索し、`smf.submit` の `event.detail.status` が `complete` のときに `/airconchangelp_thanks/` へ遷移する。スクリプトハンドル・DOM ID・イベント形式・フォームID・固定ページの割り当てに依存する。実送信は未実施。
- クリーニング・修理の Contact Form 7 送信完了後の実際の遷移制御は、今回調査したテーマ内の対応箇所からは確定できない。プラグイン・DB・追加スクリプト等の設定の確認が必要。完了テンプレートが存在することと正常に遷移することを区別する。
- 各完了テンプレートは独自ヘッダー・フッターと対応するLP本体への戻りリンク・フォーム位置へのリンクを持つ。完了ページに GTM 読み込みがあるため、単なる直接閲覧でも計測イベントが発生する可能性がある。テスト環境で実際にコンバージョンが計測されるかは未確認。
- 修理LPには `js/scroll-hint.min.js` がなく、配信用 `scripts.js` に `new ScrollHint(...)` の呼び出しがある。定義の供給元・実行時エラーの有無は未確認（ASSET-01 参照）。実機のログ・Console のエラーを読み取り確認する候補とする。Self-XSS 警告の解除や未理解コードの貼り付けは行わない。

### 9.4 変更時の影響範囲

- 固定ページ名、スラッグ、テンプレート、フォームID、完了URLの変更はCSS/JS、SEO、住所入力、リダイレクト、広告計測に波及する。対応関係を先に確認する。
- LP専用アセットを変更する場合、対応する本体・完了ページのPC/SP表示とアセット読み込みを確認する。通常ページと他LPへの影響も確認する。SCSS/JS の生成は README の手順に従う。
- フォーム変更時は FORM-01 と合わせて、送信・メール通知・外部連携・保存・計測の隔離と復旧方法を確認してから試験する。実際の顧客情報・秘密情報をテストデータとして使用しない。
- PHP変更後は README の `composer check` と `composer wpcs:new` で検査する。今回の工程ではコード・設定を変更しない。

### 9.5 基本表示確認記録（2026-12-04）

テストサイトのLP本体の表示確認について、2026-12-04 のチャット画面のチェック欄で6項目すべてが選択済みであることを確認した。ユーザーによる確認結果として記録する（別個の送信メッセージや画面の独立検証はない）。確認対象は既存ページのPC/SP表示とフォーム領域であり、データ入力・送信・通知・電話発信・完了ページへの直接アクセスは試験対象に含めない。今回の確認で送信経路が正常とは判断しない。実際の稼働コードと基準コミットとの完全一致も未確認。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| LP-01-T01 | クリーニングLPの主要コンテンツとフォームが表示される | 確認済み（チェック欄） |
| LP-01-T02 | クリーニングLPのスマートフォン表示でレイアウトとフォームが崩れていない | 確認済み（チェック欄） |
| LP-01-T03 | 修理LPの主要コンテンツとフォームが表示される | 確認済み（チェック欄） |
| LP-01-T04 | 修理LPのスマートフォン表示でレイアウトとフォームが崩れていない | 確認済み（チェック欄） |
| LP-01-T05 | 交換LPの主要コンテンツとフォームが表示される | 確認済み（チェック欄） |
| LP-01-T06 | 交換LPのスマートフォン表示でレイアウトとフォームが崩れていない | 確認済み（チェック欄） |

### 9.6 追加確認・保留事項

| テスト ID | 確認内容 |
|---|---|
| LP-01-T07 | 固定ページスラッグ、割り当てテンプレート、フォームID、プラグインの状態、CF7 の完了遷移設定の読み取り確認 |
| LP-01-T08 | メール・外部連携・GTM/広告計測・保存先のテスト/本番分離、無効化・隔離と復旧方法の確認 |
| LP-01-T09 | 隔離確認と試験手順の合意後に送信成功/失敗、完了ページへの遷移、通知、ログを確認 |
| LP-01-T10 | 完了ページのタグ、noindex、戻りリンク、CSS/JS、PC/SP表示、計測イベントを安全な条件で確認 |
| LP-01-T11 | ScrollHint の定義と読み込み、JS のエラー、既存イベント処理、フォーム関連JSの競合を確認 |

### 9.7 現時点の判定

LP本体・完了ページのコード上の対応とフォーム出力方法、交換LPの完了イベント処理を確認した。LP本体の表示6項目はユーザーのチェック欄に基づき確認済み。ASSET-01 と SEO-01 の既報告も参照する。フォーム送信・通知、実際のプラグイン設定、完了画面と計測は未確認。送信・完了ページの試験は環境分離を確認するまで保留する。後続の通常フォーム調査は FORM-01、住所自動入力の基本確認は ADDRESS-01 を参照。

## 10. FORM-01：問い合わせ・採用・フォーム完了処理

### 10.1 機能の概要

通常ページの問い合わせと採用エントリーについて、入力・確認・完了の各テンプレート、Contact Form 7 のフォーム出力、共通のアセット・SEO・パンくず・住所入力・計測への依存関係を扱う。LPのフォームは LP-01 を参照。コード確認基準は `2c3fae482cc28aad8bef39537713a37318b9a94d`。前基準との差分は `docs/feature-index.md` の追加のみで、テーマコードは変更されていない。実際の固定ページ割り当て、フォーム登録・遷移設定、サーバー上の稼働コードの完全一致は未確認。

### 10.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| 問い合わせ入力 | [`theme/page-contact_corporate.php`](../theme/page-contact_corporate.php) | `id="contact"`、`do_shortcode()`、Contact Form 7 のコード上の ID `9a1f333`、`html_class="h-adr"`（36行） |
| 問い合わせ確認 | [`theme/page-contact_corporate-confirm.php`](../theme/page-contact_corporate-confirm.php) | `id="confirm"`、`do_shortcode()`、Contact Form 7 のコード上の ID `5655751`（24行） |
| 問い合わせ完了 | [`theme/page-contact_corporate-thanks.php`](../theme/page-contact_corporate-thanks.php) | `id="thanks"`、トップページへの戻りリンク。採用完了テンプレートと内容同一 |
| 採用入力 | [`theme/page-recruit.php`](../theme/page-recruit.php) | `id="entry"`、`do_shortcode()`、Contact Form 7 のコード上の ID `c490473`、`html_class="h-adr"`（893行）。別経路として外部採用サイトへのリンク（896行付近） |
| 採用確認 | [`theme/page-recruit-confirm.php`](../theme/page-recruit-confirm.php) | `id="confirm"`、`do_shortcode()`、Contact Form 7 のコード上の ID `ce81b7e`（24行） |
| 採用完了 | [`theme/page-recruit-thanks.php`](../theme/page-recruit-thanks.php) | `id="thanks"`、トップページへの戻りリンク。問い合わせ完了テンプレートと内容同一 |
| 共通ヘッダー・フッター | [`theme/header.php`](../theme/header.php)、[`theme/footer.php`](../theme/footer.php) | `get_header()` / `get_footer()` から利用。GTM、通常ナビゲーション、固定問い合わせボタン、`wp_head()` / `wp_footer()` |
| 通常ページのSEO・パンくず | [`theme/functions.php`](../theme/functions.php)、[`theme/include/common-breadcrumb.php`](../theme/include/common-breadcrumb.php) | `ts_get_noindex_page_slugs()`（276〜288行付近）、`ts_adjust_robots_meta()`、`my_static_breadcrumb_adder()`、`bcn_display_list()`。COMMON-01 / SEO-01 参照 |
| 住所入力 | [`theme/functions.php`](../theme/functions.php)、[`theme/js/yubinbango/yubinbango.js`](../theme/js/yubinbango/yubinbango.js) | `ts_enqueue_yubinbango()`（1314〜1359行）、`window.tsYubinbangoDataUrl`、ローカル住所データ。ADDRESS-01 参照 |
| 通常JS | [`theme/js/_scripts.js`](../theme/js/_scripts.js)、[`theme/js/scripts.js`](../theme/js/scripts.js) | 共通ナビゲーション等。確認した原本から CF7 の確認・完了遷移制御は特定できない |
| フォームの共通スタイル | [`theme/scss/pages/_contact.scss`](../theme/scss/pages/_contact.scss)、[`theme/scss/import/_form.scss`](../theme/scss/import/_form.scss)、[`theme/scss/import/_form-tooltip.scss`](../theme/scss/import/_form-tooltip.scss) | `_contact.scss` から `@forward` するフォーム・ツールチップ用スタイル。`.contact_page`、`.contact_form` 等 |
| 採用スタイル・生成入口 | [`theme/scss/pages/_recruit.scss`](../theme/scss/pages/_recruit.scss)、[`theme/scss/style.scss`](../theme/scss/style.scss)、[`theme/css/style.css`](../theme/css/style.css) | `.recruit_entry`、`@use "pages/contact"` / `@use "pages/recruit"`、通常ページ用 CSS |
| Snow Monkey Forms の別経路 | [`theme/functions.php`](../theme/functions.php) | `smf.submit`（1245〜1308行）、`snow_monkey_forms/custom_mail_tag`（1570〜1583行）。前者は交換LPの指定DOM ID・完了遷移、後者は `send_datetime` に `wp_date('Y/m/d H:i:s')` を返す。通常の CF7 フォーム処理と混同しない |

### 10.3 処理経路と設定

| 機能 | 入力画面の想定スラッグ | 確認画面の想定スラッグ | 完了画面の想定スラッグ |
|---|---|---|---|
| 問い合わせ | `contact_corporate` | `contact_corporate-confirm` | `contact_corporate-thanks` |
| 採用 | `recruit` | `recruit-confirm` | `recruit-thanks` |

- 入力・確認ページはそれぞれ別の Contact Form 7 ショートコードを出力する。上記はテンプレート名やテーマの条件に基づく対応であり、入力から確認、確認から完了への実際の遷移・データ引き継ぎ・メール送信が正常であると確認したものではない。フォームの登録内容、追加設定、プラグイン、DBや別スクリプトによる制御を読み取り調査する必要がある。
- `ts_enqueue_yubinbango()` は両機能の入力・確認スラッグを対象とする。入力ショートコードは `h-adr` を指定する。後続の ADDRESS-01 で入力画面の住所自動入力の基本動作をユーザー報告により確認済み。住所項目の実際の全クラス指定は未確認。確認ショートコードにはその属性を直接指定していない。フォーム側での指定の可能性は残る。
- 確認・完了の4スラッグは noindex の指定対象。共通ヘッダーに GTM の読み込みが存在するため、完了ページを直接開くことにも計測上の副作用があり得る。noindex の最終出力や実際の計測条件・外部送信先は未検証。
- 採用ページの外部採用サイトへのリンクは、ページ内の CF7 フォームとは別経路。リンク先の応募処理・個人データの扱いは未確認。
- 交換LPの Snow Monkey Forms については LP-01 の完了イベントを参照。`send_datetime` のメールタグ置換はコード上の処理であり、実際にそのタグが利用されているか、メールが送信されるかは未確認。

### 10.4 変更時の影響範囲

- フォームID・固定ページスラッグ・フォーム項目の変更時は、入力・確認・完了の対応、値の引き継ぎ、必須項目・バリデーション、戻る操作、メール通知、保存先・外部連携・計測を確認する。
- 共通フォームスタイルの変更は問い合わせ・採用の両方、および同じクラスを使用する他画面に影響する可能性がある。通常用CSSを生成し、PC/SP と関連フォームの表示を確認する。LP用CSSは別系統として確認する。
- スラッグ・共通フックの変更は ASSET-01、COMMON-01、SEO-01、ADDRESS-01、LP-01 への影響を確認する。PHP変更時は README に従い `composer check` と `composer wpcs:new` を実行する。
- メール・保存・外部API・計測を伴う操作は、テスト環境での分離と復旧方法の確認後、承認済み手順とダミーデータで実施する。実際の顧客情報・応募者情報・認証情報・送信先等は記録しない。

### 10.5 基本表示確認記録（2026-12-04、ユーザー報告）

テストサイトの入力画面の閲覧・表示確認として、ユーザーから下記6項目すべて正常との明示的な報告を受領。フォーム入力・確認ボタンの押下・送信・確認/完了ページへの直接アクセスを含まない確認手順を案内した。送信処理や通知、実際のプラグイン設定、稼働コードの完全一致を検証したものではない。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| FORM-01-T01 | 問い合わせページの主要コンテンツが正常に表示される | 正常（ユーザー報告） |
| FORM-01-T02 | 問い合わせフォームの入力欄が正常に表示される | 正常（ユーザー報告） |
| FORM-01-T03 | 問い合わせページのスマートフォン表示に崩れがない | 正常（ユーザー報告） |
| FORM-01-T04 | 採用ページの主要コンテンツが正常に表示される | 正常（ユーザー報告） |
| FORM-01-T05 | 採用エントリーフォームが正常に表示される | 正常（ユーザー報告） |
| FORM-01-T06 | 採用ページのスマートフォン表示に崩れがない | 正常（ユーザー報告） |

### 10.6 追加確認・保留事項

| テスト ID | 確認内容 |
|---|---|
| FORM-01-T07 | 固定ページ・テンプレート・フォームID、プラグインの状態、確認・完了遷移と値の引き継ぎの設定元を読み取り確認 |
| FORM-01-T08 | メール通知、データ保存、外部連携、GTM/広告計測等のテスト/本番分離、隔離と復旧方法の確認 |
| FORM-01-T09 | 隔離・承認後、ダミーデータで入力から確認、戻る操作、入力値の保持、必須項目・不正入力の処理を確認 |
| FORM-01-T10 | 隔離・承認後、両フォームの送信成功/失敗、完了遷移、通知、保存、二重送信防止、ログを確認 |
| FORM-01-T11 | 安全な条件で確認/完了ページのPC/SP表示、noindex、パンくず、戻りリンク、計測、アセットを確認 |
| FORM-01-T12 | 住所入力（ADDRESS-01 参照）、共通フォームスタイル、外部採用リンクの対応、Console・PHPログの確認 |

### 10.7 現時点の判定

主要テンプレート・フォーム出力・共通フック・アセットのコード上の対応を確認し、基本表示6項目はユーザー報告で正常。実際の確認/完了遷移・送信・通知・保存・計測は未確認で、環境分離と試験手順の承認まで保留する。CF7の確認・完了遷移の設定元は未特定。入力画面の住所自動入力の基本動作は ADDRESS-01 を参照。

## 11. SIM-01：業務用エアコンの費用シミュレーション

### 11.1 機能の概要

馬力・年式・稼働条件・電気代単価を入力し、現状と更新後の推定電気代、削減額・削減率を比較する。計算は調査したテーマの JavaScript 内で行う。コード確認基準：`2c3fae482cc28aad8bef39537713a37318b9a94d`。機器代・工事費・リース料を含む総費用の計算ではなく、実機の省エネ性能や算定係数の妥当性を保証しない。

### 11.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| 入力・結果領域 | [`theme/page-costaircon.php`](../theme/page-costaircon.php) | `unitList`、`addUnitBtn`、`electricityUnit`、`billAmount`、`billKwh`、`currentBill`、`results`、`detailRows`、`contactCta`（30〜207行付近） |
| 読み込み | [`theme/functions.php`](../theme/functions.php) | `theme_enqueue_js_only_optimized_assets()`、通常ページ分岐の `is_page('costaircon')`、ハンドル `prohibited`、jQuery 依存（829〜831行付近） |
| JS 原本 | [`theme/js/_simulation.js`](../theme/js/_simulation.js) | `ageFactors`、`baseKwByHp`、`newBasisMaster`、`hpOptions`、`ageOptions`、`defaultUnits`（6〜78行）、`addUnit()`、`refreshUnitNumbers()`、`getNewBasisKw()`、`getBaseKw()`（128〜251行） |
| 入力検証・計算 | 同上 | `collectInput()`（288〜372行）、`calculate()`（374〜422行）、`roundToTwo()`、`parseNumberValue()` |
| 結果表示・操作 | 同上 | `renderInvalidResult()`（438〜491行）、`renderResult()`（493〜599行）、`toggleUnitCalculator()`、`applyUnitPriceFromBill()`、`resetAll()`、`updateRealtimeResult()`、イベント登録（601〜720行） |
| JS 配信用 | [`theme/js/simulation.js`](../theme/js/simulation.js) | enqueue 対象。原本変更後に再生成。今回の調査で生成物の完全一致は再検証していない |
| スタイル | [`theme/scss/pages/_costaircon.scss`](../theme/scss/pages/_costaircon.scss)、[`theme/scss/style.scss`](../theme/scss/style.scss)、[`theme/css/style.css`](../theme/css/style.css) | `.costaircon_page`、`.results`、`.results.has-error`、単価計算パネル・比較グラフ・PC/SP レイアウト。通常用 CSS |

### 11.3 処理経路と計算条件

- ページ表示後、`resetAll()` が1台分の初期値を生成し、電気代単価30円/kWh、任意項目空欄に設定する。`updateRealtimeResult()` → `collectInput()` → `calculate()` → `renderResult()` の経路で初期表示・入力変更時の計算を行う。エラー時は `showError()` と `renderInvalidResult()` が警告を表示し、金額・グラフ・内訳を無効化して相談CTAを非表示にする。
- 現状消費電力は馬力別の `baseKwByHp` に年式係数 `ageFactors` を掛け、小数第2位まで丸める。更新後の消費電力は `newBasisMaster` から対象馬力以上の最初の値を選び、小数第2位まで丸める。マスター外にはフォールバック処理がある。現行選択肢は1.5〜12馬力の13種類。型番による自動判定は行わない。
- 1台の年間稼働時間＝1日の稼働時間×月の稼働日数×年間稼働月数。年間電気代＝推定消費電力(kW)×年間稼働時間(h)×電気代単価(円/kWh)。各台の現状・更新後の年間金額を合計し、年間削減額＝現状−更新後、月間削減額＝年間削減額÷12、10年間削減額＝年間削減額×10、削減率＝年間削減額÷現状年間電気代×100。金額は表示時に円単位で丸め、削減率は小数第1位で表示する。10年間の値は単純な10倍であり、料金変動等は考慮しない。
- `applyUnitPriceFromBill()` は正の請求額・使用量から円/kWhを算出し、小数第1位に丸めて反映する。メーカー名は計算に使わない。任意の現在月額電気代は参考表示と月間削減額との比率にのみ用い、入力欄から離れた際に円単位へ丸める。0円の場合は比率を算出しない。
- 稼働時間は0超24以下、月の稼働日数は1〜31の整数、年間稼働月数は1〜12の整数。電気代単価のJS検証は0超だが、HTMLの min とエラー文は1以上。仕様との整合は追加調査候補。最後の1台は削除できない。
- 読み取った計算原本に計算目的のDB接続・外部API呼び出しは見当たらない。ただしプラグインや共通計測タグの通信、実際の配信用JS・稼働コードの全一致は未確認。相談CTAは問い合わせページ・電話へのリンクであり、計算処理と区別する。

### 11.4 変更時の影響範囲

- 係数・消費電力マスター・丸め・単価・稼働条件の変更は、月間/年間/10年間の削減額、削減率、比較グラフ、内訳、参考表示に影響する。算定基準の根拠と代表値・境界値・複数台の計算を確認する。
- DOM ID、入力欄、クラスを変更する際は PHP テンプレート、JS 原本と生成物、SCSS、エラー時の表示を照合する。スラッグ変更時は enqueue 条件（ASSET-01）も確認する。
- JS/SCSS の変更後は README の手順で配信用ファイルを再生成する。PHP 変更時は `composer check` と `composer wpcs:new` を実行する。PC/SP、コンソール、必要に応じて実行時ログを確認する。実顧客の電気料金・契約情報は使わない。

### 11.5 基本動作確認記録（2026-12-04、ユーザー報告）

テストサイトでダミー値による下記7項目について、ユーザーから全て正常との明示的な報告を受領。期待値は調査した原本の式によるもので、実際の機器性能・削減効果や全条件の正確性を確認したものではない。問い合わせ・電話ボタンの操作や送信を含まない手順を案内した。

初期条件：1台、3馬力、2010〜2014年、8時間/日、22日/月、10か月/年、30円/kWh。推定消費電力は現状2.39kW、更新後1.30kW、年間稼働時間1,760h。現状126,192円/年、更新後68,640円/年、年間削減57,552円、月間削減4,796円、10年間575,520円、削減率45.6%（表示丸め）。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| SIM-01-T01 | 初期状態で月間4,796円、年間57,552円の削減額が表示される | 正常（ユーザー報告） |
| SIM-01-T02 | 稼働時間を4時間にすると月間2,398円。確認後8時間へ戻す | 正常（ユーザー報告） |
| SIM-01-T03 | 初期条件の1台を追加すると2台・月間9,592円。追加分削除で復帰 | 正常（ユーザー報告） |
| SIM-01-T04 | ダミー請求額40,000円、使用量1,200kWhから33.3円/kWhを反映 | 正常（ユーザー報告） |
| SIM-01-T05 | 稼働時間0で警告・結果無効、8時間へ戻すと再計算 | 正常（ユーザー報告） |
| SIM-01-T06 | リセットで初期条件の1台・月間4,796円へ戻る | 正常（ユーザー報告） |
| SIM-01-T07 | スマートフォンで入力欄・結果・グラフ・内訳が正常に表示される | 正常（ユーザー報告） |

### 11.6 追加確認候補（未実施）

| テスト ID | 確認内容 |
|---|---|
| SIM-01-T08 | 全馬力・年式の算定係数と根拠、更新後マスターの切り上げ選択、丸め、複数台の異なる条件を検証 |
| SIM-01-T09 | 単価0〜1未満、空欄、負数、稼働時間・日数・月数の境界、小数、極端な数値を確認。HTML制約とJS検証の差を整理 |
| SIM-01-T10 | 請求額/使用量の異常値と丸め、任意月額電気代の空欄・0・小数、メーカー名が計算に影響しないことを確認 |
| SIM-01-T11 | 最後の1台の削除制限、異常時のCTA・結果・内訳の状態、復帰、リセットの全項目を確認 |
| SIM-01-T12 | 配信用JSと原本の生成一致、実際の読み込み先・HTTP状態・Console・関連計測通信を確認 |

### 11.7 現時点の判定

コードの主要処理経路と代表的な計算・表示・操作7項目を確認済み（実機はユーザー報告）。算定基準の妥当性、全入力条件、境界値、実際の計測通信と稼働コードの完全一致は未検証。

## 12. ADDRESS-01：郵便番号からの住所入力

### 12.1 機能の概要

郵便番号から住所情報を取得し、対象フォームの住所欄に自動入力する。テーマ内に YubinBango ライブラリと郵便番号データを配置し、住所データ取得先をローカルのテーマ配信先に変更している。コード確認基準：`2c3fae482cc28aad8bef39537713a37318b9a94d`。フォーム自体の送信・通知は FORM-01、LP-01 で別途扱う。

### 12.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| 条件付き読み込み | [`theme/functions.php`](../theme/functions.php) | `ts_enqueue_yubinbango()`、`wp_enqueue_scripts` 優先度20、ハンドル `yubinbango`（1314〜1359行） |
| データ参照先の指定 | 同上 | `get_theme_file_uri('js/yubinbango/data')`、`wp_add_inline_script()` の `before`、`window.tsYubinbangoDataUrl`（1352〜1357行） |
| 住所検索・フォーム反映 | [`theme/js/yubinbango/yubinbango.js`](../theme/js/yubinbango/yubinbango.js) | `YubinBango.Core`、`YubinBango.MicroformatDom`、`window.$yubin`、`DOMContentLoaded`、`keyup`（圧縮済み、1行目） |
| 郵便番号データ | [`theme/js/yubinbango/data/`](../theme/js/yubinbango/data/) | 先頭3桁に対応する JS ファイル。例：`100.js`、`530.js`。引き継ぎ時のツリー確認で951ファイル |
| 保守・取得元 | [`theme/js/yubinbango/README.md`](../theme/js/yubinbango/README.md) | ライブラリ `4e3880c`、データ `7f3060c`（2026-10-08更新分）と記録。MIT ライセンスの記載、ローカル参照への変更、年に数回を目安とするデータ更新手順 |
| 通常フォーム | [`theme/page-contact_corporate.php`](../theme/page-contact_corporate.php)（36行）、[`theme/page-recruit.php`](../theme/page-recruit.php)（893行） | CF7 ショートコードに `html_class="h-adr"` を指定。フォーム内の個々のクラスは管理画面・実DOMの確認が必要 |
| LPフォーム | [`theme/airconcleaninglp.php`](../theme/airconcleaninglp.php)（1206行）、[`theme/airconshuurilp.php`](../theme/airconshuurilp.php)（746行）、[`theme/airconchangelp.php`](../theme/airconchangelp.php)（1119行） | 前2種は CF7、交換は Snow Monkey Forms。テンプレートの出力だけではフォーム内部のクラス指定元は確定できない |

### 12.3 処理経路と条件

- `ts_enqueue_yubinbango()` は管理画面を除外し、固定ページスラッグ `contact`、`contact_corporate`、`contact_corporate-confirm`、`recruit`、`recruit-confirm`、`cleaninglp`、`shuurilp`、`airconchangelp` に限定してライブラリを読み込む。ファイルが存在しなければ登録しない。`filemtime()` をバージョンに使用し、フッターへ出力する。住所データのURLを先にインラインJSで指定する。スラッグは読み込み条件であり、全対象に住所欄が存在することを意味しない。
- `DOMContentLoaded` で `.h-adr` を探索し、国名要素 `.p-country-name` の内容または値が `Japan`、`JP`、`JPN`、`JAPAN` のいずれかの場合、最後の `.p-postal-code` に `keyup` を登録する。分割入力欄の値は連結する。
- 全角数字を半角化し、数字を抽出して7桁の場合に検索する。先頭3桁の `<3桁>.js` を動的な script 要素として読み込み、`window.$yubin` 経由でデータを受け取る。取得済みデータと対象郵便番号がキャッシュにある場合は再利用する。データの都道府県コードと住所情報を住所欄に反映する。
- 住所欄をクリアしてから対応する値を加える処理であり、同じ欄への複数クラス指定・入力済み住所の扱いも変更時に確認する。フォーム本体の登録内容、計測タグ等による別の通信は今回の調査では確定していない。

| HTMLクラス | 役割 |
|---|---|
| `h-adr` | 住所入力対象のフォーム・コンテナ |
| `p-country-name` | 国名（上記判定条件） |
| `p-postal-code` | 郵便番号。分割欄も連結して取得 |
| `p-region-id` | 都道府県コード |
| `p-region` | 都道府県名 |
| `p-locality` | 市区町村 |
| `p-street-address` | 町域等 |
| `p-extended-address` | 追加住所情報 |

### 12.4 変更時の影響範囲

- スラッグ・テンプレート・フォームプラグイン・HTMLクラス・フォーム生成時期を変更すると、読み込み条件や対象フォームの検出、入力イベント、住所反映に影響する。FORM-01、LP-01、ASSET-01 と横断確認する。
- 住所データ更新は専用 README に従い、取得元・コミット・差分・対象ファイルを確認してから行う。ライブラリ変更とデータ更新は区別し、`window.tsYubinbangoDataUrl` のローカル参照への変更を失わない。更新後は対象フォームの回帰確認、読み込み先・HTTP状態を確認する。今回は更新作業や取得元の最新版比較を行っていない。
- 国名要素・郵便番号欄が存在する前提の処理がある。数字を含まない入力では数字抽出結果が null となり `join()` で例外になる可能性がある。`keyup` 以外の入力（貼り付け・自動入力等）、動的なフォーム差し替え、共有コールバックによる通信競合、データ欠損・取得失敗も追加確認候補。現行サイトで障害が再現したとは断定しない。
- 実顧客の郵便番号・住所・入力データ、実URL・Cookie・HAR・ログ全文は共有しない。PHP変更時は README の `composer check` と `composer wpcs:new` を実施する。フォーム送信・確認ボタンの押下・完了ページへのアクセスは環境分離確認まで保留する。

### 12.5 基本動作確認記録（2026-12-04、ユーザー報告）

テストサイトで下記7項目について、ユーザーから全て正常との明示的な報告を受領。確認用郵便番号はリポジトリ内の `100.js` と `530.js` の収録値を照合済み。入力と表示確認、Network の読み取りのみを案内した。フォーム送信や設定変更の確認ではなく、稼働コード全体の基準コミットとの一致も未確認。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| ADDRESS-01-T01 | 問い合わせフォームで `100-0001` → 東京都千代田区千代田 | 正常（ユーザー報告） |
| ADDRESS-01-T02 | 採用フォームで同郵便番号から住所を自動入力 | 正常（ユーザー報告） |
| ADDRESS-01-T03 | クリーニングLPで同郵便番号から住所を自動入力 | 正常（ユーザー報告） |
| ADDRESS-01-T04 | 修理LPで同郵便番号から住所を自動入力 | 正常（ユーザー報告） |
| ADDRESS-01-T05 | 交換LPで同郵便番号から住所を自動入力 | 正常（ユーザー報告） |
| ADDRESS-01-T06 | 問い合わせフォームで `530-0001` へ変更すると大阪府大阪市北区梅田へ切り替わる | 正常（ユーザー報告） |
| ADDRESS-01-T07 | Network で郵便番号入力時にテーマ内の `js/yubinbango/data/100.js` の読み込みを確認 | 正常（ユーザー報告） |

### 12.6 追加確認候補（未実施）

| テスト ID | 確認内容 |
|---|---|
| ADDRESS-01-T08 | 各フォームの `h-adr`、国名・郵便番号・住所欄クラス、分割入力の実設定を読み取り確認。確認画面の確認は隔離後 |
| ADDRESS-01-T09 | 全角・ハイフン・空欄・数字なし・桁不足・未登録番号、貼り付け・自動入力時の挙動と Console を確認 |
| ADDRESS-01-T10 | 異なる先頭3桁の連続入力、キャッシュ再利用、入力済み住所の上書き、複数フォームや動的な表示変更を確認 |
| ADDRESS-01-T11 | データ欠損・取得失敗時の挙動、HTTP状態、他の住所データ取得先の有無、稼働ファイルの一致を確認 |
| ADDRESS-01-T12 | 住所データの取得元更新状況・更新差分・回帰確認手順とローカル配信の維持を確認 |

### 12.7 現時点の判定

主要なコード経路・ローカル住所データ参照と、5種類のフォームの住所自動入力・住所変更・データ読み込みの基本7項目を確認済み（実機はユーザー報告）。実際のフォーム内クラスの全対応、未登録番号や入力境界・通信競合・異常系、データ最新版との比較は未検証。

## 13. EDITOR-01：管理画面・投稿編集・ブロック

### 13.1 機能の概要

WordPress 管理画面における投稿一覧の並び順、既存投稿の編集画面、投稿別 SEO 設定、テーマ独自の囲みブロックとエディタ用アセットを扱う。コード確認基準：`2c3fae482cc28aad8bef39537713a37318b9a94d`。WordPress 本体・プラグインによる投稿タイプ登録、権限、エディタ構成等は実環境の設定にも依存する。実際の保存処理・公開反映は今回の基本確認に含まない。

### 13.2 コードの入口と依存関係

| 役割 | ファイル | 識別子・確認箇所 |
|---|---|---|
| エディタ用コードの読み込み | [`theme/functions.php`](../theme/functions.php)、[`theme/block/functions-include.php`](../theme/block/functions-include.php) | `locate_template('block/functions-include.php', true)`（98行）、`add_my_assets_to_block_editor()`、`enqueue_block_editor_assets`（2〜6行） |
| 独自ブロック登録 | [`theme/block/block_custom.js`](../theme/block/block_custom.js) | `wp.element.createElement`、`wp.blocks.registerBlockType()`、`wp.editor.InnerBlocks`、`custom/section`（6〜39行）、`custom/div`（42〜75行） |
| エディタ用スタイル | [`theme/block/block_style.css`](../theme/block/block_style.css) | `.wp-block-custom-section`、`.wp-block-custom-div`、枠線・余白・擬似要素によるタグ/クラス表示。公開側の本文CSSとは別 |
| SEO 設定欄と保存 | [`theme/functions.php`](../theme/functions.php) | `ts_add_seo_meta_box()`、`ts_render_seo_meta_box()`、`ts_save_seo_meta_box()`、`add_meta_boxes`、`save_post`（389〜481行）、メタボックス ID `ts_seo_settings` |
| 保存値の利用 | [`theme/settings/seo-meta.php`](../theme/settings/seo-meta.php) | `ts_get_seo_settings_post_id()`、`ts_resolve_saved_seo_title()`、`ts_resolve_saved_seo_description()`、`ts_apply_saved_seo_robots()`。公開側 SEO-01 参照 |
| 管理画面の投稿一覧 | [`theme/functions.php`](../theme/functions.php) | `pre_get_posts` 優先度999（1527〜1547行）。`information` の管理画面メインクエリに限定 |
| テーマの基本設定 | [`theme/functions.php`](../theme/functions.php) | `ts_theme_setup()`、`after_setup_theme`（126〜148行）、アイキャッチ画像・画像サイズ・メニュー登録・title-tag 対応 |
| 管理バー・ウィジェット等 | [`theme/settings/settings-import.php`](../theme/settings/settings-import.php) | `show_admin_bar`、`remove_admin_bar()`（95〜101行）、`unregister_default_widget()`、`widgets_init`、サイドバー登録、公開側 `remove_global_styles()` |
| 推奨プラグイン | [`theme/settings/tgmpa.php`](../theme/settings/tgmpa.php)、[`theme/settings/class-tgm-plugin-activation.php`](../theme/settings/class-tgm-plugin-activation.php) | `origintheme_register_required_plugins()`、`tgmpa_register`。Breadcrumb NavXT、ACF、Custom Post Type UI、WP Multibyte Patch は `required=false`。実際の導入・有効状態や投稿タイプ登録元は未確認 |
| サンプル投稿 | [`theme/settings/sample-post.php`](../theme/settings/sample-post.php) | `create_pages_and_setting()`、`setting_pages()`、`wp_insert_post()`。テーマ有効化時の自動生成フックは無効。関数を試験目的で直接呼ばない |
| 公開側の本文表示 | [`theme/single.php`](../theme/single.php)、[`theme/single-service.php`](../theme/single-service.php)、[`theme/scss/_post.scss`](../theme/scss/_post.scss)、[`theme/scss/style.scss`](../theme/scss/style.scss)、[`theme/css/style.css`](../theme/css/style.css) | `the_content()`、`.post_content`、見出し・リスト等。編集画面と公開側のスタイルやレンダリングを区別する |

### 13.3 処理経路と条件

- `functions.php` → `block/functions-include.php` → `enqueue_block_editor_assets` → `add_my_assets_to_block_editor()` → `block-style` と `block-custom`。CSS は `block/block_style.css`、JS は `block/block_custom.js` を読み込む。JS の登録時に依存スクリプトの配列は空、フッター出力を指定している。第5段階の修正（18d4aae）以後は両ファイルの更新時刻をバージョンに使用し、取得不可の場合は WordPress のバージョンに戻す。実機でバージョン指定と表示を確認したとの報告あり。
- `block_custom.js` は `custom/section`（sectionタグ囲み）と `custom/div`（divタグ囲み）を登録する。編集時は div と `InnerBlocks`（`templateLock: false`）で子ブロックを扱う。保存時はそれぞれ section / div と `InnerBlocks.Content` を出力する定義。両方とも anchor 対応を宣言する。エディタ用CSSは実線/破線と擬似要素で囲みを示す。既存ブロックの保存内容との整合や実際の公開HTMLは未検証。
- SEO 設定欄は `get_post_types(array('public' => true), 'names')` の各投稿タイプへ登録する。保存は nonce、autosave、revision、`edit_post` 権限の確認後、正規化したSEOタイトル（最大60文字）・メタディスクリプション（最大160文字）と noindex を `_ts_seo_title`、`_ts_seo_description`、`_ts_seo_noindex` に反映する。空欄・未チェックは該当する現在のキーを削除する。旧キーとの互換性・公開側反映は SEO-01 を参照。これらはコード上の処理であり、今回の実機確認では保存しない。
- `pre_get_posts` の管理画面側の処理は、管理画面かつメインクエリ、`post_type` が `information` の場合に限る。`orderby` GET パラメーターがある場合は処理せず、なければ `orderby=date`、`order=DESC` にする。手動並び替え後の挙動は未検証。
- `remove_admin_bar()` は false を返し、公開側の管理バーを非表示とする設定。推奨プラグインの登録は実際の有効状態の証明ではない。サンプル投稿生成関数は `wp_insert_post()` で公開投稿を作る処理を含むが、自動生成のフックは設定されていない。今回の調査では投稿生成・プラグイン追加を行わない。

### 13.4 変更時の影響範囲

- ブロック名、属性、`edit` / `save` の出力、子ブロックの扱いを変更すると、既存投稿のブロック検証・再編集・保存済みHTML・公開表示に影響し得る。旧投稿の互換性と移行方法を先に確認する。既存ブロック名を安易に変更しない。
- `block_custom.js` の `wp.editor.InnerBlocks` 参照と空の依存配列は、WordPress 更新時のAPI互換性や読み込み順の確認候補。今回の基本表示では異常報告なし。非推奨・障害の有無を別途確認し、先行して変更しない。
- SEO 設定保存の変更は全対象投稿タイプの権限・nonce・autosave・revision・旧メタキー・公開側タグ・noindex に影響する。SEO-01 と合わせて分離済みダミー投稿で確認する。
- 投稿一覧の並び替えを変更する際は管理画面の対象条件、明示的な並び替え、ページ送りと公開側クエリへの副作用を確認する。編集画面用CSSと通常ページ用 SCSS/CSS の生成経路を区別する。PHP変更時は README の `composer check` と `composer wpcs:new` を実施する。
- 実環境のプラグイン設定、顧客・従業員情報、認証情報、編集画面の全文、ログ全文を共有しない。新規投稿・保存・公開・設定変更・プラグイン追加の試験は分離と復旧方法の確認および承認後に行う。

### 13.5 基本表示確認記録（2026-12-04、ユーザー報告）

テストサイトの管理画面で下記6項目すべて正常との明示的な報告を受領。既存記事の編集画面・ブロック追加メニュー・Network の読み取り確認とし、ブロック追加、本文・設定値の変更、新規投稿、保存・公開、プラグイン追加は含まない手順を案内した。既存投稿を開く際に WordPress 標準の編集ロック等が更新され得ることに注意する。保存や公開側の反映を検証したものではなく、稼働コードの完全一致も未確認。

| テスト ID | 操作・期待する結果 | 結果 |
|---|---|---|
| EDITOR-01-T01 | 管理画面と既存投稿一覧が正常に表示される | 正常（ユーザー報告） |
| EDITOR-01-T02 | お役立ち情報の初期一覧が投稿日降順で表示される | 正常（ユーザー報告） |
| EDITOR-01-T03 | 既存のお役立ち情報の編集画面にブロックエディタと本文が正常に表示される | 正常（ユーザー報告） |
| EDITOR-01-T04 | SEOタイトル・メタディスクリプション・noindex の設定欄が表示される | 正常（ユーザー報告） |
| EDITOR-01-T05 | ブロック追加メニューの検索で「sectionタグ囲み」「divタグ囲み」が表示される。追加はしない | 正常（ユーザー報告） |
| EDITOR-01-T06 | Network で `block/block_custom.js` と `block/block_style.css` が正常に読み込まれる | 正常（ユーザー報告） |

### 13.6 追加確認・保留事項

| テスト ID | 確認内容 |
|---|---|
| EDITOR-01-T07 | 投稿タイプ・分類の登録元、エディタ構成、実際のプラグイン有効状態と既存ブロックの利用箇所を読み取り確認 |
| EDITOR-01-T08 | `information` の手動並び替え、ページ送り、他投稿タイプへの影響を確認。Console・PHPログ・アセット依存順とAPI互換性を確認 |
| EDITOR-01-T09 | 分離・承認後、ダミー投稿で独自ブロックの追加・子ブロック・アンカー・追加クラス・保存・再編集・公開側HTMLと表示を確認 |
| EDITOR-01-T10 | 分離・承認後、SEO設定の保存・クリア・権限・nonce・autosave・revision・旧キーと公開側反映を確認（SEO-01 と連携） |
| EDITOR-01-T11 | WordPress 更新時の既存ブロックの検証エラー・互換性・読み込み順、エディタと公開側の本文スタイル、復旧方法を確認 |

### 13.7 現時点の判定

主要なエディタ用アセット、独自ブロック登録、SEO設定、管理画面の並び替えのコード経路を確認し、基本表示6項目はユーザー報告で正常。保存・公開・ブロックの実際の生成HTML・権限別挙動・全投稿タイプの登録設定・更新時の互換性は未検証。今回の基本表示確認をもって当初計画11分類の基本調査は完了とするが、設定・データ変更系の回帰検証は保留する。

## 14. 索引の追加・更新方法

各機能を追加するときは、FAQ-01 と同様に、概要、コードの入口と依存関係、処理経路、影響範囲、実機確認記録、未確認事項を記載します。機能 ID とテスト ID は他の機能の追加で変えません。登録元・稼働コード・依存関係が未確認の項目は、確認済みと混同しないように記載します。

### 14.1 残る横断的な確認・保留条件

| 分野 | 残課題・次の確認 |
|---|---|
| テスト環境の安全性 | 標準DB接続先以外の独自DB接続、メール通知・保存先・外部API・GTM/広告計測の分離、復旧方法の確認。フォーム送信、確認/完了ページへの直接アクセス、管理画面の保存を前提にしない |
| コードと稼働環境 | Git の基準コミットと実際に配信・稼働するファイルの対応、プラグイン・投稿タイプ・分類・固定ページ等の実設定、Console・PHPログの詳細を確認 |
| 既存の調査候補 | CODE-01（分類の使い分け）、CODE-02（LPスラッグとテンプレートの対応）、CODE-03（交換LPフォームIDとDOM ID）、修理LP ScrollHint、SEOタグの内容・JSON-LD、アクセシビリティ、計算入力境界、住所入力異常系、エディタ互換性。各分類の追加テストIDを参照。いずれも未検証条件を障害確定としない |
| 開発環境 | PHPStan level 6 維持、WPCS 残存8件の管理と比較基準保守、書式指摘の整理、追加検証とCI、事務所PCの再現等。索引の完成と開発環境全体の完成を区別する。日常の作業手順は README を参照 |

初版の基本調査完了後は、まず索引を `docs/feature-index.md` に反映し、差分・既存記録を確認して Git 管理する。README の索引案内や残課題の記載は現状と照合して必要に応じて更新する。索引は開発用資料であり、WordPress の配信用テーマに含めたりサーバーへ転送したりしない。

### 14.2 WPCS 改善の回帰確認（2026-12-04）

開発者報告：第1段階（a582ec8）8項目、第2段階（4e7cb7a）8項目、第4段階（a58b2c8）8項目、第5段階（18d4aae）10項目、計34項目正常。既存の基本確認67項目とは別の変更後確認記録であり、重複する画面・機能を含む。

| 段階 | 関連機能・対象 | 確認結果・保留 |
|---|---|---|
| 1 | COMMON-01、SERVICE-01、通常投稿一覧、固定ページ、RSS | 404・プライバシー・セキュリティの画像とTOPリンク、サービスのシミュレーションバナー、リモートサポート表示・リンク、通常投稿一覧のカテゴリー表示・強調、RSS、Console・PHPログが正常 |
| 2 | FORM-01、COMMON-01、SIM-01、固定ページ | 採用の画像・フォーム・外部採用リンク、TOPの画像3点、問い合わせ表示、シミュレーション再計算、固定ページCSS、SP表示、Console・PHPログが正常 |
| 3 | LP-01、FORM-01 | LP完了3ファイルのリンクの出力時エスケープ、問い合わせ・採用の確認/完了4ファイルのクラス属性を修正。静的検査のみ。テスト環境での実行時検証は隔離確認まで保留 |
| 4 | FAQ-01、INFO-01、FORM-01、ADDRESS-01、通常投稿・導入実績 | categories_label() は分類順とリンク・クラスを維持して出力時にエスケープ。Contact Form 7 4箇所は apply_shortcodes() から同等APIの do_shortcode() に変更。4投稿タイプの分類ラベル、問い合わせ・採用の表示と住所入力、SP表示、Console・PHPログが正常。確認ページ2ファイルは第3段階と同じ保留対象 |
| 5 | SEO-01、COMMON-01、INFO-01、LP-01、EDITOR-01、ASSET-01 | タイトル・区切り、お知らせ一覧の遷移・抜粋、お役立ち情報の抜粋、ナビ・スライダー、交換LPタイトル・フォーム、ブロックエディタCSS、section/divブロック動作、CSS/JSバージョン、SP表示、Console・PHPログが正常 |

PHPStan level 6、構文、PHP互換性、非推奨APIはPASS。書式とWPCS全件はFAIL。WPCS は基準76、残存8、Review 0、累計68件解消。基準・規則・除外は維持。残存指摘の判断は README §6.5 を参照。コメント返信設定の分岐、旧WordPressのdefer処理、エディタアセット欠損時の実機動作、送信・確認/完了遷移、通知・計測、投稿保存、本番反映、稼働コードの完全一致は未確認。環境隔離の確認までは送信や完了ページへの直接アクセスを行わない。

## 15. 更新履歴

| 日付 | 内容 |
|---|---|
| 2026-12-04 | 初版。機能一覧の調査計画、FAQ-01 のコード調査と基本動作4項目の実機報告を記録 |
| 2026-12-04 | 作業版更新。COMMON-01 のコード調査と基本動作9項目の実機報告、ASSET-01 のコード調査と実機確認予定を追記 |
| 2026-12-04 | 作業版更新。ASSET-01 の主要アセット4項目の実機報告、INFO-01 のコード調査と実機確認予定を追記 |
| 2026-12-04 | 作業版更新。INFO-01 の基本動作6項目の実機報告、SERVICE-01 のコード調査と実機確認予定を追記 |
| 2026-12-04 | 作業版更新。SERVICE-01 の基本動作6項目の実機報告、SEO-01 のコード調査と実機確認予定を追記 |
| 2026-12-04 | 作業版更新。SEO-01 の代表6ページのタグ件数・JSON-LD存在の報告（JSON文法未検証）、LP-01 のコード調査と表示確認予定、送信・計測の保留条件を追記 |
| 2026-12-04 | v0.7。LP-01 の本体表示6項目（チェック欄6/6）を反映。送信・完了ページ・計測は引き続き未検証・保留。次は FORM-01 |
| 2026-12-04 | v0.8。コード確認基準を `2c3fae4` に進め、FORM-01 の主要コード調査と基本表示6項目のユーザー報告を追記。送信・確認/完了遷移・通知・計測は保留。次は SIM-01 |
| 2026-12-04 | v0.9。SIM-01 のコード調査と基本動作7項目のユーザー報告を追記。算定基準・境界値・計測通信は未検証。次は ADDRESS-01 |
| 2026-12-04 | v0.10。ADDRESS-01 のコード調査・基本動作7項目のユーザー報告を追記。異常系・データ更新は未検証。次は EDITOR-01 |
| 2026-12-04 | v1.0。EDITOR-01 のコード調査・基本表示6項目のユーザー報告を追記。計画11分類の基本調査完了。進捗記述を更新し、残る横断的な確認・保留条件を整理。全機能・保存/送信・異常系の検証完了を意味しない |
| 2026-12-04 | v1.1。WPCS の5段階改善、回帰確認34項目の報告、Contact Form 7 API とエディタアセットバージョンの更新、未確認事項を反映 |
