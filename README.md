# totalsmart — 開発環境・プロジェクト管理

トータルスマートの Web サイトのテーマコード、開発環境の設定、開発ツールを管理するリポジトリです。この README は、環境の準備・復元、日常の開発、検査・ビルド、テスト環境への反映、Git 保存の手順を扱います。

| 資料 | 用途 |
|---|---|
| README.md（本書） | 日常作業の手順と開発環境の整備状況 |
| 環境構築マニュアル（別途管理） | 新しい PC の構築、詳しい操作・設定、トラブル対応 |
| [機能別索引](docs/feature-index.md) | 機能 ID ごとのコード・依存関係・影響範囲・回帰確認・未確認事項 |

作業時は取得した設定ファイル・ロックファイル・スクリプトを正本とし、資料の確認基準との差分を確認します。

WordPress 本体、データベース、サーバーの認証情報、`wp-config.php`、サーバー側のログ・バックアップは、このリポジトリの管理対象ではありません。本番環境への反映・復旧の標準手順は今後整備します。

資料更新日：2026-12-04  
対象ブランチ：`feature/dev_ishii`  
開発ツールの実装基準：[2cbf69c](https://github.com/kaiserdoragon/totalsmart/tree/2cbf69cbd79be7964f462ac6e5e18b161b21a8d0)  
PHPStan level 6 の設定基準：[bf0947a](https://github.com/kaiserdoragon/totalsmart/commit/bf0947ab205980af2c715113b668211188fad37f)  
機能別索引 v1.0 の保存基準：[d72b9e2](https://github.com/kaiserdoragon/totalsmart/tree/d72b9e2d54d1640aafd9e855df61583192b75d84)  
WPCS 比較基準：[08c2a94](https://github.com/kaiserdoragon/totalsmart/tree/08c2a946c9d59175a637772bdab37190e2d0b896)（基準時点の既存指摘 76 件。資料更新で変更しない）

## 目次

- [1. 開発環境の全体像](#1-開発環境の全体像)
- [2. ファイル・フォルダーの役割](#2-ファイルフォルダーの役割)
- [3. 開発環境を準備する](#3-開発環境を準備する)
- [4. 作業を開始する](#4-作業を開始する)
- [5. PHP を編集・整形する](#5-php-を編集整形する)
- [6. PHP を検査する](#6-php-を検査する)
- [7. SCSS・CSS・JavaScript・画像を扱う](#7-scsscssjavascript画像を扱う)
- [8. テスト環境へ反映する](#8-テスト環境へ反映する)
- [9. Git へ保存する](#9-git-へ保存する)
- [10. 別の PC で作業を再開する](#10-別の-pc-で作業を再開する)
- [11. 困ったときの確認方法](#11-困ったときの確認方法)
- [12. 現在の整備状況・今後の課題](#12-現在の整備状況今後の課題)

## 1. 開発環境の全体像

```text
自宅 PC・事務所 PC（Windows）
  VS Code で totalsmart/ を開く
      |
      +-- theme/ のソースコードを編集する
      +-- PHP・Composer・Node.js で整形・検査・ビルドする
      |
      +-- SFTP --> テスト環境で表示・機能を確認する
      +-- SSH --> テスト環境のデバッグログを確認する
      |
      +-- Git --> GitHub に変更を保存する
```

**VS Code で開くのは `totalsmart/`、サーバーへ転送するのは `theme/` 内の必要な配信用ファイルです。**

ローカル PC に WordPress 本体は構築していません。PHP の構文・品質・互換性などはローカルで検査し、WordPress 上での実際の動作はテスト環境で確認します。

テスト環境と本番環境では同じリポジトリを使用していますが、SFTP の接続先は別々に管理します。GitHub へのプッシュだけではサイトへ反映されません。ブランチと各サーバーの稼働コードとの対応は今後明確にします。

テスト・本番は別契約・別ドメインで、WordPress 標準 DB の接続先は分離済みとの開発者報告があります。独自 DB 接続、メール、外部 API、計測等の分離は未確認です。試験の保留条件は [8.3](#83-動作確認する) を参照します。

### 開発・実行環境

| 項目 | 現在の環境 |
|---|---|
| 開発 PC | Windows（自宅・事務所） |
| エディタ | VS Code |
| コマンド実行 | VS Code の PowerShell ターミナル |
| バージョン管理 | Git・GitHub・Sourcetree |
| ローカル PHP | PHP 8.3.37（CLI） |
| Composer | 2.11.3 |
| Node.js・npm | 導入済み。実機のバージョンは `node -v`、`npm -v` で確認 |
| サーバー | さくらのレンタルサーバ スタンダード（テスト・本番は別契約） |
| サーバー PHP | PHP 8.3.37（モジュール版） |
| WordPress | テスト・本番とも 7.1.5（開発者による確認値） |
| データベース | MySQL 8.0.46（両環境のサイトヘルス確認値）。標準 DB の接続先は分離済み |

PHP・Composer・WordPress のバージョンは従来の構築時の確認値です。別 PC への構築やソフトウェアの更新時には、実際のバージョンと対応状況を確認してください。

## 2. ファイル・フォルダーの役割

### 2.1 プロジェクト直下

```text
totalsmart/
├── .phpstan-deps/          PHPStan 用の外部プラグインファイル（ローカル）
├── .vscode/                VS Code の編集・タスク・SFTP 接続設定
├── dist/                   画像圧縮結果の一時出力先（実行時に生成）
├── docs/                   機能別索引（feature-index.md、Git で共有）
├── node_modules/           npm でインストールする開発ツール（ローカル）
├── quality/                WPCS の比較基準（Git で共有）
├── scripts/                PHP の検査・単体テスト実行スクリプト
├── tests/                  PHP の単体・結合テスト（配信対象外）
├── .wp-integration/        結合テスト専用 WordPress（CI のみ、Git 管理外）
├── .phpunit-tools/         PHPUnit の固定版 PHAR（ローカル）
├── .phpunit.cache/         PHPUnit のキャッシュ（ローカル）
├── theme/                  WordPress テーマのソース・配信用ファイル
├── vendor/                 Composer でインストールする開発ツール（ローカル）
├── .editorconfig           編集時の文字コード・改行・インデント
├── .gitattributes          Git の改行コードなどの属性設定
├── .gitignore              Git 管理から除外するファイル・フォルダー
├── .prettierrc.json         Prettier の整形設定
├── .stylelintrc.js          Stylelint の検査設定
├── composer.json           PHP の依存関係と検査コマンド
├── composer.lock           PHP の依存関係の固定バージョン
├── phpunit.xml.dist        PHPUnit の単体テスト設定
├── phpunit.integration.xml.dist  PHPUnit の結合テスト設定
├── imagemin.mjs            画像圧縮スクリプト
├── package.json            Node.js の依存関係と実行コマンド
├── package-lock.json       Node.js の依存関係の固定バージョン
├── phpcs-format.xml        PHP 書式検査・自動整形の設定
├── phpcs.xml.dist          WordPress 品質・セキュリティ検査の設定
├── phpcs-compatibility.xml PHP バージョン互換性の検査設定
├── phpcs-wp-deprecated.xml WordPress 非推奨 API の検査設定
├── phpstan.neon.dist       PHPStan の静的解析設定
└── README.md               この作業手順書
```

`dist/` は画像圧縮時に生成されます。GitHub の確認時点では追跡されていませんが、現在の `.gitignore` には除外設定がないため、誤ってステージングしないよう注意します。

### 2.2 WordPress テーマ（`theme/`）

主なファイル・フォルダーは次のとおりです。全ファイルを列挙したものではありません。

| ファイル・フォルダー | 役割・主な用途 |
|---|---|
| `functions.php` | テーマの共通機能、WordPress のフック、CSS・JS の読み込みなど |
| `header.php` / `header-service.php` / `footer.php` | 共通ヘッダー・フッター |
| `front-page.php` | トップページ用テンプレート |
| `page.php` / `page-*.php` | 固定ページ用テンプレート |
| `single.php` / `single-*.php` | 個別投稿用テンプレート |
| `archive.php` / `archive-*.php` | 投稿・カスタム投稿の一覧テンプレート |
| `taxonomy-*.php` | タクソノミー用テンプレート |
| `404.php` | ページが見つからない場合のテンプレート |
| `style.css` | テーマ情報などを含む WordPress テーマ用 CSS。`css/style.css` とは別ファイル |
| `include/` / `block/` | テンプレートから読み込む共通部品 |
| `settings/` | テーマ関連の設定・ライブラリ |
| `scss/` | CSS の元になる SCSS ソース |
| `css/` | ブラウザで読み込む CSS ファイル |
| `js/` | 編集用 JavaScript（`_` 付き）、圧縮済み JavaScript、外部ライブラリ |
| `img/` / `video/` | 画像・動画などの素材 |
| `cleaninglp/` / `shuurilp/` / `airconchangelp/` | 各ランディングページ用の CSS・JS・画像など |

変更するファイルは、[機能別索引](docs/feature-index.md) を入口に、テンプレート階層、読み込み元、関連する CSS・JS・WordPress 側の設定を確認して決めます。

`theme/settings/class-tgm-plugin-activation.php` は外部ライブラリです。書式検査・WPCS・PHPStan の分析・互換性検査では除外し、PHP 構文検査には含めます。

### 2.3 開発用フォルダー

| フォルダー | 用途 | 復元・管理方法 |
|---|---|---|
| `vendor/` | PHPCS・PHPCBF・PHPStan など | `composer install` |
| `node_modules/` | Sass・UglifyJS・Prettier・Stylelint・画像圧縮など | `npm ci` |
| `.phpstan-deps/` | Breadcrumb NavXT のクラス定義を PHPStan が参照 | [3.4](#34-phpstan-用の外部ファイルを準備する) |
| `scripts/` | `lint.php`（構文検査）、`check.php`（一括検査）、`wpcs-new.php`（WPCS 比較） | Git で共有 |
| [`docs/feature-index.md`](docs/feature-index.md) | 機能別のコード・依存関係・テスト記録 | Git で共有。コード変更・確認結果に応じて更新 |
| `quality/wpcs-baseline.json` | 基準コミット・既存 WPCS 指摘の記録 | Git で共有。確認なしで更新しない |
| `.vscode/` | 共通の編集設定・タスク、PC ごとの SFTP 設定 | 共通設定 2 ファイルのみ Git で共有 |
| `dist/` | 圧縮済み画像の一時保存 | 画像圧縮時に生成。必要な結果のみ採用 |

開発用フォルダーとルートの設定ファイルは、WordPress サーバーへアップロードしません。

### 2.4 設定ファイルの使い分け

| 設定ファイル | 設定内容 |
|---|---|
| [`.editorconfig`](.editorconfig) | テーマ PHP の UTF-8、LF、スペース 2 個のインデント |
| [`.gitattributes`](.gitattributes) | テーマ PHP・VS Code 共通設定の Git 上の改行を LF に固定 |
| [`.gitignore`](.gitignore) | 依存ライブラリ・認証設定などの除外 |
| [`.vscode/settings.json`](.vscode/settings.json) | PHP 保存時の自動整形を無効化、Intelephense の PHP バージョンを 8.3.37 に指定 |
| [`.vscode/tasks.json`](.vscode/tasks.json) | PHP のファイル単位の整形・書式検査、WPCS の新規・要確認指摘の検査と問題パネル連携 |
| [`composer.json`](composer.json) / [`composer.lock`](composer.lock) | PHP 開発ツール、実行コマンド、固定バージョン |
| [`phpcs-format.xml`](phpcs-format.xml) | 演算子・制御構文・関数・配列などの PHP 書式 |
| [`phpcs.xml.dist`](phpcs.xml.dist) | WordPress の入力・出力・nonce・SQL・品質など |
| [`phpcs-compatibility.xml`](phpcs-compatibility.xml) | PHP 8.3 互換性の検査 |
| [`phpcs-wp-deprecated.xml`](phpcs-wp-deprecated.xml) | WordPress コアの非推奨 API 検査 |
| [`phpstan.neon.dist`](phpstan.neon.dist) | 解析対象、level 6、PHP 8.3.37、外部クラス |
| [`package.json`](package.json) / [`package-lock.json`](package-lock.json) | Node.js 開発ツール、実行コマンド、固定バージョン |
| [`.prettierrc.json`](.prettierrc.json) | 行幅 100、スペース 2 個、ダブルクォートなどの整形設定 |
| [`.stylelintrc.js`](.stylelintrc.js) | CSS・SCSS の規約・品質検査 |

依存関係の定義ファイルとロックファイルは両方とも Git で管理します。設定ファイルが似ていても、編集・整形・品質・互換性・静的解析の役割は異なります。

## 3. 開発環境を準備する

初めて構築する PC は、Git・VS Code の準備 → クローン → PHP・Composer・Node.js 等の準備 → 依存関係の復元 → 起動確認の順に進めます。インストールの詳細は環境構築マニュアルを参照します。構築済みの PC は [10. 別の PC で作業を再開する](#10-別の-pc-で作業を再開する) を参照します。

### 3.1 GitHub からプロジェクトを取得する

初めに [Git](https://git-scm.com/) と [VS Code](https://code.visualstudio.com/) をインストールします。初めて取得する場合のみ、プロジェクトを置く親フォルダーの PowerShell で実行します。

```powershell
git clone --branch feature/dev_ishii https://github.com/kaiserdoragon/totalsmart.git
cd totalsmart
```

VS Code の「ファイル」→「フォルダーを開く」で `totalsmart/` を開きます。以降のコマンドは、特記がなければ VS Code の PowerShell ターミナルから **`totalsmart/` 直下** で実行します。

```powershell
git branch --show-current
git status --short
```

現在の開発ブランチは `feature/dev_ishii` です。`README.md`、`docs/feature-index.md`、開発環境の設定・ロックファイルが取得できていることを確認します。取得済みの PC では clone し直さず、[10. 別の PC で作業を再開する](#10-別の-pc-で作業を再開する) を参照します。

### 3.2 PC に必要なソフトを準備する

Git と VS Code は前項で準備済みです。残りのソフト・拡張機能を準備します。

| ソフト・拡張機能 | 用途 |
|---|---|
| [Sourcetree](https://www.sourcetreeapp.com/) | Git 操作の GUI（任意） |
| [PHP for Windows](https://windows.php.net/download/) | ローカル PHP CLI |
| [Composer](https://getcomposer.org/) | PHP 開発ツールの管理 |
| [Node.js](https://nodejs.org/)・npm | フロントエンド開発ツールの実行 |
| PHP Intelephense (`bmewburn.vscode-intelephense-client`) | PHP の補完・定義情報 |
| EditorConfig (`editorconfig.editorconfig`) | 編集時の書式設定 |
| SFTP (`natizyskunk.sftp`) | サーバーへのファイル転送 |

現在の構築手順では PHP を `C:\php83` に配置し、Windows の Path に追加しています。PHP CLI の `php.ini` では curl・fileinfo・mbstring・openssl・zip などを有効にし、タイムゾーンを Asia/Tokyo に設定します。インストール・Path・`php.ini` の詳細は別途管理する環境構築マニュアル（Google ドキュメント）を参照してください。

```powershell
git --version
php -v
php --ini
php -m
composer --version
node -v
npm -v
```

必要なコマンドが認識されること、PHP の設定ファイル・拡張機能が正しく読み込まれていることを確認します。Path を変更した場合は VS Code を再起動します。

PHP の自動整形は Composer で導入した PHPCBF と VS Code タスクを使用するため、別途 PHP_CodeSniffer 拡張機能に依存しません。

### 3.3 PHP 開発ツールをインストールする

```powershell
composer install --prefer-dist --no-interaction
```

`composer.lock` に基づいて `vendor/` に開発ツールが復元されます。

| 主なツール | 固定バージョン | 用途 |
|---|---|---|
| PHP_CodeSniffer / PHPCBF | 3.13.6 | 書式・品質検査、自動整形 |
| WordPress Coding Standards（WPCS） | 3.4.1 | WordPress 向け品質検査 |
| PHPStan | 2.3.7 | 静的解析 |
| phpstan-wordpress | 2.0.4 | WordPress 対応の静的解析 |
| wordpress-stubs | 7.1.2 | WordPress 関数・クラスの解析用定義 |
| PHPCompatibility | 10.0.0-alpha2 | PHP 互換性検査 |
| PHPCompatibilityWP | 3.0.0-alpha2 | WordPress 対応の互換性検査 |
| PHPCompatibilityParagonie | 2.0.0-alpha2 | 互換性検査の関連ルール |

PHPCompatibility 系は PHPCS 3 系・WPCS との依存関係を考慮してプレリリース版を固定しています。環境の復元には `composer install` を使用し、依存関係を更新する `composer update` は使用しません。

```powershell
composer validate --no-check-publish
composer run-script --list
php ./vendor/bin/phpcs -i
```

`lint`、`format:check`、`wpcs`、`wpcs:new`、`phpstan`、`compatibility`、`check` の 7 コマンドと検査規約が認識されることを確認します。ライセンス未指定の警告だけであれば、検査コマンドの実行を妨げません。

### 3.4 PHPStan 用の外部ファイルを準備する

PHPStan は Breadcrumb NavXT 7.5.2 の `bcn_breadcrumb` と `bcn_breadcrumb_trail` の 2 クラスを参照します。

```powershell
Test-Path .phpstan-deps/breadcrumb-navxt-7.5.2/breadcrumb-navxt/class.bcn_breadcrumb.php -PathType Leaf
Test-Path .phpstan-deps/breadcrumb-navxt-7.5.2/breadcrumb-navxt/class.bcn_breadcrumb_trail.php -PathType Leaf
```

両方が `True` なら準備済みです。どちらかが `False` の場合は、公式配布ファイルを取得・展開します。

```powershell
$dest = '.phpstan-deps/breadcrumb-navxt-7.5.2'
$zip = '.phpstan-deps/breadcrumb-navxt.7.5.2.zip'

New-Item -ItemType Directory -Path $dest -Force | Out-Null
Invoke-WebRequest `
  -Uri 'https://downloads.wordpress.org/plugin/breadcrumb-navxt.7.5.2.zip' `
  -OutFile $zip -ErrorAction Stop
Expand-Archive -LiteralPath $zip -DestinationPath $dest -Force -ErrorAction Stop
Test-Path "$dest/breadcrumb-navxt/class.bcn_breadcrumb.php" -PathType Leaf
Test-Path "$dest/breadcrumb-navxt/class.bcn_breadcrumb_trail.php" -PathType Leaf
```

最後の 2 件の結果が両方 `True` になることを確認します。取得・展開に失敗した場合はエラーを解決してから進みます。展開と参照の確認後、ZIP ファイルは不要であれば削除できます。

このフォルダーはローカル解析用です。サーバーにインストール・アップロードするものではありません。

### 3.5 フロントエンド開発ツールをインストールする

```powershell
npm ci
npm ls --depth=0
npm run
```

`npm ci` は `package-lock.json` に基づいて `node_modules/` を復元します。実行前にビルドや監視タスクを停止します。復元目的で `npm update` を実行しません。

直接依存 11 種類、npm Scripts 10 種類が認識されることを確認します。ツールの一覧・用途は [7.1](#71-使用ツール) を参照します。

### 3.6 VS Code と検査環境の動作を確認する

Git で管理している `.vscode/settings.json`、`.vscode/tasks.json` は取得済みのため、通常は作成し直す必要はありません。

1. `theme/` 内の PHP ファイルを開き、言語モードが PHP になっていることを確認する。
2. `get_header()` などの WordPress 関数の補完・定義情報を Intelephense で確認する。
3. `Ctrl + Shift + P` → `Tasks: Run Task` → `PHP: Check current file format` を実行する。
4. `composer check` を実行し、6 種類の検査が集計されることを確認する。
5. `composer wpcs:new` を実行し、[6.5](#65-wpcs-の新規要確認指摘を検査する) に従って比較結果を確認する。

```powershell
composer check
Write-Host "Check exit code: $LASTEXITCODE"
composer wpcs:new
Write-Host "WPCS comparison exit code: $LASTEXITCODE"
```

既存の書式・品質上の指摘があるため、結果は [6.3](#63-結果の判断) を基準に判断します。SFTP 接続設定は PC ごとに準備します（[8.1](#81-sftp-の設定)）。SSH 接続とログ閲覧は [8.4](#84-実行時ログを確認する) に従います。事務所 PC では構築済みのサーバー側設定を作り直しません。

## 4. 作業を開始する

通常の開発作業は次の順番で進めます。

1. VS Code で `totalsmart/` を開く。
2. ブランチと未コミット変更を確認し、必要に応じて GitHub の最新変更を取得する。
3. [機能別索引](docs/feature-index.md) から対象の機能 ID を選び、関連ファイル・関数・フック・依存設定・配信用ファイルを確認する。影響範囲と必要なテスト ID・期待結果を決める。
4. 対象ファイルを編集し、必要に応じて整形・ビルドする。
5. 検査・差分・生成結果を確認する。PHP 変更時は `composer check` と `composer wpcs:new` を実行し、既存指摘と新規・要確認指摘を区別する。
6. テスト環境へ必要な配信用ファイルだけを反映する。選定したテスト項目、関連画面、実行時ログを確認する。副作用を伴う操作は [8.3](#83-動作確認する) の条件を先に確認する。
7. 結果・確認環境・コミット・未確認事項を記録し、機能別索引の対応関係や確認結果が変わった場合は更新する。意図したファイルだけをコミット・プッシュする。

```powershell
git branch --show-current
git status --short
```

`git status --short` が空なら、通常の Git 管理対象に未コミット変更は表示されていません。無視対象ファイルの有無やサーバーの状態までは判定できません。別 PC の変更を取り込む場合は [10. 別の PC で作業を再開する](#10-別の-pc-で作業を再開する) を参照します。変更が残っている状態で上書きや強制同期を行わないでください。

## 5. PHP を編集・整形する

### 5.1 基本の書式

`theme/` 内の PHP は UTF-8（BOM なし）、LF、スペース 2 個のインデントを基本とします。保存時の PHP 自動整形は無効にしています。

整形には `phpcs-format.xml` の規約を使用します。既存コードの書式を無関係なファイルまで一括変更しません。

### 5.2 VS Code で整形する（通常の方法）

1. 整形対象の PHP ファイルを開き、`Ctrl + S` で保存する。
2. `Ctrl + Shift + P` でコマンドパレットを開く。
3. `Tasks: Run Task` → `PHP: Format current file` を選択する。
4. タスクの結果と Git 差分を確認する。

検査だけを行う場合は `PHP: Check current file format` を選択します。整形後は PHP 構文検査・必要な品質検査も行います。

### 5.3 PowerShell からファイル単位で整形・検査する

以下は `theme/page-remote.php` の例です。実際の作業対象に置き換えます。

```powershell
# 対象ファイルを書き換える
php ./vendor/bin/phpcbf --standard=phpcs-format.xml theme/page-remote.php
Write-Host "PHPCBF exit code: $LASTEXITCODE"
```

PHPCBF 3 系の終了コード 0 は修正対象なし、1 は修正成功、2 は一部修正不能、3 は実行上のエラーです。2 または 3 の場合は原因を確認してから進みます。

```powershell
php -l theme/page-remote.php
Write-Host "PHP lint exit code: $LASTEXITCODE"

php ./vendor/bin/phpcs --standard=phpcs-format.xml --no-cache theme/page-remote.php
Write-Host "PHPCS exit code: $LASTEXITCODE"

git diff --check
git diff -- theme/page-remote.php
```

構文・書式検査の終了コード 0 を確認します。HTML と PHP が混在するテンプレートでは書式変更でも表示に影響する場合があるため、差分とテスト環境の表示を確認します。

**通常の自動整形には `phpcs-format.xml` だけを使用します。** 品質検査用の `phpcs.xml.dist` を指定した一括自動修正は、通常の整形作業と分けます。

## 6. PHP を検査する

### 6.1 使用するコマンド

以下の検査コマンドは PHP ソースを自動修正しません。

| コマンド | 検査内容 | 設定・処理ファイル |
|---|---|---|
| `composer lint` | PHP 構文エラー | `scripts/lint.php` |
| `composer format:check -- --report=summary` | PHP 書式違反の集計 | `phpcs-format.xml` |
| `composer wpcs` | WordPress 品質・セキュリティ | `phpcs.xml.dist` |
| `composer wpcs:new` | 基準に対応づけられない WPCS 指摘の検出 | `scripts/wpcs-new.php`・`quality/wpcs-baseline.json` |
| `composer phpstan` | 型・関数・クラスなどの静的解析 | `phpstan.neon.dist` |
| `composer compatibility` | PHP 8.3 との互換性 | `phpcs-compatibility.xml` |
| `composer wp:deprecated` | WordPress コアの非推奨関数・クラス・引数・引数値 | `phpcs-wp-deprecated.xml` |
| `composer check` | 構文・書式・WPCS 全件・PHPStan・PHP 互換性・WordPress 非推奨 API の 6 種類を一括検査（`wpcs:new` は含まない） | `scripts/check.php` |

書式違反の詳細は `composer format:check` で確認します。特定ファイルの検査例：

```powershell
composer format:check -- theme/page-remote.php
php ./vendor/bin/phpcs --standard=phpcs.xml.dist --no-cache theme/page-remote.php
```

### 6.2 一括検査の実行

```powershell
composer check
Write-Host "Check exit code: $LASTEXITCODE"
```

一括検査では、途中で不合格になっても残りの検査を実行し、最後に結果を集計します。

2026-12-04 の WordPress 非推奨 API 検査追加後の実機確認結果：

```text
=== Check summary ===
lint             PASS (exit 0)
format:check     FAIL (exit 2)
wpcs             FAIL (exit 2)
phpstan          PASS (exit 0)
compatibility    PASS (exit 0)
wp:deprecated    PASS (exit 0)
Checks: 6 run, 2 failed
Check exit code: 1
```

### 6.3 結果の判断

以下は 2026-12-03〜04 の開発者による実機報告（書式件数は以前の集計）です。作業時は再実行した結果で判断します。

| 検査 | 記録済みの結果 | 判断・次の行動 |
|---|---|---|
| PHP 構文 | PASS。実機で 48 ファイル・失敗 0 件・終了コード 0 を確認済み | 変更後も実際の検査件数・失敗件数と終了コードを確認 |
| PHP 書式 | FAIL。以前の集計では 43 ファイル・5,399 件 | 編集ファイルの指摘と変更による新規指摘を確認（最新の総件数は未再確認） |
| WPCS | FAIL。基準 76 件から累計 68 件を解消し、2026-12-04 の第 5 段階の再検査で 8 件（基準時点は 23 ファイル・65 エラー、11 警告） | 全件検査を維持し、`composer wpcs:new` で新規・要確認指摘を調査 |
| PHPStan | 2026-12-03：level 0 で PASS。2026-12-04：level 6 を正式採用、指摘 0 件 | 終了コード 0。level 7 以上での合格を意味しない |
| PHP 互換性 | PASS。47 ファイル | 終了コード 0 |
| WordPress 非推奨 API | PASS。2026-12-04 の実機報告で指摘 0 件・終了コード 0 | WPCS 3.4.1 の収録済み規則の範囲。未収録の API・動的呼び出し・プラグイン独自の非推奨処理は別途確認 |
| 一括検査 | 4 合格・2 不合格 | 6 種類の検査が実行・集計されたことを確認 |

`composer check` は全検査が合格なら終了コード 0、1 種類以上不合格なら終了コード 1 です。記録済みの結果では既存の指摘により 1 でした。終了コード 1 は不合格があることを示すため、毎回内訳を確認します。同じ件数でも新規指摘がないことの証明にはならないため、変更箇所を個別に確認します。

構文検査の件数を確認する場合：

```powershell
composer lint
Write-Host "Lint exit code: $LASTEXITCODE"
```

対象ファイル数は今後の変更によって増減します。上表の過去の件数を固定の合格条件にしません。

2026-12-04 の level 1 採用記録（開発者の実機報告）：

- 試験解析の指摘は 14 件。`settings/settings-import.php` の `remove_action()` の余分な第 4 引数 5 件を削除（[4e9c828](https://github.com/kaiserdoragon/totalsmart/commit/4e9c828e5a6ec90bbeaa6c5a881c82b41160dc08)）。固定ページ 9 ファイルで `$post->post_name` の参照を `(string) get_post_field('post_name', null, 'raw')` に変更（[fb6859c](https://github.com/kaiserdoragon/totalsmart/commit/fb6859ca841d857f1d497ac0435eb43296088db1)）。指摘は 14 → 9 → 0 件、除外設定の追加なし。
- 設定変更前の `composer check` は 3 合格・2 不合格（書式・WPCS）。`composer wpcs:new` は Baseline 76、Current 76、Existing 76、Review 0、Baseline unmatched 0。書式違反の最新総件数は未再確認。
- テスト環境に変更した PHP 10 ファイルを反映し、共通処理 6 項目・固定ページの基本回帰 8 項目が正常との報告。問い合わせ・採用の確認/完了ページ 4 ファイルの実行時検証は隔離確認まで保留。本番反映・稼働コードの完全一致は未確認。
- `phpstan.neon.dist` の level 1 を正式採用し、`composer phpstan` で指摘 0 件。設定基準は [2982a99](https://github.com/kaiserdoragon/totalsmart/commit/2982a998f787baa4fe7c5d474279af9d24b940bc)。

2026-12-04 の level 4 採用記録（開発者の実機報告）：

- level 2・3 は追加修正なしで指摘 0 件。level 4 の試験解析では、`functions.php` の `function.alreadyNarrowedType` 1 件と `single-service.php` の `nullCoalesce.offset` 3 件が発生。
- `Include_my_php()` の属性取得を直接参照に変更し、文字列型の検証・許可ファイル一覧・パス制限・ファイル存在と読み取り権限の検証は維持。サービス詳細テンプレートでは使用されない代替値 3 件を削除（[cdfec9e](https://github.com/kaiserdoragon/totalsmart/commit/cdfec9e0fbd4bd2f3894cb8bf42686cee799bc1d)）。level 4 の再解析は指摘 0 件、除外設定の追加なし。
- 設定変更前の `composer check` は 3 合格・2 不合格（書式・WPCS）。`composer wpcs:new` は Baseline 76、Current 76、Existing 76、Review 0、Baseline unmatched 0。書式違反の最新総件数は未再確認。
- テスト環境へ変更した 2 ファイルを順次反映し、`single-service.php` の回帰確認 7 項目、`functions.php` の基本回帰確認 7 項目、既存ショートコード経由のパンくず表示は正常との報告。実環境でのショートコード異常入力、確認/完了ページ 4 ファイルの実行時検証、本番反映、稼働コードの完全一致は未確認。
- `phpstan.neon.dist` を level 4 に変更し、正式設定での `composer phpstan` は指摘 0 件（[7bf38ad](https://github.com/kaiserdoragon/totalsmart/commit/7bf38ad339c1da7122897adc032e5d6ddd103ab4)）。level 1 の 14 件と合わせて 18 件を解消。

2026-12-04 の level 5 採用記録（開発者の実機報告）：

- 試験解析の `argument.type` 5 件を解消。`functions.php` で不要な `walker` 指定を省略、`str_replace()` の検索値を文字列化、`bcn_breadcrumb()` のテンプレートと URL を空文字列に変更。`single.php` の投稿者 ID を整数化（[6a4206b](https://github.com/kaiserdoragon/totalsmart/commit/6a4206be47885a3b3b877772bd4833ac02674579)）。
- WPCS 比較で既存指摘の行変更により Review 1、Baseline unmatched 1。基準の同一指摘を確認し、`wp_pagination()` の戻り値を文字列の場合のみ `wp_kses_post()` で出力するよう修正（[e178ad6](https://github.com/kaiserdoragon/totalsmart/commit/e178ad62f073414719efc1128b9c32ddbc4ee076)）。再検査で Baseline 76、Current 75、Existing 75、Review 0、Baseline unmatched 1。基準・規則・除外設定は維持。
- `composer check` は 3 合格・2 不合格（書式・WPCS）。level 5 の再解析は指摘 0 件。書式違反の最新総件数は未再確認。
- テスト環境へ 2 ファイルを順次反映。`single.php` の記事詳細・FAQ・投稿者 JSON-LD 等 7 項目、`functions.php` のナビゲーション・パンくず・FAQ / information / サービス一覧のページ送り・1 ページ時の非表示・管理画面・Console / PHP ログ等 12 項目が正常との報告。合計 19 項目。確認/完了画面の実行時検証、本番反映、稼働コードの完全一致は未確認。
- level 5 を正式採用し、正式設定の `composer phpstan` は指摘 0 件（[84b9ae5](https://github.com/kaiserdoragon/totalsmart/commit/84b9ae5fccb27dc4514cd34df1db3a576e6bd075)）。累計 23 件の PHPStan 指摘と WPCS 既存指摘 1 件を解消。

2026-12-04 の level 6 採用記録（開発者の実機報告）：

- 試験解析の型情報不足 97 件（`missingType.return` 58 件、`missingType.parameter` 37 件、`missingType.iterableValue` 2 件）を解消。PHP 7 ファイル・59 関数に主に PHPDoc で引数、戻り値、配列要素の型情報を補完。`is_parent_slug()` の暗黙的な null 戻り値を明示。`phpstan.neon.dist` の `scanFiles` に Breadcrumb NavXT 7.5.2 の `class.bcn_breadcrumb_trail.php` を追加（[2b4aa6b](https://github.com/kaiserdoragon/totalsmart/commit/2b4aa6b8c5bc55b5a9dfa84af14ba0d64a37ded2)）。実行時の型強制や除外設定の追加なし。
- level 6 の再解析は指摘 0 件。`composer check` は 3 合格・2 不合格（書式・WPCS）。`composer wpcs:new` は Baseline 76、Current 75、Existing 75、Review 0、Baseline unmatched 1。基準・規則は維持し、書式違反の最新総件数は未再確認。
- テスト環境へ PHP 7 ファイルを順次反映。関連ファイル 6 件の共通設定・SEO・OGP・管理画面・ブロックエディタ等 9 項目、`functions.php` の共通表示・SEO・JSON-LD・一覧・FAQ 検索・フォーム表示・住所入力・料金シミュレーション・LP・ショートコード・管理画面・ログ等 15 項目が正常との報告。計 24 項目。送信・確認/完了画面・保存処理の検証、本番反映、稼働コードの完全一致は未確認。
- level 6 を正式採用し、正式設定の `composer phpstan` は指摘 0 件（[bf0947a](https://github.com/kaiserdoragon/totalsmart/commit/bf0947ab205980af2c715113b668211188fad37f)）。PHPStan の累計指摘解消数は 120 件（実行時不具合の修正件数ではない）。別 PC での 2 クラスの復元は未検証。

level 7 の試験解析（開発者の実機報告）：`php vendor/bin/phpstan analyse -c phpstan.neon.dist --level=7 --no-progress --memory-limit=512M` を実行し、14 ファイルで 56 件の指摘（`argument.type` 48 件、`binaryOp.invalid` 6 件、`property.notFound` 2 件）。投稿 ID・URL・ターム取得等の戻り値やプロパティの型に関する指摘。level 7 は採用せず、この対応としてのコード修正は行わない。実行時不具合の確定件数ではない。必要な場合は同じコマンドで再解析し、個別に妥当性と影響を確認する。

2026-12-04 の運用方針（変更後）：PHPStan は level 6 を正式設定として維持し、当面の解析レベル引き上げを終了します。level 7 の試験解析で検出された 56 件は未対応の調査事項として記録し、一括修正・検査除外の追加・ベースラインの変更は行いません。level 7 以上の採用は将来の必要性と修正・検証コストを評価して別途判断します。実際の不具合・安全性に関わる指摘は解析レベルにかかわらず個別に対処します。

2026-12-04 の WordPress 非推奨 API 検査の導入記録（開発者の実機報告）：

- `phpcs-wp-deprecated.xml` と `composer wp:deprecated` を追加（[0a6069c](https://github.com/kaiserdoragon/totalsmart/commit/0a6069cbb9b484ba3162763388c6b442f3e134f3)）。固定済みの WPCS 3.4.1 の `WordPress.WP.DeprecatedFunctions`、`DeprecatedClasses`、`DeprecatedParameters`、`DeprecatedParameterValues` を使用。対象は `theme/` 内の PHP、既存と同じ外部ライブラリ除外。`minimum_wp_version` は運用対象の WordPress 7.1 系に合わせて `7.1` を指定し、指摘の重大度判定に用いる。規則の非推奨情報は WordPress 7.0 までの収録内容に依存する（[固定版の規則](https://github.com/WordPress/WordPress-Coding-Standards/blob/ec2ff942335f33683a5957a85d138753876a05cf/WordPress/Sniffs/WP/DeprecatedFunctionsSniff.php)）。WordPress 7.1 の追加情報、動的呼び出し、プラグイン独自の非推奨処理、実行時の非推奨通知を網羅するものではない。
- 現行テーマは指摘なし・終了コード 0。一時 PHP ファイルの `get_page_by_title('Dummy')` は WordPress 6.2.0 からの非推奨関数として 1 件検出、終了コード 1。静的解析のみ実行し、テーマの実行・変更はなし。クラス・引数・引数値の個別検出試験および一時ファイル削除の実機結果は未確認。
- `scripts/check.php` に `wp:deprecated` を追加（[92c1a65](https://github.com/kaiserdoragon/totalsmart/commit/92c1a6537a7303a6ee3c3608f142baee10d835e5)）。6 種類の一括検査で 4 合格・2 不合格（書式・WPCS）、終了コード 1、追加検査は PASS。PHPStan level 6 と PHP 8.3 互換性も PASS。既存の WPCS 規則・基準、ロックファイル、テーマは変更なし。WPCS 残存 75 件は前回の比較記録であり、今回の一括検査では件数・比較結果を未再確認。

### 6.4 検査スクリプトの動作検証

2026-12-03 に Windows の一時フォルダーを使い、実プロジェクトのソースを変更せずに次の基本ケースを検証しました。

| 対象 | 検証ケース | 実行結果 |
|---|---|---|
| `lint.php` | 正常な PHP | 1 件検査・失敗 0 件・終了コード 0 |
| `lint.php` | 構文エラーを含む PHP | 2 件検査・失敗 1 件・終了コード 1 |
| `lint.php` | PHP ファイルがない | `No PHP files found.`・終了コード 1 |
| `lint.php` | `theme/` がない | `Theme directory not found.`・終了コード 1 |
| `check.php` | 5 種類がすべて成功 | 5 件実行・失敗 0 件・終了コード 0 |
| `check.php` | 構文検査のみ失敗 | 残り 4 種類も実行・失敗 1 件・終了コード 1 |
| `check.php` | Composer の起動情報がない状態で直接実行 | `Run this script with composer check.`・終了コード 1 |

全 7 ケースが期待値と一致し、一時フォルダーの削除も確認しました。`check.php` の制御テストでは、構文検査以外の 4 種類を成功するダミー処理に置き換えています。この結果は検査スクリプトの実行制御・集計・終了コードが正常であることを確認するものであり、実テーマの全検査合格を意味しません。実テーマには既存の書式・WPCS 指摘が残っています。Linux の CI 環境では初回の `composer check` を実行し、6 検査中 4 合格・2 不合格を再現しました。正常系・異常系 7 ケースすべての Linux 再試験は未実施です。

### 6.5 WPCS の新規・要確認指摘を検査する

既存の WPCS 指摘を残した状態でも、開発によって生じた指摘を見つけるために、`composer wpcs:new` を使用します。全件検査の `composer wpcs` と `composer check` は従来どおり維持します。

#### 日常の実行手順

プロジェクト直下の PowerShell で実行します。

```powershell
composer wpcs:new
Write-Host "Exit code: $LASTEXITCODE"
```

VS Code から実行する場合は、編集内容を保存し、`Ctrl + Shift + P` → `Tasks: Run Task` → `PHP: Check new WPCS issues` を選択します。要確認指摘は `Ctrl + Shift + M` で開く「問題」パネルに WPCS として表示されます。指摘をクリックすると該当ファイル・行・列へ移動できます。他の拡張機能の指摘とは区別してください。

初回の実機確認結果（比較機能の導入時。現在の結果は再実行して判断）：

```text
=== WPCS baseline comparison ===
Baseline commit: 08c2a94
Baseline: 76
Current: 76
Existing: 76
Review: 0
Baseline unmatched: 0
Result: NO UNMATCHED DIAGNOSTICS
Exit code: 0
```

2026-12-04 の最新比較は Baseline 76、Current 8、Existing 8、Review 0、Baseline unmatched 68、NO UNMATCHED DIAGNOSTICS（開発者報告）。先行するページ送りの修正と 5 段階の改善で累計 68 件を解消。基準時点の記録は保持します。

| 項目 | 意味 |
|---|---|
| Baseline | 比較基準に記録された指摘数 |
| Current | 現在の WPCS 検査で検出された指摘数 |
| Existing | 基準に対応づけられた指摘数 |
| Review | 基準に対応づけられない指摘数（新規・要確認） |
| Baseline unmatched | 現在の指摘と対応しない基準の記録数。修正済みとは限らない |

| 終了コード | 判断・次の行動 |
|---|---|
| 0 | 対応づけられない指摘なし。全コードの品質合格を意味しない |
| 1 | 要確認指摘あり。内容と変更箇所を調査し、必要な修正後に再検査する |
| 2 | 検査・比較処理の異常。エラー原因を確認し、検査を再実行する |

#### 比較基準と制約

- `quality/wpcs-baseline.json`：コミット `08c2a946c9d59175a637772bdab37190e2d0b896` 時点の 76 件（23 ファイル、65 エラー、11 警告、自動修正可能 2 件）。相対パス・行・列・規則・メッセージ・種別・重大度・自動修正可否を記録します。
- `scripts/wpcs-new.php`：PHPCS の JSON レポートを取得し、基準コミットからの Git 差分で未変更行の行番号を対応づけます。同一記録は一度ずつ照合し、変更行や対応できない指摘は要確認になります。PHP ソースと基準データは変更しません。
- 比較には基準コミットを含む Git 履歴、ロックファイルから復元した依存関係（PHPCS 3.13.6）、同じ検査規則が必要です。`phpcs.xml.dist`・`composer.lock`・`.gitattributes` の基準コミットとの差分があると比較を中断します。CI でも基準コミットを取得できるようにする必要があります。
- 既存指摘との照合は、処理の意味や依存関係の変更、実行時の不具合を判定するものではありません。行移動や修正の内容によっては既存指摘も要確認になります。構文・書式・静的解析・互換性検査およびテスト環境での確認も行います。
- ベースラインの自動更新は行いません。解消した指摘が古い基準に残ったまま再発すると、既存指摘として照合される可能性があります。基準の見直しは、修正・検査規則変更の内容と指摘を個別に確認してから実施する別工程とします。基準ファイルの更新手順・CI での運用は未確定です。

#### 既存指摘の内訳

WPCS 規則別集計（2026-12-03 の基準と 2026-12-04 の第 5 段階後の残存）：

| 分類 | 基準 | 残存 |
|---|---:|---:|
| 出力エスケープ | 62 | 3 |
| 未使用の関数引数 | 7 | 2 |
| CSS・JS のバージョン指定 | 3 | 1 |
| 厳密比較 | 2 | 0 |
| nonce 検証 | 1 | 1 |
| データベースクエリ | 1 | 1 |
| 合計 | 76 | 8 |

個別調査では出力エスケープ・nonce 検証を優先します。指摘は脆弱性や不具合の確定ではありません。処理の文脈に基づき判断し、一括自動修正や検査規則の安易な無効化は行いません。

#### 2026-12-04 の既存指摘改善記録

基準 76 件のうち、先行するページ送りの修正（e178ad6）で 1 件、その後の 5 段階で 67 件、累計 68 件（89.5%）を解消した。比較基準・検査規則・除外・依存ロックは変更していない。以下は開発者の静的検査・テスト環境での回帰確認報告に基づく。

| 段階 | コミット | 対象 | 残存 | 回帰確認 |
|---|---|---|---:|---|
| 1 | [a582ec8](https://github.com/kaiserdoragon/totalsmart/commit/a582ec840d7fc36b3a52fab44a09e6ec3c2d4b1f) | URL・属性・RSS 等 12 件 | 63 | 8 項目正常 |
| 2 | [4e7cb7a](https://github.com/kaiserdoragon/totalsmart/commit/4e7cb7a76e2b047674bb211fb13df6846ae2eccf) | 採用・TOP の画像 URL と固定ページの属性 25 件 | 38 | 8 項目正常 |
| 3 | [d09b143](https://github.com/kaiserdoragon/totalsmart/commit/d09b1438c650e1b7e71f23f717eec350444c127e) | LP 完了ページの URL と確認・完了ページの属性 16 件 | 22 | 静的検査のみ。7 ファイルの実行時確認は保留 |
| 4 | [a58b2c8](https://github.com/kaiserdoragon/totalsmart/commit/a58b2c830552fc5845872e07a6110854d685df5f) | カテゴリー HTML と Contact Form 7 のショートコード 5 件 | 17 | 3 ファイルの 8 項目正常。確認ページ 2 ファイルは保留 |
| 5 | [18d4aae](https://github.com/kaiserdoragon/totalsmart/commit/18d4aae6ceff0245979cd62dbf79a23e11272f72) | 未使用引数 5 件・型比較 2 件・エディタ用 CSS/JS バージョン 2 件 | 8 | 10 項目正常 |

第 5 段階の一括検査は lint 0、format:check 2、wpcs 1、phpstan 0、compatibility 0、wp:deprecated 0（各終了コード）。6 検査中 4 合格・2 不合格、全体終了コード 1。WPCS 比較は Baseline 76、Current 8、Existing 8、Review 0、Baseline unmatched 68、NO UNMATCHED DIAGNOSTICS。回帰確認は第 1・2・4・5 段階で計 34 項目正常との報告。項目数は独立した網羅テスト数ではない。

#### 残存 8 件の管理

| ファイル・識別子 | 件数・分類 | 判断と再確認条件 |
|---|---|---|
| `theme/airconcleaninglp.php`、`$json` | 1 エラー・出力 | `wp_json_encode()` と JSON_HEX 系 4 フラグ、失敗時の出力中止を確認。HTML 用のエスケープは適用せず維持。JSON 文法・構造・実際の出力は別途確認 |
| `theme/airconchangelp.php`、フォームの `apply_filters('the_content', ...)` | 1 エラー・出力 | Snow Monkey Forms の生成 HTML を維持。プラグイン・フィルターの出力、安全性、送信・計測の隔離確認後に判断 |
| `theme/front-page.php`、注目情報の `apply_filters('the_content', ...)` | 1 エラー・出力 | 公開済み固定ページの本文を対象。ブロック・埋め込み・ショートコード等の出力と編集権限を確認後に判断 |
| `theme/functions.php`、`custom_gettext()` の `$text` と `rest_pre_dispatch` の `$server` | 2 警告・未使用引数 | 後続の引数を正しい位置で受け取るため維持 |
| 同、`wp_register_style($handle, false, $deps, null, $media)` | 1 警告・バージョン | 欠損 CSS の依存関係維持用。配信 URL がないためバージョンを付けない。欠損時の実機試験は未実施 |
| 同、お役立ち情報の管理画面一覧の `isset($_GET['orderby'])` | 1 警告・nonce | 明示的な並び順の有無だけを参照し、初期ソートを決める。データ更新・削除を行わないため nonce の追加は見送る |
| 同、`question_live_search()` の `tax_query` | 1 警告・DB 性能 | 分類による検索に必要。公開投稿・最大 30 件・no_found_rows 等の条件を維持。検索負荷・SQL 性能を測定後に判断 |

残存 3 エラー・5 警告は基準の対応記録とコードから整理した。指摘の存在は脆弱性や不具合の確定ではなく、全件の安全性を保証するものでもない。検査除外や規則緩和は行わない。第 3 段階の 7 ファイル（LP 完了 3、問い合わせ・採用の確認/完了 4）と、第 4 段階の確認 2 ファイル（同じ 7 ファイルに含まれる）の実行時確認は未実施。メール・保存先・外部 API・広告計測の隔離確認後に行う。コメント返信設定の分岐、古い WordPress の defer 処理、エディタファイル欠損時の動作、投稿保存、本番反映、Git と稼働コードの完全一致も未確認。

基準 76 件は当面維持する。CI は先行導入し、WPCS 新規比較に加えて残存 3 エラー・5 警告を暫定上限として検査する（[6.6](#66-github-actions-による-ci)）。解消した指摘が同じ基準箇所に再発すると既存扱いされる可能性があり、件数が同じ指摘の入れ替わりも上限だけでは検出できない。残存 8 件の個別承認、比較基準の見直し手順・再発検出は別工程とし、承認なく基準更新しない。

詳細検査・規則別集計：

```powershell
php ./vendor/bin/phpcs --standard=phpcs.xml.dist --no-cache --report=full -s
php ./vendor/bin/phpcs --standard=phpcs.xml.dist --no-cache --report=source -s --report-width=160
```

#### Windows 実機での比較検証

| ケース | 確認結果 |
|---|---|
| 変更なし | Existing 76、Review 0、終了コード 0 |
| 新規指摘 1 件 | Current 77、Existing 76、Review 1、終了コード 1 |
| 行番号の移動 | Existing 76、Review 0、終了コード 0 |
| 既存 1 件と新規 1 件の入れ替わり | Current 76、Existing 75、Review 1、Baseline unmatched 1、終了コード 1 |
| ベースライン欠落 | 比較エラー、終了コード 2 |
| JSON 破損 | 比較エラー、終了コード 2 |
| 検査規則ファイルの変更 | 比較中断、終了コード 2 |

変更を伴う検証は一時フォルダー内で行い、削除を確認済みです。Composer 経由での実行、VS Code タスクでの実行、問題パネルでの WPCS 指摘の表示と該当行への移動も確認済みです。Linux の CI 上でも基準 76、残存 8、Review 0 の比較結果を確認済みです。既存の異常系・変更ケースすべての Linux 再試験と別 PC での環境再現は未実施です。既存指摘は累計 68 件を解消しました。残る 8 件は上記の理由・再確認条件に従い管理します。

### 6.6 GitHub Actions による CI

`feature/dev_ishii` への push で [PHP CI](../../actions) が起動します。設定は [php-ci.yml](.github/workflows/php-ci.yml)、既存指摘の暫定上限を判定する処理は [ci-phpcs.php](scripts/ci-phpcs.php) です。CI はサーバーへ転送せず、GitHub への push と SFTP の運用は引き続き別です。

| 検査 | CI の合格条件 |
|---|---|
| PHP 構文・PHPStan level 6・PHP 互換性・WordPress 非推奨 API | 各コマンド終了 0 |
| WPCS 新規比較 | Review 0、終了 0 |
| PHP 書式 | 5,515 エラー以下、警告 0。正常な PHPCS レポートを取得・検証できる |
| WPCS 全件 | 3 エラー以下、5 警告以下。正常な PHPCS レポートを取得・検証できる |
| CI 判定処理 | 自己テスト全ケース合格、終了 0 |
| PHP 単体テスト | 全テスト成功、空のスイートや警告等も不合格（[6.7](#67-phpunit-による-php-単体テスト)） |
| WordPress 結合テスト | 隔離 DB の初期化・テーマ読み込み・全テスト成功（[6.8](#68-wordpress-結合テスト)） |

PHPCS 全件検査の指摘が上限内なら、残存指摘を警告として表示します。指摘増加、実行異常、不正な JSON、集計不整合、終了コード不整合は失敗とします。規則、除外、依存ロック、WPCS 比較基準は変更していません。ローカルの `composer check` は従来どおり全件検査を集計し、書式・WPCS 指摘があれば不合格になります。CI の成功は全指摘解消を意味しません。上限は暫定的な管理値であり、件数が同じ指摘の入れ替わりや旧基準に一致する再発を完全には検出できません。上限の引き上げや比較基準の変更は別途承認・検証を行います。

2026-12-04 の実行記録：

- [初回実行](../../actions/runs/47270644694)（`02301f2`）：Ubuntu 24.04、PHP 8.3.6、Composer 2.11.3。Git 全履歴・依存ロック・Breadcrumb NavXT 7.5.2 の 2 クラスを復元。6 検査中 4 合格・2 不合格（書式 5,515 エラー・WPCS 3 エラーと 5 警告）。比較は Review 0。
- [判定導入時の実行](../../actions/runs/47271194208)（`f724274`）：自己テスト 11 ケースは合格。PHPCS の正常な処理時間・メモリ表示を誤って実行異常として検出したため修正。
- [修正版実行](../../actions/runs/47271298395)（`b1a8d38`）：自己テスト 14 ケースと全 CI 検査が合格。書式 5,515 エラー・警告 0、WPCS 3 エラー・5 警告、基準 76、残存 8、Review 0。CI の PHP は 8.3.6 で、ローカルの 8.3.37 とパッチバージョンが異なる。Ubuntu の PHP 8.3 系を検証する現行設定であり、厳密なバージョン統一は未実施。

Actions タブから該当コミットの PHP CI と各検査ログを確認してください。成功時も実際の WordPress 上の表示・動作はテスト環境で別途確認します。失敗時は該当ステップを調べ、上限や検査規則を緩めて通さないでください。

CD は未構築です。次にテストサーバーの現行ファイルと Git の対応、配信対象・除外・削除方針、テストと本番の隔離、SSH/SFTP の接続とホスト鍵検証、退避・復旧方法を読み取り中心に確認します。検証後にテストへの自動反映を導入し、本番反映は実際にテストした同一の成果物に対する承認を条件とします。認証情報・秘密鍵・接続設定の実値は Git やチャットに記載しません。

### 6.7 PHPUnit による PHP 単体テスト

PHP 8.3 対応の PHPUnit 12.5.45 を、ルートの Composer 依存関係と分離した公式 PHAR として導入します。既存の `composer.lock` は WPCS 比較基準の検証に使用しているため変更しません。PHPUnit 13 は PHP 8.4 以上が必要です。PHPUnit 12 のバグ修正サポート終了予定は 2027-02-05 であり、更新時は PHP の対応版・署名・ハッシュ・CI 結果を確認します（[対応版](https://phpunit.de/supported-versions.html)、[署名の確認](https://phpunit.de/verify.html)）。

| ファイル・フォルダー | 役割 |
|---|---|
| [phpunit.xml.dist](phpunit.xml.dist) | テスト対象と厳格な失敗条件（空のテストスイート・警告・スキップ等も失敗扱い） |
| [tests/bootstrap.php](tests/bootstrap.php) | WordPress 本体を読み込まない単体テスト専用の最小限の代替関数・ダミー状態。実 WordPress と併用しない |
| [tests/Unit/SeoMetaTest.php](tests/Unit/SeoMetaTest.php) | 実際の `theme/settings/seo-meta.php` のページ判定、保存値と既定値、robots のテスト |
| [scripts/phpunit.php](scripts/phpunit.php) | 固定版 PHAR の取得、SHA-256 照合、PHPUnit 実行と終了コード伝播 |
| `.phpunit-tools/`・`.phpunit.cache/` | ローカルの PHAR とキャッシュ。Git 管理外・配信対象外 |

#### ローカルでの初回準備と実行

VS Code でリポジトリ直下を開き、PHP 8.3 CLI・curl（Windows は curl.exe）を利用できる状態で、次の順に実行します。

```powershell
php scripts/phpunit.php --install
php scripts/phpunit.php --version
php scripts/phpunit.php
Write-Host "PHPUnit exit code: $LASTEXITCODE"
```

各操作の失敗時は次の操作へ進まず、原因を確認します。PHPUnit は dom・json・libxml・mbstring・phar・xml・xmlwriter 等の PHP 拡張を必要とします。不足時は `php --ini`、`php -m` で CLI 設定を確認します。TLS 検証は無効化しません。ハッシュ不一致なら実行せず、対象のローカル PHAR のみを削除して取得し直します。既存の正常な PHAR があれば再取得せず照合します。VS Code の `Tasks: Run Task` から `PHP: Install PHPUnit`、`PHP: Run unit tests` も使用できます。

#### CI と確認記録（2026-12-04）

導入当初は開発ブランチへの push で PHP CI の `PHP quality checks` と `PHP unit tests` の 2 ジョブを実行しました。現在は [6.8](#68-wordpress-結合テスト) の結合テストを加えた 3 ジョブがすべて成功する必要があります。PHPUnit はバージョンと SHA-256 を固定し、実行前にも照合します。

- [導入時の実行](https://github.com/kaiserdoragon/totalsmart/actions/runs/47272384033)（`0aa132b`）：テスト用関数の宣言順序により隔離ガードが誤作動し不合格。スタブの宣言順序を修正。
- [署名検証と修正版の実行](https://github.com/kaiserdoragon/totalsmart/actions/runs/47272408764)（`7efb48c`）：公式の公開鍵フィンガープリントを照合して PHAR の GPG 署名を検証、PHPUnit 12.5.45、26 テスト・28 アサーション成功。静的検査ジョブも成功。
- [共通実行スクリプトの確認](https://github.com/kaiserdoragon/totalsmart/actions/runs/47272561466)（`089f9fb`）：署名検証済みファイルの SHA-256 を固定。実際の取得・照合・バージョン確認、ダミーの改変 PHAR を終了コード 2 で拒否する試験、26 テスト・28 アサーション成功を確認。

現時点の 26 ケースはページ条件（8）、保存済み SEO 情報（6）、既定値へのフォールバック等（4）、robots（8）です。正常系、未設定・対象外、優先順位・既存の指示の維持を検査します。テストダブルを使用するため、WordPress のフック実行、実 DB・プラグインとの連携、実ページの出力、カバレッジ測定は未検証です。2026-12-04 に開発者が Windows CLI で 26 テスト・28 アサーション成功、終了コード 0（0.024 秒、30 MB）を報告しました。VS Code タスクを個別に起動した結果と事務所 PC での再現は未確認です。

#### 今後のテスト運用

PHP の新機能や重要な処理を変更するときは、期待結果・境界値・エラー条件を定め、単体テストを追加・更新します。既存コードの全件テスト化を初期導入の条件にしません。ダミー値のみを使用し、実データ・認証情報・サーバー接続をテストに持ち込みません。新規のテスト対象に必要な場合のみ代替関数を追加し、実 API の挙動を代替関数の成功だけで保証しません。失敗するテストを無効化して CI を通さず、仕様・実装・期待値のいずれが誤っているか確認します。

WordPress 結合テストは専用の隔離された WordPress・DB と別設定で導入済みです（[6.8](#68-wordpress-結合テスト)）。単体テスト用 bootstrap を流用せず、テスト・本番サーバーの DB を結合テストに使いません。JavaScript の単体テスト基盤・Vue 関連ツールは本格的な機能開発時に導入する方針で、今回は npm 依存関係や JS を変更しません。CD とブラウザテストは未構築です。

### 6.8 WordPress 結合テスト

GitHub Actions に `WordPress integration tests` ジョブを追加しました。単体テストの代替関数は使わず、WordPress 本体と MySQL の使い捨て環境で、現在の Git コミットのテーマを有効化してテストします。WordPress 7.1.5 は [公式配布リポジトリの固定コミット](https://github.com/WordPress/WordPress/commit/7be93a9688cfcac7ea1c3ff00ad970ed8a47849b)、MySQL は公式イメージの 8.0.46 タグを使用します。PHP は CI の 8.3 系、PHPUnit は署名確認済みの 12.5.45 です。MySQL イメージはタグ固定であり、イメージダイジェストは未固定です。

| 対象 | 役割 |
|---|---|
| [phpunit.integration.xml.dist](phpunit.integration.xml.dist) | 単体テストと分離した結合テスト設定 |
| [tests/Integration/environment.php](tests/Integration/environment.php) | GitHub-hosted runner・ワークスペース・専用 DB ポートのガード |
| [tests/Integration/config.php](tests/Integration/config.php) | CI 専用のダミー設定、WordPress HTTP API とメール送信の遮断 |
| [tests/Integration/install.php](tests/Integration/install.php) | 空 DB の確認・WordPress 新規インストール・テーマの選択 |
| [tests/Integration/bootstrap.php](tests/Integration/bootstrap.php) | 実 WordPress・テーマ・登録済みフックの確認 |
| [tests/Integration/SeoMetaIntegrationTest.php](tests/Integration/SeoMetaIntegrationTest.php) | SEO の DB・WordPress API・保存処理の結合テスト |

実行手順は CI が担当します。毎回新規の MySQL サービスを起動し、ループバックアドレスと割り当てられた専用ポート、ダミー認証情報、固定 DB 名を用います。空でない DB への初期化を拒否します。Git で管理されたテーマのみコピーし、テーマを有効化します。外部プラグインは無効のままです。自動更新・WP-Cron を無効化し、WordPress HTTP API を拒否、wp_mail を短絡します。この制御は任意の PHP ソケット等を含むネットワーク全体の遮断ではありません。実サーバーの設定・認証情報は使用しません。

`php scripts/phpunit.php --integration` は専用 CI ジョブ内でのみ使用します。Windows に MySQL や WordPress を導入する必要はなく、通常の PC でこの引数を指定しないでください。結合テスト終了後、GitHub Actions のサービスコンテナ停止処理で専用環境を破棄します。テスト・本番サーバーへの転送は行いません。

#### 実行結果（2026-12-04）

[結合テスト初回実行](https://github.com/kaiserdoragon/totalsmart/actions/runs/47273118432)（`4fd9345`）：PHP 8.3.6、MySQL 8.0.46、WordPress 7.1.5。空 DB の確認、WordPress インストール、テーマ選択、全 8 テスト・62 アサーションの成功、コンテナ停止処理の成功を確認しました。静的検査・単体テストも成功し、3 ジョブすべて成功。単体・結合テスト合計 34 件・90 アサーションです。

結合テストの対象は、現行・旧 SEO メタキーの優先、実クエリとタイトルフィルター、文字列正規化、noindex、管理者による保存・削除、nonce の欠落・不正、編集権限なしの保存拒否、WordPress HTTP API・メールの遮断です。MySQL 初期化ログにはタイムゾーンファイル関連の警告があり、今回の合格とは分けて管理します。日時処理の実機検証時に確認します。

プラグインとの連携、実際のフォーム送信・通知・外部 API・計測、全テンプレート描画、ブラウザ操作、実サーバーとの完全な構成一致、テストカバレッジは未確認です。nonce・権限のテストは今回対象とした SEO 保存処理の検証であり、サイト全体の認可検証ではありません。新規機能・重要な既存処理を変更した際に、正常系・境界値・異常系を順次追加します。実際のデータ・認証情報は使いません。

## 7. SCSS・CSS・JavaScript・画像を扱う

### 7.1 使用ツール

2026-12-03 時点の `package-lock.json` と実機の `npm ls --depth=0` が一致した直接依存は以下の 11 種類です。

| ツール・ライブラリ | バージョン | 用途 |
|---|---|---|
| `sass` | 1.99.0 | SCSS から CSS を生成 |
| `uglify-js` | 3.19.3 | JavaScript の圧縮 |
| `prettier` | 2.8.8 | CSS・SCSS・JS などの書式整形 |
| `stylelint` | 14.16.1 | CSS・SCSS の規約・品質検査 |
| `stylelint-config-recess-order` | 3.1.0 | CSS プロパティの記述順序 |
| `stylelint-config-standard-scss` | 4.0.0 | SCSS の検査規約 |
| `glob` | 11.1.0 | 圧縮対象画像の検索 |
| `imagemin` | 9.0.1 | 画像圧縮の実行 |
| `imagemin-mozjpeg` | 10.0.0 | JPEG 圧縮 |
| `imagemin-pngquant` | 9.0.2 | PNG 圧縮 |
| `imagemin-svgo` | 11.0.1 | SVG 最適化 |

これらを利用するには、プロジェクト直下で `npm ci` を実行して依存関係を復元します。

### 7.2 npm Scripts 一覧

`npm run` で登録済みコマンドを確認できます。現在は以下の 10 種類です。

| コマンド | 用途 |
|---|---|
| `npm run dev-sass` | 通常ページの CSS を展開形式で生成・監視 |
| `npm run pro-sass` | 通常ページの CSS を圧縮形式で生成・監視 |
| `npm run dev-lp1-scss` | cleaninglp の CSS を展開形式で生成・監視 |
| `npm run pro-lp1-scss` | cleaninglp の CSS を圧縮形式で生成・監視 |
| `npm run dev-lp2-scss` | shuurilp の CSS を展開形式で生成・監視 |
| `npm run pro-lp2-scss` | shuurilp の CSS を圧縮形式で生成・監視 |
| `npm run dev-lp3-scss` | airconchangelp の CSS を展開形式で生成・監視 |
| `npm run pro-lp3-scss` | airconchangelp の CSS を圧縮形式で生成・監視 |
| `npm run js-min` | `scripts.js` から `scripts.min.js` を生成（現行運用の注意点は [7.4](#74-javascript-の編集圧縮)） |
| `npm run imagemin` | `imagemin.mjs` で指定したフォルダーの画像を圧縮 |

`dev` と `pro` は CSS の出力形式の違いです。どちらのコマンドもサーバーに自動転送するものではありません。

### 7.3 SCSS の編集・CSS の生成

| 編集元 SCSS | 生成先 CSS |
|---|---|
| `theme/scss/style.scss` | `theme/css/style.css` |
| `theme/scss/reset.scss` | `theme/css/reset.css` |
| `theme/scss/cleaninglp.scss` | `theme/cleaninglp/css/style.css` |
| `theme/scss/shuurilp.scss` | `theme/shuurilp/css/style.css` |
| `theme/scss/airconchangelp.scss` | `theme/airconchangelp/css/style.css` |
| `theme/scss/reset.scss` | 各 LP の `css/reset.css` にも対応 |

通常ページを編集する場合の手順：

1. 既存の CSS の未コミット変更と SFTP の自動アップロード設定を確認する。
2. 編集・生成する対象に応じて npm Script を選択する。例：`npm run dev-sass`。
3. `theme/scss/` の対象ファイルを編集・保存する。関連する SCSS も確認する。
4. Sass の出力を確認する。監視中は保存に伴い CSS が生成される。
5. 作業終了時は `Ctrl + C` で監視を停止する。
6. 生成された CSS と Git 差分を確認し、必要な CSS をテスト環境へ転送する。

```powershell
npm run dev-sass
```

監視の開始時にも CSS が生成されるため、実行前に生成先を確認してください。`reset.scss` を変更した場合は、通常ページだけでなく各 LP のリセット CSS への影響も確認します。

監視なしで構文・コンパイルだけを確認したい場合（既存 CSS を書き換えない例）：

```powershell
& .\node_modules\.bin\sass.cmd --no-source-map theme/scss/style.scss | Out-Null
Write-Host "Sass exit code: $LASTEXITCODE"
```

終了コード 0 が正常です。警告とコンパイルエラーを区別します。

生成済み CSS は Git で管理します。2026-12-03 に 5 種類の SCSS のコンパイル成功とテスト環境での反映を開発者が確認しています。個々の LP・全出力形式の表示確認まで完了したことを意味するものではありません。

### 7.4 JavaScript の編集・圧縮

現在の命名規則は次のとおりです。

| 編集用ソース（原本） | 配信用の圧縮済みファイル |
|---|---|
| `theme/js/_scripts.js` | `theme/js/scripts.js` |
| `theme/js/_mokuji.js` | `theme/js/mokuji.js` |
| `theme/js/_prohibited.js` | `theme/js/prohibited.js` |
| `theme/js/_simulation.js` | `theme/js/simulation.js` |
| `theme/js/_slider.js` | `theme/js/slider.js` |
| `theme/js/_question-live-search.js` | `theme/js/question-live-search.js` |

**アンダースコア付きのファイルは編集用の原本です。削除したり、圧縮済みコードで上書きしたりしません。** 編集用・配信用の両方を Git で管理します。通常は圧縮済みファイルを直接編集しません。

2026-12-03 に、上記 6 種類の原本を UglifyJS 3.19.3 の `-c -m` で圧縮し、現在の配信用ファイルとの SHA-256 ハッシュがすべて一致することを実機で確認しました。

現在の `package.json` には、次のコマンドが登録されています。

```json
"js-min": "uglifyjs theme/js/scripts.js -c -m --output theme/js/scripts.min.js"
```

これはパス修正済みですが、現行の `scripts.js` はすでに圧縮済みです。編集用ソースから圧縮するための通常のコマンドとして、そのまま使用しないでください。`scripts.min.js` を生成するだけでは、WordPress の読み込み先は変わりません。

現在の命名規則を維持して JavaScript を修正する場合は、以下の手順で作業します。

1. `_scripts.js` などの原本を編集して保存する。
2. 原本を入力として圧縮し、一時ファイルに出力する。
3. 終了コードと圧縮結果を確認する。
4. 既存の配信用ファイルに別の未保存・未コミット変更がないことを確認し、圧縮結果を正規の配信用ファイルへ差し替える。
5. 原本と配信用ファイルの両方の Git 差分を確認し、実際の読み込み先をテスト環境へ反映する。

手動圧縮の例（`_scripts.js` の原本を入力し、既存の `scripts.js` はまだ上書きしない）：

```powershell
& .\node_modules\.bin\uglifyjs.cmd theme/js/_scripts.js -c -m `
  --output theme/js/scripts.min.js
Write-Host "UglifyJS exit code: $LASTEXITCODE"
```

終了コード 0 で結果を確認できた場合に限り、`scripts.min.js` の内容を正規の `scripts.js` に差し替えます。一時ファイルを誤って Git に登録・サーバーへ転送しないよう注意します。`scripts.min.js` がすでに存在する場合は、上書き前に内容を確認してください。

編集用 `.js`・配信用 `.min.js` への移行は今後の検討事項です。実施する場合は参照箇所・テンプレート・読み込み条件・圧縮コマンドを合わせて調整します。**現時点では命名規則・WordPress 側の読み込み先を変更していません。** LP 専用 JS は別系統のため、機能別索引の ASSET-01・LP-01 で原本と配信用ファイルを確認します。

### 7.5 Prettier・Stylelint の検査

起動・バージョンは実機で確認済みです。対象ファイルの整形・検査結果は作業時に確認します。

```powershell
& .\node_modules\.bin\prettier.cmd --check theme/scss/style.scss
& .\node_modules\.bin\stylelint.cmd theme/scss/style.scss
```

Prettier の `--check` は書式検査です。`--write` や Stylelint の `--fix` はファイルを書き換えるため、必要な対象だけに使用します。PHP の整形には PHPCBF を使用します。

### 7.6 画像圧縮

[`imagemin.mjs`](imagemin.mjs) を使用します。現在は業務ごとに `SOURCE_DIR` を書き換える方式です。

```javascript
const SOURCE_DIR = "theme/cleaninglp/img";
const DEST_DIR = "dist";
```

入力先の例：

| 対象 | `SOURCE_DIR` に指定するパス |
|---|---|
| 通常ページ | `theme/img` |
| エアコン清掃 LP | `theme/cleaninglp/img` |
| エアコン修理 LP | `theme/shuurilp/img` |
| エアコン交換 LP | `theme/airconchangelp/img` |

現在の圧縮条件は JPG（JPEG 品質 80）、PNG（pngquant の品質範囲 0.6〜0.8）、SVG（SVGO による最適化）です。対象パターンは `**/*.{jpg,png,svg}` です。

作業手順：

1. 圧縮対象を確認し、`imagemin.mjs` の `SOURCE_DIR` を業務に合わせて設定・保存する。
2. `dist/` に残っている圧縮結果を確認する。同じ相対パス・ファイル名の結果は上書きされる可能性があるため、必要なものは別の場所に保管する。
3. プロジェクト直下から実行する。

```powershell
npm run imagemin
```

4. 対象ごとの `Compressed:` の出力、圧縮前後のファイル容量、`dist/` の生成結果を確認する。
5. 画像の表示・画質・SVG の描画に問題がないことを確認し、採用する画像だけを対応する `theme/` 内の配信用フォルダーへコピーする。既存の原本・変更前の画像は必要に応じて別途保存する。
6. 変更した配信用画像をテスト環境で確認し、必要なファイルだけを Git に登録する。

圧縮結果は入力先からの相対的なフォルダー構造を保って `dist/` に出力されます。入力画像を直接上書きする処理ではありません。現在の実装では対象 0 件や処理エラーを終了コードだけでは確実に判別できないため、出力ログと実際の生成ファイルを必ず確認します。

依存関係の整理後も画像圧縮の動作は開発者が確認済みです。コマンド引数による対象指定、VS Code タスクによる選択、エラー処理改善は今後の課題とし、現在の運用は維持します。

## 8. テスト環境へ反映する

### 8.1 SFTP の設定

VS Code の SFTP 拡張機能を使用します。接続設定は PC ごとに管理し、Git に登録しません。

| ファイル | 現在の役割 |
|---|---|
| `.vscode/sftp.json` | 現在使用する SFTP 接続設定 |
| `.vscode/_sftp.json` | テスト・本番を切り替えるためのもう一方の接続設定 |

現在はこの 2 ファイルをリネームして接続先を切り替えています。`_sftp.json` は不要なバックアップではありません。切り替え時に両方の設定を上書き・紛失しないよう注意し、アップロードのたびに実際の接続先を確認します。

| 項目 | 設定内容 |
|---|---|
| `context` | `./theme`（ローカル側の転送起点） |
| `remotePath` | 接続先サーバーの実際の WordPress テーマディレクトリ |
| `uploadOnSave` | `false`（保存時にアップロードしない） |
| `downloadOnOpen` | `false`（開いたときにダウンロードしない） |

設定項目の例（ダミー値。これだけで接続できるわけではありません）：

```json
{
  "context": "./theme",
  "remotePath": "/<TEST_THEME_DIRECTORY>",
  "uploadOnSave": false,
  "downloadOnOpen": false
}
```

`context` と `remotePath` を対応させ、`theme/theme/` のように階層が重複しないことを確認します。

```text
ローカル: totalsmart/theme/page-remote.php
                         |
                         | SFTP
                         v
サーバー: WordPress のテーマディレクトリ/page-remote.php
```

接続先の非公開情報・ユーザー名・パスワード・秘密鍵などは README、GitHub、チャットへ記載しません。実際の SFTP 設定ファイル全体を共有しないでください。

### 8.2 アップロードする

1. ローカルの対象ファイルを保存し、検査結果・差分・生成先を確認する。
2. 現在の SFTP 接続先がテスト環境であり、自動アップロードが無効であることを確認する。
3. 対象ファイルを開き、`Ctrl + Shift + P` → `SFTP: List Active Folder` で対応するリモートフォルダーと既存ファイルを確認する。一覧は `Esc` で閉じる。
4. サーバー上の変更前ファイルを安全な場所へバックアップする。編集中のローカルファイルを上書きしない。
5. 変更した配信用ファイルを開き、`Ctrl + Shift + P` → `SFTP: Upload Active File` を実行する。
6. テストサイトを開き、表示・機能・エラーを確認する。

通常のファイル修正ではフォルダー全体の同期や削除を伴う転送は行いません。`vendor/`、`node_modules/`、`.phpstan-deps/`、`scripts/`、`quality/`、`docs/`、`.vscode/`、ルートの `dist/` や設定ファイルは転送しません。SCSS やアンダースコア付きの JS は、配信用ファイルを生成するための原本なので通常の配信には不要です。

### 8.3 動作確認する

[機能別索引](docs/feature-index.md) の対象機能と影響範囲からテスト ID を選び、必要に応じて今回の変更用の確認項目を追加します。基本確認の過去の結果を、今回の回帰確認の代わりにしません。

| 種類 | 確認内容 |
|---|---|
| PHP | ページの表示・変更機能・共通部品・PHP エラーや関連ログ |
| CSS | PC・スマートフォン表示、レイアウト、関連ページへの影響 |
| JavaScript | 変更機能、実際の読み込み先、ブラウザコンソールの新しいエラー |
| 画像 | 表示、画質、欠落、SVG の描画 |

問題がある場合は追加反映を止め、原因と影響範囲を調査します。復旧が必要なら、接続先・変更前バックアップ・現行ファイル・他の変更の有無を確認し、必要な対象に限って戻します。

**送信・保存・計測を伴う試験は保留条件を先に確認します。** テストと本番の標準 DB 接続先は分離済みとの報告がありますが、独自 DB、メール、保存先、外部 API、GTM・広告計測の分離は未確認です。フォームの確認・送信、確認/完了ページへの直接アクセス、管理画面での保存・公開は、対象ごとの隔離と復旧方法を確認し、承認済みの試験手順とダミーデータで行います。本番反映と復旧の標準手順は別工程です。

確認した機能 ID・テスト ID・環境・条件・期待結果・実際の結果・未確認事項を記録します。ログが空であることだけでは正常と判断しません。

### 8.4 実行時ログを確認する

2026-12-04 の開発者による実機報告で、テスト環境の WordPress デバッグログの記録・閲覧・監視を確認しました。事務所 PC では既存のログ環境へ接続するだけで、サーバー側の設定変更や検証用警告の再生成は不要です。

さくらのコントロールパネルでは「サーバーステータス」→「アクセスログ」→「本日のエラーログ」を利用します。テスト・本番とも閲覧可能です。本番の設定は変更していません。Apache のエラーと WordPress/PHP のエラーは区別します。

Windows の PowerShell で `ssh -V` を実行し、SSH クライアントを確認します。承認済みの接続資料に従い、テストサーバーへ SSH 接続します。初回接続時はホスト鍵の正当性を確認します。

SSH 接続後、以下のようにログを閲覧・監視します。パスはダミーです。実際の保存先はアクセスが許可された環境構築マニュアルで確認し、利用者の環境で置き換えます。

```sh
tail -n 20 "$HOME/<PRIVATE_LOG_DIR>/<DEBUG_LOG_FILE>"
tail -n 0 -f "$HOME/<PRIVATE_LOG_DIR>/<DEBUG_LOG_FILE>"
```

監視中にテストサイトの対象機能を操作します。監視終了は Ctrl+C、SSH 接続終了は `exit` です。日時・エラー種別・メッセージ・ファイル・行番号を確認します。ログ時刻が UTC の場合は、9 時間を加えて日本時間と比較します。検出行が根本原因とは限らないため、機能別索引と VS Code の検索で関数・テンプレート・フックの呼び出し関係を追い、稼働コードとローカルの差も確認します。ブラウザの Console・Network は読み取り確認に利用し、Self-XSS 警告を解除して未確認のコードを貼り付けません。

| 項目 | 2026-12-04 時点のテスト環境の確認記録 |
|---|---|
| `WP_DEBUG` | 有効 |
| `WP_DEBUG_DISPLAY` | 無効。PHP の画面表示も無効化 |
| `WP_DEBUG_LOG` | Web 公開領域外のログファイル |
| 権限 | ディレクトリ 700、ファイル 600 |
| Web 側のログ書き込み | 管理者権限と nonce を確認する一時 MU プラグインで警告 1 件を記録 |
| 原因箇所の追跡 | 警告・ファイル・行番号、リアルタイム監視を確認 |
| 検証用ファイル | プラグイン・フォルダー・管理画面の項目を削除済み |
| 復旧用バックアップ | 非公開領域に保存。ディレクトリ 700、ファイル 600、構文検査合格 |

構築時の設定変更はテスト側の `wp-config.php` に限定し、サーバーの `php.ini` と本番設定は変更していません。復旧操作自体は未検証です。詳細な構築・検証記録は環境構築マニュアル第25章を参照します。

#### ログの管理と復旧

ログ容量は 10 MB を暫定的な調査・退避の目安とします。急増時は原因を調査し、必要な記録を保全します。自動ローテーション・保存期限は未確定です。退避先の非公開性・権限と新しいログの書き込みを確認するまでは、削除・初期化・権限緩和を行いません。

設定に起因する障害時は、テスト契約であることを確認し、現在の設定を非公開領域に退避します。変更前バックアップ・反映済み候補・現行設定を比較し、バックアップ以降の変更を誤って上書きしないようにします。構文・差分・権限を確認してから同一ファイルシステム上で反映し、サイト・管理画面・定数・ログを再確認します。Vim の直接編集は原則行わず、安全な部分変更を利用します。詳細は環境構築マニュアルを参照します。

ログ全文、実際の接続情報、DB 認証情報、設定ファイル全文は公開・Git 登録・生成 AI への投稿を行いません。調査には秘密の値を除去した必要最小限の情報を利用します。

Query Monitor は導入しません。既存の検査・ログ・ブラウザ開発者ツール・VS Code の検索を優先し、追加プラグインは代替可否、保守・安全性、適用環境と削除・復旧方法を評価してから導入を判断します。

## 9. Git へ保存する

GitHub のリポジトリは公開されているため、認証情報や公開が許可されていない情報を登録しないことが重要です。

### 9.1 Git 管理対象

| Git で管理する | Git に登録しない |
|---|---|
| `theme/` の管理対象ソース・生成済み CSS・圧縮済み JS・配信用素材 | `vendor/`、`node_modules/` |
| `scripts/`、`quality/wpcs-baseline.json` | `.phpstan-deps/`、PC 固有の生の検査レポート |
| `composer.json`・`composer.lock` | `auth.json` などの認証ファイル |
| `package.json`・`package-lock.json` | `.vscode/sftp.json`・`.vscode/_sftp.json` |
| 各種書式・検査・ビルド設定 | その他の個別 VS Code 設定、`theme/.vscode/` |
| `.vscode/settings.json`・`.vscode/tasks.json` | `dist/` の一時出力、不要な一時ファイル |
| `.gitignore`・`.gitattributes`・README・`docs/feature-index.md` | 秘密鍵・認証情報・非公開情報 |

`dist/` や一時的な `theme/js/scripts.min.js` は現行の `.gitignore` による除外対象ではありません。現段階では必要なファイルだけを選択して登録し、誤登録を防ぎます。

`.gitignore` はルート `.vscode/` の中身を原則除外し、`settings.json` と `tasks.json` だけを例外としています。`theme/.vscode/` も除外対象です。

```powershell
git check-ignore -v -- .vscode/sftp.json .vscode/_sftp.json theme/.vscode/sftp.json
git ls-files -- .vscode theme/.vscode auth.json
```

SFTP 設定が除外され、追跡対象として共通設定 2 ファイルだけが表示されることを確認します。`.gitignore` は既存の Git 履歴や追跡済みファイルを削除しません。秘密情報を誤登録した場合はプッシュを止め、必要に応じて失効・再発行、組織の手順に沿った報告や履歴への対処を行います。

### 9.2 差分を確認し、コミットする

```powershell
git branch --show-current
git status --short
git diff --stat
git diff --check
```

Sourcetree または VS Code で差分を確認し、変更したファイルだけをステージングします。以下は `theme/page-remote.php` を変更した場合の例です。

```powershell
git add -- theme/page-remote.php
git diff --cached --name-status
git diff --cached --check
```

登録ファイル・差分に問題がなく、差分検査の終了コードが 0 であることを確認します。秘密情報や一時ファイルの誤登録防止のため `git add .` で一括登録しません。

```powershell
git commit -m "リモートサポートページの書式を修正"
```

コミットメッセージは実際の変更内容に合わせて記載します。Sourcetree で同じ操作を行っても構いません。

### 9.3 GitHub へプッシュする

作業ブランチが `feature/dev_ishii` である場合：

```powershell
git push origin feature/dev_ishii
```

プッシュ成功後に確認します。

```powershell
git status --short
git log -1 --oneline
git rev-parse HEAD
git rev-parse origin/feature/dev_ishii
```

未コミット変更がなく、ローカルとリモート追跡ブランチのコミットハッシュが一致すれば保存を確認できます。プッシュに失敗した場合は原因を解決してから進みます。強制プッシュは通常の保存作業では行いません。

プッシュは `main` へのマージや本番反映とは別の操作です。

## 10. 別の PC で作業を再開する

取得済みの PC では次の手順で最新の環境・ソースを取得します。初めての場合は [3. 開発環境を準備する](#3-開発環境を準備する) を参照します。

```powershell
git branch --show-current
git status --short
```

作業ブランチが `feature/dev_ishii` で、作業ツリーがきれいであることを確認してから実行します。

```powershell
git pull --ff-only origin feature/dev_ishii
```

別ブランチにいる場合は変更を保存してから対象ブランチへ切り替えます。`--ff-only` で取得できない場合はブランチの分岐状況を確認し、強制上書きしません。

| 状況 | 操作 |
|---|---|
| PHP 依存関係が未導入、または Composer の依存関係が変更された | `composer install --prefer-dist --no-interaction` |
| Node.js 依存関係が未導入、または npm の依存関係が変更された | `npm ci` |
| `.phpstan-deps/` の参照ファイルが不足 | [3.4](#34-phpstan-用の外部ファイルを準備する) の手順 |
| SFTP 接続設定がない | [8.1](#81-sftp-の設定) で PC ごとに設定 |

```powershell
composer check
Write-Host "Check exit code: $LASTEXITCODE"
composer wpcs:new
Write-Host "WPCS comparison exit code: $LASTEXITCODE"
npm ls --depth=0
npm run
```

現在の検査結果・依存関係・登録コマンドと比較し、作業を再開します。PHP 本体、Path、各拡張機能、SFTP 設定は PC ごとに準備します。必要な PC では SSH 接続と既存ログの閲覧も確認します（[8.4](#84-実行時ログを確認する)）。

## 11. 困ったときの確認方法

| 症状 | 確認すること |
|---|---|
| `php` や `composer` が認識されない | インストール・Path・VS Code の再起動、`php -v` |
| Composer のインストールに失敗 | PHP 拡張機能・ネットワーク・権限エラー。cURL 権限エラーの対処は詳細マニュアルを参照 |
| PHPStan が Breadcrumb NavXT のクラスを認識しない | 3.4 の参照ファイルと `phpstan.neon.dist` のパス |
| PHP 自動整形が動かない | 対象 PHP を保存後、`Tasks: Run Task` で実行。`vendor/` と `phpcs-format.xml` を確認 |
| `composer check` の終了コードが 1 | 最終集計で不合格になった検査を確認し、原因を調査 |
| `composer wpcs:new` の終了コードが 1 | 要確認指摘のファイル・行・規則・メッセージを調査。全件検査も参照 |
| `composer wpcs:new` の終了コードが 2 | 基準 JSON、基準コミットの Git 履歴、検査規則・ロック・Git 属性、PHPCS の固定版を確認 |
| 構文検査・一括検査の集計が表示されない | `scripts/lint.php`、`scripts/check.php` の集計・終了コード処理を確認 |
| npm の実行コマンドが認識されない | 実行場所、`npm ci`、`npm ls --depth=0`、`npm run` を確認 |
| `npm run` の一覧で `undefined` と表示される | 現在の `package.json` に `name` がないため。コマンド実行自体のエラーではない |
| CSS が生成されない | 対応する npm Script、SCSS の入力先、CSS の生成先、Sass のエラーを確認 |
| JS の変更がサイトに反映されない | 編集用原本と配信用ファイルの違い、圧縮結果、WordPress の実際の読み込み先を確認 |
| 圧縮済み画像が見当たらない | `SOURCE_DIR`、対象拡張子、`dist/` の出力内容、処理ログを確認 |
| Git の LF/CRLF 警告 | `.gitattributes`、`git ls-files --eol -- 対象ファイル` で確認 |
| SFTP の転送先がずれる | 現在の接続先、VS Code のルート、`context`、`remotePath` の対応を確認 |
| WordPress の実行時ログに記録がない | テスト接続、実行経路、キャッシュ、時刻、保存先と権限、サーバー標準ログを確認。空であることだけを合格判定にしない |

検査結果の合否だけを変えるためにルールを無効化したり、終了コードを無視したりしないでください。検査スクリプトを変更する場合は、正常系・異常系の両方で正しい終了コードを返すことを確認します。

## 12. 現在の整備状況・今後の課題

### 12.1 確認済みの作業

| 項目 | 状況 |
|---|---|
| PHP・Composer 開発ツール | 自宅 PC で導入・実行確認済み |
| VS Code の PHP 整形・検査タスク | 導入済み。旧拡張機能の設定を整理済み |
| PHP の書式・品質・静的解析・互換性・WordPress 非推奨 API 検査 | 6 種類の一括検査の動作確認済み。PHPStan level 6 と非推奨 API 検査は指摘 0 件。書式・WPCS の既存指摘は残存（[6.3](#63-結果の判断)） |
| PHP 検査スクリプト | Git 保存済み。Windows の基本的な正常系・異常系 7 ケースと実テーマ 48 ファイルの構文検査を確認（[6.4](#64-検査スクリプトの動作検証)） |
| PHP 単体テスト | PHPUnit 12.5.45、SEO 設定 26 ケース・28 アサーション、PHAR 検証・CI 上の動作確認済み（[6.7](#67-phpunit-による-php-単体テスト)）。Windows CLI 合格は開発者報告 |
| WordPress 結合テスト | 隔離 WordPress 7.1.5・MySQL 8.0.46、SEO 8 ケース・62 アサーション、3 CI ジョブ成功を確認（[6.8](#68-wordpress-結合テスト)） |
| WPCS の既存指摘比較 | 基準 76 件、残存 8 件、Review 0、累計 68 件解消。Windows 実機の 7 ケース、Composer・VS Code・問題パネル連携を確認済み（[6.5](#65-wpcs-の新規要確認指摘を検査する)） |
| Sass | 現行フォルダーにコマンドを修正。5 種類の SCSS のコンパイル、テスト環境反映を確認済み |
| UglifyJS | 6 種類の編集用原本から既存の圧縮済みファイルを再現できることを確認済み |
| JavaScript の npm Script | `js-min` のパス修正済み。命名・読み込み方法の変更は未実施 |
| npm 依存関係 | 直接依存 11 種類・10 コマンドを確認済み |
| Prettier・Stylelint | 起動・バージョン確認済み |
| 画像圧縮 | 依存関係整理後の画像圧縮を開発者が確認済み |
| Git・SFTP | 共通設定の共有、接続設定の Git 除外を整備済み。テスト・本番の切り替え用ファイルは維持 |
| WordPress 実行時ログ | テスト環境で非公開ログへの警告記録、ファイル・行番号、SSH 監視、権限、検証用ファイルの削除を確認済み（[8.4](#84-実行時ログを確認する)） |
| テスト・本番の分離 | 別契約・別ドメイン、標準 DB 接続先の分離は開発者報告により確認。独自 DB・メール・外部 API・計測は未確認 |
| [機能別索引](docs/feature-index.md) | v1.1。計画 11 分類の基本調査・実機報告と WPCS 改善後の変更・回帰確認を反映。追加検証は未完了 |

上表は 2026-12-03〜04 の確認記録です。PHP の一括検査は記録時点で 4 合格・2 不合格でした（[6.3](#63-結果の判断)）。機能別索引の基本確認は開発者の実機報告等による代表的な画面・操作の確認であり、全機能の網羅検証ではありません。送信・確認/完了遷移・通知・計測、管理画面の保存・権限、異常系等には未確認事項が残ります。Git とサーバー稼働コードの完全一致も未確認です。詳細は索引の各分類を参照します。

### 12.2 今後の課題

| 課題 | 実施内容 |
|---|---|
| PHP 品質指摘の管理 | WPCS は 68 件解消、残存 8 件の判断を記録済み。残存指摘の承認・再確認、基準の更新運用、書式指摘の管理は未完了 |
| 機能別索引の維持・追加検証 | 変更時にコード・依存設定・影響範囲・確認結果を更新し、既存の追加テスト ID と未確認事項を順次検証 |
| PHP 検査の強化・回帰テスト | PHPStan は level 6 を維持。level 7 の試験解析 56 件は未対応、level 7 以上の採用は必要時に検討。WordPress 非推奨 API の基本検査を導入済み。未収録・動的呼び出しの調査、機能別の追加確認は必要時に実施 |
| GitHub Actions（CI） | 初期合否判定と Linux 実行確認済み（[6.6](#66-github-actions-による-ci)）。既存上限の保守、同数の入れ替わり・再発検出、PHP パッチ版統一は残課題 |
| PHP 自動テスト | 単体・結合テスト基盤を導入済み。新規機能・重要処理から拡充し、プラグイン連携やブラウザ動作は別途検証 |
| JavaScript の管理方法 | 編集用 `.js`、配信用 `.min.js` への移行、`functions.php`・関連テンプレート・圧縮コマンドの整合。JS 単体テスト・Vue 関連環境は本格的な機能開発時に導入 |
| 画像圧縮の操作性 | VS Code タスクによる対象選択、パス指定、エラー終了コード・対象 0 件の扱い |
| 一時ファイルの管理 | `dist/` と圧縮時の一時 JS の管理・Git 除外方針 |
| Node.js のパッケージ情報 | `package.json` の `name`・npm への誤公開防止設定を必要に応じて追加し、ロックファイルと整合させる |
| Prettier・Stylelint の運用 | 現行設定で対象ファイルを検査し、整形と品質検査の運用を確立する |
| 別 PC での環境再現 | 事務所 PC で環境復元・各検査・ビルドを確認 |
| テスト・本番環境の管理 | 独自 DB・メール・保存先・外部 API・GTM/広告計測の隔離、ブランチと稼働コードの対応、SFTP 切り替えの安全性 |
| CD・デプロイ・復旧 | テストの配信対象・差分確認と退避・復旧手順を先に確立し、CI 合格後のテスト自動反映、実機確認した同一成果物の承認後の本番反映を検討。自動転送は未構築 |
| 実行時ログの保守 | 保存期限・自動ローテーションの検討、復旧操作の検証。事務所 PC で SSH 接続・ログ閲覧を確認 |

詳細な構築・操作・エラー対処は環境構築マニュアル v4.10 を参照します。事務所 PC では通常クローンから構築し、既存のサーバー設定を作り直さず、検査・ビルド・SFTP・SSH/ログ閲覧を確認します。

今後の作業は次の順序を基本とします（2026-12-04 時点の方針。CI を先行導入済み）：

1. PHP の自動テスト。PHPUnit の初期導入・Windows CLI の開発者報告・隔離 WordPress 結合テストの CI 実行を確認済み。新規機能・重要処理からテストを追加する。
2. CD の準備。テストサーバーの稼働コードと Git の対応、転送対象、隔離、認証・復旧条件を確認する。未確認のまま自動転送しない。
3. WPCS 残存 8 件の管理方針と PHP 書式指摘を整理する。暫定上限・比較基準の保守、再発検出を検討する。
4. CI/CD の段階的な導入。初期 CI の Linux 実行は確認済み。テスト自動反映と実機確認・復旧の検証を経て、承認後の本番反映を構築する。
5. JavaScript・SCSS・画像圧縮などフロントエンドの開発運用を改善する。JS 単体テストは本格的な機能開発時に導入する。
6. 事務所 PC での環境再現と日常作業の確認。

テスト・本番環境の分離、バックアップ・復旧、実行時ログの保守、機能別索引の維持と追加検証は並行して進めます。安全性に関わる問題は優先して対処します。設定や運用を変更した場合は README とマニュアルを整合させ、機能の対応関係と確認記録は索引で管理します。
