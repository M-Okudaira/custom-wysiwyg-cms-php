# custom-wysiwyg-cms-php

PHPで独自開発したWYSIWYG CMSのサンプル版です。  
HTML編集、画像管理、SQLite保存、管理画面機能を実装しています。

> 実務で開発したWYSIWYG CMS機能をもとに、ポートフォリオ公開用として再構成したサンプルです。  
> 本番環境の設定値、認証情報、顧客固有情報、商用ロジックは含めていません。

## 概要

このリポジトリは、PHP / JavaScript / SQLite を用いた軽量CMSのサンプルです。  
管理画面でHTMLコンテンツを編集し、SQLiteへ保存します。  
また、本文中で利用される画像ファイルを管理し、未使用ファイルを整理する仕組みも含みます。

## 主な機能

- WYSIWYG形式のHTML編集エリア
- 太字、斜体、下線、見出し、リンクなどの基本編集
- 編集内容のSQLite保存
- ページデータの追加・更新・削除
- アップロード画像の管理
- 本文中で使われなくなった画像ファイルの削除
- 管理画面向けのシンプルな編集UI

## 技術スタック

- PHP 8系想定
- JavaScript
- SQLite
- HTML / CSS
- PDO

## ファイル構成

```text
custom-wysiwyg-cms-php/
├── README.md
├── db.php
├── editor.php
├── file_manager.php
├── sample.sql
└── screenshots/
    └── README.md
```

## 各ファイルの役割

### db.php

SQLite接続、テーブル初期化、ページデータのCRUD処理を担当します。

### editor.php

WYSIWYG編集画面のサンプルです。  
`contenteditable` を利用してHTMLを編集し、保存時にhidden項目へHTMLを格納してPOSTします。

### file_manager.php

本文HTMLから画像ファイル名を抽出し、使用中ファイルの管理、未使用ファイルの削除を行うサンプルです。

### sample.sql

SQLiteで利用するテーブル定義のサンプルです。

## セットアップ例

```bash
git clone https://github.com/your-name/custom-wysiwyg-cms-php.git
cd custom-wysiwyg-cms-php
php -S localhost:8000
```

ブラウザで以下を開きます。

```text
http://localhost:8000/editor.php
```

## データ保存先

初回実行時に `data/cms.sqlite` を作成します。  
画像ファイルは `data/uploads/` 配下に配置する想定です。

## ポートフォリオとしてのポイント

このサンプルでは、以下の実務経験を示すことを目的としています。

- PHPによるCMS基盤開発
- SQLite / PDO を用いたDB操作
- WYSIWYG編集機能の実装
- HTMLコンテンツの保存・表示
- アップロードファイル管理
- 未使用ファイル削除など運用を意識した設計
- 小規模サービスを継続運用するための保守性への配慮

## 注意事項

このリポジトリはポートフォリオ用サンプルです。  
本番利用する場合は、以下の対応が必要です。

- CSRF対策
- 認証・認可
- 入力値検証
- HTMLサニタイズ
- XSS対策
- ファイルアップロード時のMIMEチェック
- 画像ファイル名の正規化
- ログ出力
- エラーハンドリング強化

## ライセンス

Portfolio sample.  
必要に応じてライセンスを設定してください。
