# 旧 CyTech Engineer Step7 「商品管理システム」

## 📦 概要

本システムは自動販売機の売り上げ管理、商品管理を目的としたウェブアプリケーションです。
主な機能は以下のとおりです。

- ユーザ認証機能
- 商品の登録(Create)
- 商品の検索と商品情報の参照(Read)
- 商品情報の編集・更新(Update)
- 商品の削除(Delete)

## 🎬 動作イメージ

![デモ](docs/images/demo.gif)

## 🏗️ 環境構築

1. ソフトウェアのインストール

   お使いの環境にそれぞれ上から順番にインストールしてください。ネイティブでも、パッケージマネージャ経由でも、コンテナでもかまいません。

   1. PHP
   1. Composer
   1. MariaDB
   1. Node.js
   1. Git

   <br>

   > [!NOTE]
   >
   > **下記は動作がおかしいとき用の設定です。まずは飛ばしてください。**
   >
   > `php.ini`の下記の項目の行頭の ";" を外して有効化したり、値を書き換えたりしてください。
   >
   > | キー | 初期値 | 推奨値 | 用途 |
   > | :--- | :--- | :--- | :--- |
   > | `extension` | 無効 | 有効(`intl`) | 数値・通貨フォーマット, バリデーション, 多言語の文字列比較 |
   > | `date.timezone` | `Europe/Berlin` | `Asia/Tokyo` | PHP のタイムゾーン |
   >
   > <br>
   >
   > `my.ini` の `default-time-zone` を追記して明示してください。
   >
   > | セクション | キー | 初期値 | 推奨値 | 用途 |
   > | :--- | :--- | :--- | :--- | :--- |
   > | `[mysqld]` | `default-time-zone` | 未指定(デフォルトで OS のタイムゾーンが指定されている) | `'+09:00'` | DB のタイムゾーン |

1. プロジェクトを配置したいディレクトリへ移動
1. リポジトリの取得

   GitHub からクローンし、プロジェクトディレクトリへ移動します。

   ```bash
   git clone git@github.com:sakiyatakumi000531/tng-cte-s7and8.git
   cd ./tng-cte-s7and8/
   ```

1. 環境変数ファイル (`.env`) の作成

   `.env.example` を複製して `.env` を作成します。

   *OS によってコピーのコマンドが異なるので、いずれかを実行してください。*

   Windows OS

   ```bash
   copy .env.example .env
   ```

   macOS / Linux OS

   ```bash
   cp .env.example .env
   ```

1. アプリケーションキーの生成

   `.env` の `APP_KEY` の値を設定します。

   ```bash
   php artisan key:generate
   ```

1. 環境変数の設定( `DB_PASSWORD` のみ)

   ### 環境変数

   | キー | 説明 | 値 |
   | :--- | :--- | :--- |
   | `API_KEY` | 静的トークン | `php artisan key:generate`で生成してください |
   | `APP_LOCALE` | システム言語 | `ja` |
   | `APP_FAKER_LOCALE` | Fakerが生成するデータの言語 | `ja_JP` |
   | `APP_TIMEZONE` | Laravel のタイムゾーン | `Asia/Tokyo` |
   | `DB_CONNECTION` | 使用するデータベースの種類 | `mariadb` |
   | `DB_HOST` | データベースサーバの場所 | `127.0.0.1` |
   | `DB_PORT` | データベースのポート番号 | `3306` |
   | `DB_DATABASE` | データベースの名前 | `tng_cte_s7and8` |
   | `DB_USERNAME` | データベースにログインする際のユーザ名 | `root` |
   | `DB_PASSWORD` | データベースにログインする際のパスワード | セキュリティ上ここでの記載は避けます |

   > [!NOTE]
   >
   > `.env.example` を 複製して `.env` を作成したときにはすでに DB の設定はほぼ完了しています。あとは `DB_PASSWORD` の値を設定してください。

1. PHP パッケージのインストール

   `composer.lock` (または `composer.json`) をもとに `vendor/` 以下を復元します。

   ```bash
   composer install
   ```

1. シンボリックリンクの作成

   `public/storage` と `storage/app/public` をつなぐシンボリックリンクを作成します。

   ```bash
   php artisan storage:link
   ```

1. マイグレーション & シーダ の実行

   テーブル構造の作成とテストデータの生成を行います。

   ```bash
   php artisan migrate --seed
   ```

   > [!NOTE]
   >
   > データベース `tng_cte_s7and8` が存在しないので作成するか聞かれますが、`yes` と答えてください。

   ### 初期ユーザ

   シーダを実行すると自動で作成されます。

   | ユーザ名 | メールアドレス | 説明 |
   | :--- | :--- | :--- |
   | `Test User` | `test@example.com` | Laravelのデフォルト |
   | `user` | `user@example.com` | 開発用に作成したもの |

1. フロントエンド依存パッケージのインストール

   Vite など、`package.json` に記載されたパッケージをまとめて `node_modules/` フォルダにインストールします。

   ```bash
   npm install
   ```

1. フロントエンドアセットのビルド

   開発または本番向けにアセットを用意します。

   ```bash
   npm run build
   ```

   > [!NOTE]
   >
   > 変更を監視しながら動かす場合は `npm run build` を `npm run dev` に置き換えて実行してください。

1. PHP 標準のビルトイン Web サーバの起動

   ```bash
   php artisan serve
   ```

   > [!NOTE]
   >
   > 前のステップで `npm run dev` を実行した場合、`php artisan serve` は別のターミナルを開いて実行してください。

1. プロジェクトへアクセス

    ブラウザで <http://127.0.0.1:8000/> にアクセスしてください。

## ✨こだわり機能・技術

### 全画面共通

- **テンプレート(ベースレイアウト)の継承**
- **「Thin Controller」 の徹底**
- **ページ遷移時に「商品情報一覧」画面で入力した検索条件を維持**
- 未ログインの状態でプロジェクトにアクセスした場合、「ログイン」画面へリダイレクト
- 「ログアウト」ボタンの追加
- ボタンをホバーした際に押し込んだようなアニメーションを実装

### 商品情報一覧画面

- 「(検索条件)リセット」ボタンの追加
- 「削除」ボタン押下時に確認ダイアログを表示
- ホバー中の商品の色を変更

### 商品新規登録画面

- サブビューのインクルード

### 商品情報編集画面

- サブビューのインクルード

### バリデーション

- **FormRequest の利用**

### データベース

- **Factory->$faker によるテストデータの生成**
- **DatabaseSeeder によるデータの一括投入**
- **リレーション(一対一, 一対多)の厳守(紐づいています)**

## 🗺️ 今後の展望・改善の予定

- [ ] 商品情報編集画面に元の画像のファイル名を表示させる
- [ ] 商品新規登録画面と商品情報更新画面で新たな画像を選択した際にそのプレビューを表示させる
- [ ] 自作のボタンのサイズを統一する
- [ ] 商品画像のサイズを制御する

## 🛠️ 使用技術

### OS

| 技術・ツール | 開発環境 | 推奨環境 |
| :--- | :--- | :--- |
| OS | Windows 11 version 26H2 | Windows / macOS / Linux の最新の安定版 |

### 言語

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white&style=for-the-badge)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-663399?logo=css&logoColor=white&style=for-the-badge)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Markdown](https://img.shields.io/badge/Markdown-000000?logo=markdown&logoColor=white&style=for-the-badge)

| 技術・ツール | 開発バージョン | 推奨バージョン | 役割・用途 |
| :--- | :--- | :--- | :--- |
| **PHP** | 8.5.13 | 8.3系 または 現行の安定版(8.2以上) | バックエンドのサーバサイド処理 |
| **HTML** | HTML5 | HTML5 以降 | 画面構造の記述 |
| **CSS** | CSS3 | CSS3 以降 | スタイリングの記述 |
| **JavaScript** | ES2022 | ES2022 以降 | 画面上の動的な UI 制御・非同期通信 |
| **Markdown** | GFM (GitHub Flavored Markdown) | GFM 準拠 | README やドキュメントの記述 |

### フレームワーク・ミドルウェア

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-003545?style=for-the-badge&logo=mariadb&logoColor=white)

| 技術・ツール | 開発バージョン | 推奨バージョン | 役割・用途 |
| :--- | :--- | :--- | :--- |
| **Laravel** | 12.74.0 | 12.0以上 または 現行の安定版 | アプリケーション全体の基盤となる PHP フレームワーク |
| **MariaDB** | 10.11.19 | 現行の安定版(`utf8mb4` 推奨) | アプリケーションデータを永続化させるリレーショナルデータベース |

### パッケージ管理・ビルド環境

![Composer](https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-6DA55F?style=for-the-badge&logo=node.js&logoColor=white)
![npm](https://img.shields.io/badge/npm-CB3837?logo=npm&logoColor=white&style=for-the-badge)
![Vite](https://img.shields.io/badge/Vite-9135FF?style=for-the-badge&logo=vite&logoColor=white)

| 技術・ツール | 開発バージョン | 推奨バージョン | 役割・用途 |
| :--- | :--- | :--- | :--- |
| **Composer** | 2.11.3 | 現行の安定版 | PHP ライブラリ・フレームワークの依存関係管理 |
| **Node.js** | 26.13.1 | LTS 版 | フロントエンドツールを動作させる JavaScript 実行環境 |
| **npm** | 11.20.0 | Node.js LTS 同梱版 | フロントエンドパッケージの依存関係管理 |
| **Vite** | 7.3.8 | `laravel-vite-plugin` 対応安定版 | CSS / JavaScript のバンドルおよび開発サーバ |

### バージョン管理

![Git](https://img.shields.io/badge/Git-F05032?style=for-the-badge&logo=git&logoColor=white)
![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)

| 技術・ツール | 開発バージョン | 推奨バージョン | 役割・用途 |
| :--- | :--- | :--- | :--- |
| **Git** | 2.56.1 (Git for Windows) | 最新の安定版 | ソースコードの変更履歴管理 |
| **GitHub** | クラウド | クラウド | リモートリポジトリのホスティングおよびコード公開 |

### その他

![Google Gemini](https://img.shields.io/badge/Google_Gemini-8E75B2?logo=googlegemini&logoColor=white&style=for-the-badge)
![Google Fonts](https://img.shields.io/badge/Google_Fonts-4285F4?logo=googlefonts&logoColor=white&style=for-the-badge)
![Simple Icons](https://img.shields.io/badge/Simple_Icons-111111?logo=simple_icons&logoColor=white&style=for-the-badge)
![Shields.io](https://img.shields.io/badge/Shields.io-000000?logo=shields.io&logoColor=white&style=for-the-badge)

| 技術・ツール | 役割・用途 |
| :--- | :--- |
| **Google Gemini** | 設計相談・コード作成支援 |
| **Google Fonts** | Web フォントの読み込み・適用 |
| **Simple Icons / Shields.io** | README 内の技術バッジ作成 |

## 🎨 使用素材

サンプル画像（商品ダミー画像など）には、以下のフリー素材を使用しています。

- [いらすとや](https://www.irasutoya.com/)

## 📚参考文献

実装にあたり、以下の書籍を参考にしました。

- 『PHPフレームワーク Laravel入門 第3版』( 掌田津耶乃 / 秀和システム新社 )
- 『独習PHP 第4版』( 山田 祥寛 / 翔泳社 )
- 『独習JavaScript 新版』( CodeMafia 外村 将大 / 翔泳社 )
- 『できるポケット Web制作必携 HTML&CSS全事典 改訂4版』( 加藤善規, できるシリーズ編集部 / インプレス )
- 『いちばんやさしいGit&GitHubの教本 第3版 人気講師が教えるバージョン管理＆共有入門』( 横田紋奈, 宇賀神みずき / インプレス )
- 『ITエンジニアのためのMarkdown実践入門─⁠─生成AI時代の"伝わる"書き方』( 平田賀一 / 技術評論社 )

## 👤作者

sakiyatakumi000531
