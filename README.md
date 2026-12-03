# totalsmart — 開発環境・プロジェクト管理

本プロジェクトは、トータルスマートのWebサイトの開発・運用・保守に必要なソースコード、開発環境、設定ファイル、開発ツールを一元管理するためのプロジェクトです。

本READMEでは、以下の内容を定義します。

- プロジェクトの構成と各ファイル・フォルダーの役割
- 開発環境の構築・復元・維持管理
- 使用するソフトウェア・ライブラリ・開発ツール
- コーディング・整形・品質検査・ビルドの方法
- テスト環境・本番環境への反映方法
- Git・GitHubによるバージョン管理
- 日常の開発作業とトラブル発生時の対応方法

本READMEを参照することで、プロジェクトの全体像を把握し、開発環境の準備から日常の開発・検証・運用まで進められることを目的とします。

この README は、プロジェクトの構成を理解し、開発環境の準備、ファイルの編集、検査、テスト環境への反映、Git への保存を手作業で進めるための手順書です。

最終確認日：2026-12-03  
確認対象ブランチ：`feature/dev_ishii`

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
- [12. 現在の整備状況](#12-現在の整備状況)

## 1. 開発環境の全体像

```text
自宅 PC・事務所 PC（Windows）
  VS Code で totalsmart/ を開く
      |
      +-- theme/ のファイルを編集する
      +-- PHP・Composer・Node.js で整形・検査・ビルドする
      |
      +-- SFTP --> テストサーバーで表示・機能を確認する
      |
      +-- Git --> GitHub に変更を保存する
```

**VS Code で開くのは `totalsmart/`、サーバーに転送するのは `theme/` 内の必要なファイルです。**

ローカル PC に WordPress 本体は構築していません。PHP の構文・品質・互換性などはローカルで検査し、WordPress 上での実際の動作はテストサーバーで確認します。

GitHub へのプッシュとサーバーへのアップロードは別の操作です。GitHub に保存しても、現在の運用ではサイトへ自動反映されません。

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
| サーバー | さくらのレンタルサーバ（テスト・本番） |
| サーバー PHP | PHP 8.3.37（モジュール版） |
| WordPress | テスト・本番とも 7.1.5（開発者による確認値） |
| データベース | バージョン・テストと本番の分離状況は要確認 |

バージョンは確認時点の値です。別の PC に構築する場合や更新する場合は、ローカル・サーバー・検査ツールの対応状況を確認してください。

## 2. ファイル・フォルダーの役割

### 2.1 プロジェクト直下

```text
totalsmart/
├── .phpstan-deps/          PHPStan で参照する外部プラグインのファイル
├── .vscode/                VS Code の編集・タスク・接続設定
├── node_modules/           npm でインストールする開発ツール
├── scripts/                PHP の開発用検査スクリプト
├── theme/                  WordPress テーマ本体
├── vendor/                 Composer でインストールする開発ツール
├── .editorconfig           編集時の文字コード・改行・インデント
├── .gitattributes          Git の改行コードなどの属性設定
├── .gitignore              Git 管理から除外するファイル・フォルダー
├── .prettierrc.json         Prettier の整形設定
├── .stylelintrc.js          Stylelint の検査設定
├── CLAUDE.md                別途管理する作業ルール（本手順の対象外）
├── composer.json           PHP の依存関係と検査コマンド
├── composer.lock           PHP の依存関係の固定バージョン
├── imagemin.mjs             画像圧縮用スクリプト
├── imagesize.mjs            HTML の画像サイズ属性を付与するスクリプト
├── package-lock.json       Node.js の依存関係の固定バージョン
├── package.json            Node.js の依存関係と実行コマンド
├── phpcs-compatibility.xml PHP バージョン互換性の検査設定
├── phpcs-format.xml        PHP 書式検査・自動整形の設定
├── phpcs.xml.dist          WordPress 品質・セキュリティ検査の設定
├── phpstan.neon.dist       PHPStan の静的解析設定
└── README.md               この作業手順書
```

### 2.2 WordPress テーマ（`theme/`）

主なファイル・フォルダーは次のとおりです。全ファイルを列挙したものではありません。

| ファイル・フォルダー | 役割・主な用途 |
|---|---|
| `functions.php` | テーマの共通機能、WordPress のフックや各種処理 |
| `header.php` / `footer.php` | 共通ヘッダー・フッター |
| `front-page.php` | トップページ用テンプレート |
| `page.php` / `page-*.php` | 固定ページ用テンプレート |
| `single.php` / `single-*.php` | 個別投稿用テンプレート |
| `archive.php` / `archive-*.php` | 投稿・カスタム投稿の一覧テンプレート |
| `404.php` | ページが見つからない場合のテンプレート |
| `include/` / `block/` | テンプレートから読み込む共通部品 |
| `settings/` | テーマ関連の設定・ライブラリなど |
| `scss/` | CSS の元になる SCSS ソース |
| `css/` | ブラウザで読み込む CSS ファイル |
| `js/` | JavaScript ソース・圧縮済み JS・ライブラリ |
| `img/` / `video/` | 画像・動画などの素材 |
| `cleaninglp/` / `shuurilp/` / `airconchangelp/` | 各ランディングページ用の CSS・画像など |

実際に変更するテンプレートは、ファイル名だけでなく WordPress のテンプレート階層、読み込み元、関連する CSS・JS を確認して決めます。

`theme/settings/class-tgm-plugin-activation.php` は外部ライブラリです。現在、書式検査・WPCS・PHPStan の分析・互換性検査では除外し、PHP 構文検査には含めています。

### 2.3 開発用フォルダー

| フォルダー | 何をするものか | 管理方法 |
|---|---|---|
| `vendor/` | PHPCS・PHPCBF・PHPStan など | `composer install` で復元 |
| `node_modules/` | Sass・Prettier・Stylelint・UglifyJS など | `npm ci` で復元 |
| `.phpstan-deps/` | Breadcrumb NavXT のクラス定義を PHPStan が参照 | [3.4](#34-phpstan-用の外部ファイルを準備する) の手順で復元 |
| `scripts/` | `lint.php`（構文検査）、`check.php`（一括検査） | Git で共有 |
| `.vscode/` | `settings.json`（編集設定）、`tasks.json`（整形・検査）、SFTP 接続設定 | 共通設定 2 ファイルのみ Git で共有 |

これらの開発用フォルダーやルートの設定ファイルは、WordPress サーバーへアップロードする必要はありません。

### 2.4 設定ファイルの使い分け

| 設定ファイル | 何を設定するか |
|---|---|
| [`.editorconfig`](.editorconfig) | テーマ PHP の UTF-8、LF、スペース 2 個のインデント |
| [`.gitattributes`](.gitattributes) | テーマ PHP と VS Code 共通設定の Git 上の改行を LF に固定 |
| [`.gitignore`](.gitignore) | 依存ライブラリ・認証設定などの除外 |
| [`.vscode/settings.json`](.vscode/settings.json) | PHP 保存時の自動整形を無効化、Intelephense の PHP バージョン指定など |
| [`.vscode/tasks.json`](.vscode/tasks.json) | 選択中の PHP ファイルを整形・検査するタスク |
| [`composer.json`](composer.json) / [`composer.lock`](composer.lock) | PHP の使用ツール、コマンド、確定した依存バージョン |
| [`phpcs-format.xml`](phpcs-format.xml) | 演算子・制御構文・関数・配列などの PHP 書式 |
| [`phpcs.xml.dist`](phpcs.xml.dist) | WordPress の入力・出力・nonce・SQL・品質など |
| [`phpstan.neon.dist`](phpstan.neon.dist) | PHPStan の解析対象、level 0、PHP 8.3.37、外部クラス |
| [`phpcs-compatibility.xml`](phpcs-compatibility.xml) | PHP 8.3 互換性の検査 |
| [`package.json`](package.json) / [`package-lock.json`](package-lock.json) | Node.js の使用ツール、コマンド、確定した依存バージョン |
| [`.prettierrc.json`](.prettierrc.json) | Prettier の書式（行幅 100、スペース 2 個、ダブルクォートなど） |
| [`.stylelintrc.js`](.stylelintrc.js) | CSS・SCSS の規約・品質検査 |

`composer.json` や `package.json` は使用するツールとコマンドを定義し、ロックファイルは実際にインストールする依存関係のバージョンを固定します。別 PC では両方を使用します。

## 3. 開発環境を準備する

新しい PC で初めて作業する場合、3.1 から順番に実施します。すでに環境を構築済みの場合は、必要な項目だけを確認してください。

### 3.1 PC に必要なソフトを準備する

| ソフト・拡張機能 | 用途 |
|---|---|
| [VS Code](https://code.visualstudio.com/) | エディタ |
| [Git](https://git-scm.com/) | Git 管理 |
| [Sourcetree](https://www.sourcetreeapp.com/) | Git 操作の GUI（任意） |
| [PHP for Windows](https://windows.php.net/download/) | ローカルで PHP を実行 |
| [Composer](https://getcomposer.org/) | PHP 開発ツールの管理 |
| [Node.js](https://nodejs.org/)・npm | フロントエンド開発ツールの実行 |
| PHP Intelephense (`bmewburn.vscode-intelephense-client`) | PHP の補完・定義ジャンプ |
| EditorConfig (`editorconfig.editorconfig`) | 編集時の書式設定 |
| SFTP (`natizyskunk.sftp`) | テストサーバーとのファイル転送 |

PHP は現在の構築手順では `C:\php83` に配置し、Windows の Path に追加しています。PHP CLI の `php.ini` では、curl・fileinfo・mbstring・openssl・zip などを利用できるように設定しています。インストール・Path・`php.ini` の詳細は別途管理する開発環境マニュアル v2.1 を参照してください。

PowerShell を開いて確認します。

```powershell
git --version
php -v
php --ini
php -m
composer --version
node -v
npm -v
```

すべての必要なコマンドが認識されることを確認します。Path を変更した場合は VS Code を再起動してください。

### 3.2 GitHub からプロジェクトを取得する

**初めて取得する場合のみ**、プロジェクトを置きたい親フォルダーの PowerShell で実行します。

```powershell
git clone --branch feature/dev_ishii https://github.com/kaiserdoragon/totalsmart.git
cd totalsmart
```

VS Code の「ファイル」→「フォルダーを開く」で、取得した `totalsmart/` を開きます。

以降のコマンドは、特記がなければ VS Code の PowerShell ターミナルから **`totalsmart/` 直下** で実行します。

```powershell
git branch --show-current
git status --short
```

現在の開発ブランチは `feature/dev_ishii` です。すでに取得済みの PC では clone し直さず、[10. 別の PC で作業を再開する](#10-別の-pc-で作業を再開する) の手順を使用します。

### 3.3 PHP 開発ツールをインストールする

```powershell
composer install --prefer-dist --no-interaction
```

`composer.lock` に基づいて、`vendor/` に開発ツールが復元されます。

主なツール（確認時点のロックファイル）：

| ツール | バージョン | 用途 |
|---|---|---|
| PHP_CodeSniffer / PHPCBF | 3.13.6 | 書式・品質の検査と自動整形 |
| WordPress Coding Standards（WPCS） | 3.4.1 | WordPress 向け品質検査 |
| PHPStan | 2.3.7 | 静的解析 |
| phpstan-wordpress | 2.0.4 | WordPress 対応の静的解析 |
| wordpress-stubs | 7.1.2 | WordPress 関数・クラスの解析用定義 |
| PHPCompatibility | 10.0.0-alpha2 | PHP 互換性検査 |
| PHPCompatibilityWP | 3.0.0-alpha2 | WordPress 対応の互換性検査 |
| PHPCompatibilityParagonie | 2.0.0-alpha2 | 互換性検査の関連ルール |

PHPCompatibility 系は PHPCS 3 系・WPCS との依存関係を考慮したプレリリース版の固定構成です。環境の復元には `composer install` を使用します。`composer update` は依存関係そのものを更新するため、復元作業では使用しません。

インストール後に確認します。

```powershell
composer validate --no-check-publish
composer run-script --list
php ./vendor/bin/phpcs -i
```

Composer の構文検証が成功し、`lint`、`format:check`、`wpcs`、`phpstan`、`compatibility`、`check` の 6 コマンドと必要な検査規約が認識されることを確認します。ライセンス未指定の警告だけであれば、今回の検査コマンドの実行を妨げません。

### 3.4 PHPStan 用の外部ファイルを準備する

PHPStan が Breadcrumb NavXT の `bcn_breadcrumb` クラスを解析するために、バージョン 7.5.2 のプラグインファイルが必要です。

```powershell
Test-Path .phpstan-deps/breadcrumb-navxt-7.5.2/breadcrumb-navxt/class.bcn_breadcrumb.php
```

`True` なら準備済みです。`False` の場合は、公式配布ファイルを取得・展開します。

```powershell
$dest = '.phpstan-deps/breadcrumb-navxt-7.5.2'
$zip = '.phpstan-deps/breadcrumb-navxt.7.5.2.zip'

New-Item -ItemType Directory -Path $dest -Force | Out-Null
Invoke-WebRequest `
  -Uri 'https://downloads.wordpress.org/plugin/breadcrumb-navxt.7.5.2.zip' `
  -OutFile $zip -ErrorAction Stop
Expand-Archive -LiteralPath $zip -DestinationPath $dest -Force -ErrorAction Stop

Test-Path "$dest/breadcrumb-navxt/class.bcn_breadcrumb.php"
```

最後の結果が `True` であることを確認します。取得・展開に失敗した場合は、そのエラーを解決してから進みます。

これはローカル解析用のファイルです。サーバーへインストールしたりアップロードしたりするものではありません。

### 3.5 フロントエンド開発ツールをインストールする

SCSS・CSS・JavaScript・画像などの作業を行う場合に必要です。

```powershell
npm ci
npm run
```

`npm ci` は `package-lock.json` に基づいて `node_modules/` を復元します。既存の `node_modules/` は置き換えられるため、作業中のビルドや監視タスクがある場合は停止してから実行します。

`npm run` は登録済みのスクリプト名を表示します。現行の npm Scripts には旧フォルダー構成を参照するものがあるため、実際のビルドは [7. SCSS・CSS・JavaScript・画像を扱う](#7-scsscssjavascript画像を扱う) を確認してください。

### 3.6 VS Code と検査環境の動作を確認する

Git で管理している `.vscode/settings.json`、`.vscode/tasks.json` は取得済みのため、通常は作成し直す必要はありません。

1. `theme/` 内の PHP ファイルを開き、右下の言語モードが `PHP` であることを確認する。
2. `get_header()` などの WordPress 関数にカーソルを合わせ、Intelephense の補完・定義情報が表示されるか確認する。
3. `Ctrl + Shift + P` → `Tasks: Run Task` → `PHP: Check current file format` で書式検査を実行できることを確認する。
4. `composer check` を実行し、5 種類の検査結果が集計されることを確認する。

```powershell
composer check
Write-Host "Check exit code: $LASTEXITCODE"
```

現在のコードには既存の書式・品質上の指摘があります。結果の判断は [6. PHP を検査する](#6-php-を検査する) を参照してください。

SFTP の接続設定は PC ごとに準備する必要があります。[8. テスト環境へ反映する](#8-テスト環境へ反映する) を参照してください。

## 4. 作業を開始する

通常の開発作業は次の順番です。

1. VS Code で `totalsmart/` を開く。
2. 作業ブランチ・未コミット変更を確認し、必要に応じて GitHub の最新変更を取り込む。
3. `theme/` 内の対象ファイルを編集する。
4. 必要な整形・ビルドを行う。
5. 構文・書式・品質などを検査し、差分を確認する。
6. テストサーバーに必要なファイルだけを反映して動作確認する。
7. Git にコミットし、GitHub へプッシュする。

作業開始時の確認コマンド：

```powershell
git branch --show-current
git status --short
```

`git status --short` が空なら未コミット変更はありません。別の PC の変更を取り込む場合は [10. 別の PC で作業を再開する](#10-別の-pc-で作業を再開する) を参照します。変更が残っている状態で上書きや強制同期をしないでください。

## 5. PHP を編集・整形する

### 5.1 基本の書式

`theme/` 内の PHP の編集方針は次のとおりです。

- 文字コード：UTF-8
- 改行コード：LF
- インデント：スペース 2 個
- 保存時の PHP 自動整形：無効
- 自動整形のルール：`phpcs-format.xml`（WordPress Coding Standards の全ルールではない）

既存コードには異なる書式が残っています。編集対象以外のファイルまで一括で整形する必要はありません。

### 5.2 VS Code で整形する（通常の方法）

1. 整形したい PHP ファイルを開き、`Ctrl + S` で保存する。
2. `Ctrl + Shift + P` でコマンドパレットを開く。
3. `Tasks: Run Task` を検索・選択する。
4. `PHP: Format current file` を選択する。
5. 整形結果を確認し、Git の差分を確認する。

検査だけを行いたい場合は `PHP: Check current file format` を選択します。

ショートカット `Ctrl + Alt + Shift + F` は任意のユーザー設定です。実テーマで反応しなかった事例があるため、タスクからの実行を標準手順とします。

### 5.3 PowerShell からファイル単位で整形・検査する

以下は `theme/page-remote.php` を対象とする例です。実際に作業するファイルのパスに置き換えてください。

```powershell
# 整形（対象ファイルを書き換える）
php ./vendor/bin/phpcbf --standard=phpcs-format.xml theme/page-remote.php
Write-Host "PHPCBF exit code: $LASTEXITCODE"

# 整形後の構文・書式検査
php -l theme/page-remote.php
Write-Host "PHP lint exit code: $LASTEXITCODE"

php ./vendor/bin/phpcs --standard=phpcs-format.xml --no-cache theme/page-remote.php
Write-Host "PHPCS exit code: $LASTEXITCODE"

# 差分の確認
git diff --check
Write-Host "Git diff check exit code: $LASTEXITCODE"
git diff -- theme/page-remote.php
```

PHPCBF 3 系の終了コードは、0 が修正対象なし、1 が修正成功、2 が一部修正不能、3 が実行上のエラーです。整形後に PHP 構文検査と PHPCS を実行し、それぞれ終了コード 0 を確認します。

HTML と PHP が混在するテンプレートや文字列は、書式変更でも表示に影響する場合があります。差分とテストサーバーでの表示を確認してください。

**自動整形には `phpcs-format.xml` だけを使用します。** 品質検査用の `phpcs.xml.dist` を指定した一括自動修正は、処理内容に影響する可能性があるため、通常の整形作業とは分けます。

## 6. PHP を検査する

### 6.1 使用するコマンド

PowerShell の実行場所は `totalsmart/` 直下です。以下の検査コマンドは PHP ソースを自動修正しません。

| コマンド | 検査内容 | 設定・処理ファイル |
|---|---|---|
| `composer lint` | PHP 構文エラー | `scripts/lint.php` |
| `composer format:check -- --report=summary` | PHP 書式違反の集計 | `phpcs-format.xml` |
| `composer wpcs` | WordPress 品質・セキュリティ | `phpcs.xml.dist` |
| `composer phpstan` | 型・関数・クラスなどの静的解析 | `phpstan.neon.dist` |
| `composer compatibility` | PHP 8.3 との互換性 | `phpcs-compatibility.xml` |
| `composer check` | 上記 5 種類を一括検査 | `scripts/check.php` |

書式検査で詳細な指摘箇所を表示したい場合は `composer format:check` を実行します。特定ファイルの WPCS の指摘を確認する場合は、次のように実行します。

```powershell
php ./vendor/bin/phpcs --standard=phpcs.xml.dist --no-cache theme/page-remote.php
```

### 6.2 一括検査の実行

```powershell
composer check
Write-Host "Check exit code: $LASTEXITCODE"
```

途中で不合格になっても残りの検査を実行し、最後に結果を集計します。

直近の確認結果：

```text
=== Check summary ===
lint             PASS (exit 0)
format:check     FAIL (exit 2)
wpcs             FAIL (exit 2)
phpstan          PASS (exit 0)
compatibility    PASS (exit 0)
Checks: 5 run, 2 failed
Check exit code: 1
```

### 6.3 結果の判断

| 検査 | 確認時点の結果 | 作業後の確認 |
|---|---|---|
| PHP 構文 | PASS（以前は 48 ファイル） | 終了コード 0、検査件数、失敗 0 件 |
| PHP 書式 | 43 ファイル・5,399 件の既存指摘 | 編集ファイルの書式を確認し、新しい指摘を調べる |
| WPCS | 23 ファイル・65 エラー、11 警告（計 76 件） | 既存指摘と変更による指摘を区別する |
| PHPStan | 指摘 0 件 | 終了コード 0 |
| PHP 互換性 | 47 ファイル・指摘 0 件 | 終了コード 0 |
| 一括検査 | 5 検査中 3 合格・2 不合格 | 全検査の実行と集計結果を確認する |

`composer check` は全検査が合格なら終了コード 0、1 つ以上不合格なら終了コード 1 です。現在のコードには既存指摘があるため、終了コード 1 自体は想定内ですが、**すべてのコードが合格したという意味ではありません。**

既存の件数と同じでも、新しい指摘がないことの証明にはなりません。変更箇所の検査結果を確認します。検査結果が以前と異なる場合は、原因を調べてからテスト反映へ進みます。

構文検査の件数だけを確認したい場合：

```powershell
composer lint
Write-Host "Lint exit code: $LASTEXITCODE"
```

期待する表示は `Lint: 48 checked, 0 failed`（従来と同じ対象数の場合）と `Lint exit code: 0` です。最新の実機ログでは一括検査の PASS は確認済みですが、構文検査の総件数は別途確認します。

## 7. SCSS・CSS・JavaScript・画像を扱う

### 7.1 使用ツール

| ツール | 確認済みロックファイルのバージョン | 用途 |
|---|---|---|
| Sass | 1.99.0 | SCSS を CSS に変換 |
| UglifyJS | 3.19.3 | JavaScript の圧縮 |
| Prettier | 2.8.8 | CSS・SCSS・JS などの書式整形 |
| Stylelint | 14.16.1 | CSS・SCSS の書式・品質検査 |
| PostCSS CLI / Autoprefixer | 10.1.0 / 10.5.0 | CSS の後処理 |
| imagemin / image-size | 9.0.1 / 1.2.1 | 画像圧縮・画像サイズ取得 |

ツールを利用するには、ルートで `npm ci` による依存関係の復元が必要です。

### 7.2 現在の npm Scripts と注意点

`package.json`・`package-lock.json`・画像処理スクリプトは `theme/` から `totalsmart/` 直下へ移動済みです。しかし、一部のスクリプトは旧配置の相対パスを参照したままです。

```powershell
npm run
```

| 登録済みコマンド | 目的 | 現在の注意点 |
|---|---|---|
| `npm run watch` | Sass・PostCSS の並列実行 | 呼び出す `sass`、`postcss` スクリプトが未定義 |
| `npm run dev-sass` / `npm run pro-sass` | 通常ページ CSS の展開・圧縮、監視 | `./scss/`、`./css/` の参照先が旧構成 |
| `npm run dev-lp1-scss` / `npm run pro-lp1-scss` | cleaninglp の CSS ビルド・監視 | 旧構成 |
| `npm run dev-lp2-scss` / `npm run pro-lp2-scss` | shuurilp の CSS ビルド・監視 | 旧構成 |
| `npm run dev-lp3-scss` / `npm run pro-lp3-scss` | airconchangelp の CSS ビルド・監視 | 旧構成 |
| `npm run js-min` | JavaScript の圧縮 | `./js/` の参照先が旧構成 |
| `npm run imagesize` | HTML に画像サイズを設定 | 旧 WordPress パスを参照し、HTML を上書きする |
| `npm run imagemin` | 画像の圧縮 | `cleaninglp/img` から `dist` への相対パスを要確認 |

現時点で `build:css` は定義されていません。ルート移動後の npm Scripts は未検証のため、旧コマンドをそのまま使わず、必要な入出力先を確認してから作業します。

### 7.3 SCSS と生成先 CSS の対応

現在のソースファイルの配置と従来のスクリプトから確認できる対応関係です。

| 編集する SCSS | 生成先 CSS |
|---|---|
| `theme/scss/style.scss` | `theme/css/style.css` |
| `theme/scss/reset.scss` | `theme/css/reset.css` |
| `theme/scss/cleaninglp.scss` | `theme/cleaninglp/css/style.css` |
| `theme/scss/shuurilp.scss` | `theme/shuurilp/css/style.css` |
| `theme/scss/airconchangelp.scss` | `theme/airconchangelp/css/style.css` |
| `theme/scss/reset.scss` | 各 LP の `css/reset.css` にも対応 |

SCSS を編集した場合は、対応する CSS の生成要否を確認します。生成された CSS の一部は Git で管理されています。

### 7.4 Sass・JavaScript の手動実行例（Windows）

以下は既存のローカルツールと新しいディレクトリ配置に合わせた**手動実行例**です。ルート移動後の Windows 実機でのビルド結果は未確認です。実行前に対象ファイル、生成先、既存の未コミット変更を確認し、初回は対象を 1 ファイルに限定します。

Sass（通常ページの `style.scss` を例にする）：

```powershell
Test-Path .\node_modules\.bin\sass.cmd
Test-Path theme/scss/style.scss
Test-Path theme/css
```

すべて `True` なら次を実行します。`--style=expanded` は読みやすい CSS、`--style=compressed` は圧縮 CSS です。既存のビルド形式に合わせて選択します。

```powershell
& .\node_modules\.bin\sass.cmd --no-source-map --style=expanded `
  theme/scss/style.scss theme/css/style.css
Write-Host "Sass exit code: $LASTEXITCODE"
```

この例は `style.css` を書き換えます。終了コード 0 を確認して差分とブラウザでの表示を確認します。LP の場合は 7.3 の対応する入出力パスに置き換えます。監視を開始する `--watch` は付けていません。

JavaScript 圧縮：

```powershell
Test-Path .\node_modules\.bin\uglifyjs.cmd
Test-Path theme/js/scripts.js
Test-Path theme/js
```

すべて `True` で、対象が正しければ次を実行します。

```powershell
& .\node_modules\.bin\uglifyjs.cmd theme/js/scripts.js -c -m `
  --output theme/js/scripts.min.js
Write-Host "UglifyJS exit code: $LASTEXITCODE"
```

この例は `scripts.min.js` を生成・上書きします。実際に WordPress が読み込むファイルを確認し、変更した機能をテストします。

どちらの場合も、PostCSS などの追加工程の要否、圧縮形式、表示・機能への影響を別途確認します。これらの直接実行例だけで従来のビルド工程全体を再現できると判断しないでください。

### 7.5 Prettier・Stylelint の検査例

対象ファイルを限定して検査する例です。現在の設定での動作は PHP 環境の検証とは別途確認が必要です。

```powershell
& .\node_modules\.bin\prettier.cmd --check theme/scss/style.scss
& .\node_modules\.bin\stylelint.cmd theme/scss/style.scss
```

`--check` は Prettier の書式検査です。`--write` や Stylelint の `--fix` はファイルを書き換えるため、必要な対象に限って使用します。PHP の整形には PHPCBF を使用します。

### 7.6 画像処理

- `imagemin.mjs`：画像圧縮。現行コードの `SOURCE_DIR` は `cleaninglp/img`、`DEST_DIR` は `dist`。
- `imagesize.mjs`：HTML の `img` などに `width`・`height` を設定する。現行コードは旧 WordPress パスの `index.html` を対象とし、同じ HTML を上書きする。

両方ともルート移動後の対象パスを修正・検証してから使用します。原本をバックアップし、生成先・上書きの有無を確認してください。

## 8. テスト環境へ反映する

### 8.1 SFTP の設定

VS Code の SFTP 拡張機能を使用します。接続設定は `totalsmart/.vscode/sftp.json` で PC ごとに管理します。

| 項目 | 設定内容 |
|---|---|
| `context` | `./theme`（ローカル側の転送起点） |
| `remotePath` | サーバー上の実際の WordPress テーマディレクトリ |
| `uploadOnSave` | `false`（保存時にアップロードしない） |
| `downloadOnOpen` | `false`（開いたときにダウンロードしない） |

既存の `sftp.json` の必要な項目だけを確認・修正します。次は設定項目の例であり、この内容だけで接続できるわけではありません。`remotePath` などは実際のテスト環境に合わせて設定してください。

```json
{
  "context": "./theme",
  "remotePath": "/<TEST_THEME_DIRECTORY>",
  "uploadOnSave": false,
  "downloadOnOpen": false
}
```

```text
ローカル: totalsmart/theme/page-remote.php
                         |
                         | SFTP
                         v
サーバー: WordPress のテーマディレクトリ/page-remote.php
```

`context` と `remotePath` を対応させることで、サーバー側で `theme/theme/` のように階層が重複することを防ぎます。`remotePath` の実際の値はサーバーのテーマディレクトリを確認して設定します。

接続情報・認証情報は README や GitHub に記載しません。

### 8.2 アップロードする

1. ローカルの対象ファイルを保存し、検査結果と差分を確認する。
2. SFTP の接続先がテスト環境であること、自動アップロードが無効であることを確認する。
3. 対象ファイルを開き、コマンドパレットの `SFTP: List Active Folder` でサーバー側の対応フォルダー・既存ファイルを確認する。一覧は `Esc` で閉じる。
4. サーバー上の変更前ファイルを別の安全な保存先へバックアップする。編集中のローカルファイルを上書きしないよう注意する。
5. ローカルの変更ファイルを開き、`Ctrl + Shift + P` → `SFTP: Upload Active File` を実行する。変更したファイルだけを転送する。
6. テストサイトをブラウザで開き、表示・機能・エラーを確認する。

フォルダー全体の同期や削除を伴う転送は、通常のファイル修正では使用しません。`vendor/`、`node_modules/`、`.phpstan-deps/`、`scripts/`、`.vscode/`、ルートの設定ファイルは転送しません。

### 8.3 動作確認する

- PHP：ページが表示されるか、変更箇所・共通部品・関連機能が正常か、PHP エラー・警告や関連ログがないか。
- CSS：表示崩れ、スマートフォン表示、関連ページへの影響がないか。
- JavaScript：変更機能が動くか、ブラウザのコンソールに新しいエラーがないか。

問題がある場合は変更前のファイルをテストサーバーへ戻し、原因を調べます。

本番環境の反映、データベースの変更、バックアップ・復旧の標準化は別工程です。テストと本番の DB の分離状況は未確認なので、データの登録・更新・メール送信などを伴う試験は、安全な環境であることを確認してから実施してください。

## 9. Git へ保存する

GitHub で管理するリポジトリは公開されているため、認証情報や非公開情報を含めないことが重要です。

### 9.1 Git 管理対象

| Git で管理する | Git に登録しない |
|---|---|
| `theme/` の管理対象ファイル（生成 CSS の一部も含む） | `vendor/` |
| `scripts/` | `node_modules/` |
| `composer.json`・`composer.lock` | `.phpstan-deps/` |
| `package.json`・`package-lock.json` | `auth.json` などの認証ファイル |
| 各種書式・検査・ビルド設定 | `.vscode/sftp.json`・`.vscode/_sftp.json` などの接続設定 |
| `.vscode/settings.json`・`.vscode/tasks.json` | その他のルート `.vscode/` 内の設定 |
| `.gitignore`・`.gitattributes`・README など | `theme/.vscode/`、秘密鍵・認証情報・非公開情報 |

現在の `.gitignore` はルート `.vscode/` の中身を原則除外し、共通設定 2 ファイルを例外として登録します。`theme/.vscode/` も除外します。

```powershell
git check-ignore -v -- .vscode/sftp.json .vscode/_sftp.json theme/.vscode/sftp.json
git ls-files -- .vscode theme/.vscode auth.json
```

`git check-ignore` で SFTP 設定が除外され、`git ls-files` で `.vscode/settings.json` と `.vscode/tasks.json` だけが追跡対象として表示されることを確認します。

`.gitignore` は過去の履歴や既に追跡済みのファイルを消しません。誤登録した場合は公開・プッシュを止め、必要に応じて認証情報の失効・再発行や履歴への対処を行います。

### 9.2 差分を確認し、コミットする

```powershell
git branch --show-current
git status --short
git diff --stat
git diff --check
Write-Host "Git diff check exit code: $LASTEXITCODE"
```

Sourcetree または VS Code で差分を確認し、今回変更したファイルだけをステージングします。

以下は `theme/page-remote.php` を変更した場合の例です。実際の変更対象に置き換えてください。

```powershell
git add -- theme/page-remote.php
git diff --cached --name-status
git diff --cached --check
Write-Host "Staged diff check exit code: $LASTEXITCODE"
```

登録ファイルと差分の内容に問題がなく、終了コード 0 であることを確認します。秘密情報の誤登録防止のため `git add .` で一括登録しません。

```powershell
git commit -m "リモートサポートページの書式を修正"
```

コミットメッセージは実際の変更内容に合わせて記載します。Sourcetree で同じ操作を行っても構いません。

### 9.3 GitHub へプッシュする

作業ブランチが `feature/dev_ishii` である場合の例：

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

この操作は `main` へのマージや本番反映とは別です。

## 10. 別の PC で作業を再開する

すでにプロジェクトを取得済みの PC では、次の手順で最新の環境・ソースを取得します。初めての場合は [3. 開発環境を準備する](#3-開発環境を準備する) を参照します。

1. `totalsmart/` を開く。
2. 作業ブランチと未コミット変更の有無を確認する。
3. 未コミット変更がないことを確認してから最新変更を取得する。

```powershell
git branch --show-current
git status --short
```

`feature/dev_ishii` にいて作業ツリーがきれいであれば、次を実行します。

```powershell
git pull --ff-only origin feature/dev_ishii
```

別ブランチにいる場合は、変更を保存してから対象ブランチへ切り替えます。`--ff-only` で取得できない場合はブランチの分岐状況を確認し、強制上書きしないでください。

必要に応じて開発ツールを復元します。

| 状況 | 操作 |
|---|---|
| PHP 依存関係が未導入、または Composer のロックファイルが変更された | `composer install --prefer-dist --no-interaction` |
| Node.js 依存関係が未導入、または npm のロックファイルが変更された | `npm ci`（フロントエンド作業時） |
| `.phpstan-deps/` の参照ファイルが不足 | 3.4 の手順 |
| SFTP 接続設定がない | 8.1 の手順で個別設定 |

```powershell
composer check
Write-Host "Check exit code: $LASTEXITCODE"
```

同じ検査が実行できることを確認したうえで作業を再開します。共通の VS Code 設定は Git で復元されますが、SFTP 接続設定、PHP 本体、Path、各拡張機能は PC ごとに準備が必要です。

## 11. 困ったときの確認方法

| 症状 | 確認すること |
|---|---|
| `php` や `composer` が認識されない | インストール・Path・VS Code の再起動、`php -v` |
| Composer のインストールに失敗 | PHP 拡張機能・ネットワーク・権限エラーを確認。cURL 権限エラーの対処は詳細マニュアルを参照 |
| PHPStan が Breadcrumb NavXT のクラスを認識しない | `3.4` の参照ファイルと `phpstan.neon.dist` のパス |
| PHP 自動整形が動かない | PHP ファイルを保存してから `Tasks: Run Task` で実行。`vendor/` と `phpcs-format.xml` を確認 |
| `composer check` の終了コードが 1 | 最終集計を確認し、既存指摘と実行エラー・新規指摘を区別 |
| 構文検査の集計が表示されない | `scripts/lint.php` の末尾に集計処理と `exit(...)` があることを確認 |
| 一括検査の集計が表示されない | `scripts/check.php` の末尾に集計処理と `exit(...)` があることを確認 |
| Git の LF/CRLF 警告 | `.gitattributes` と `git ls-files --eol -- 対象ファイル` で改行コードを確認 |
| SFTP の転送先がずれる | VS Code のルート、`context`、`remotePath` の対応と一覧表示を確認 |
| npm コマンドがファイルを見つけられない | `package.json` の旧相対パスと現行の `theme/` 配下のパスを比較 |

一括検査の設定を変更する場合は、合格時だけでなく不合格時にも正しい終了コードを返すことを確認してください。検査を通すためだけにルールを無効化したり、終了コードを無視したりしないでください。

## 12. 現在の整備状況

| 状態 | 項目 |
|---|---|
| 完了 | 自宅 PC の PHP・Composer、PHP 検査ツールの導入 |
| 完了 | PHP 書式ルール、VS Code タスク、改行コード管理 |
| 完了 | テーマファイル `page-remote.php` の整形・テスト反映 |
| 完了 | Composer の個別検査・一括検査の動作確認と Git への保存 |
| 完了 | SFTP 設定の Git 除外、VS Code 共通設定の共有 |
| 次の作業 | 構文検査件数の再確認、Windows での安全な異常系検証 |
| 未完了 | GitHub Actions による自動検査（CI） |
| 未完了 | 既存の書式・品質指摘と新規指摘を区別する CI の方針 |
| 未完了 | 事務所 PC での環境再現と動作確認 |
| 未完了 | npm Scripts の現行フォルダー対応とビルド検証 |
| 未完了 | デプロイ・バックアップ・復旧手順、DB 分離状況の確認 |

詳細な初回インストール、エラー対処、設定ファイル全文は別途管理する「WordPress PHP 開発環境・作業環境マニュアル v2.1」を参照してください。

構成を変更した場合は、実際の設定ファイル・ロックファイル・検査結果と README の記載が一致するように更新します。
