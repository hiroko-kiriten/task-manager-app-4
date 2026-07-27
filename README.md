# COACHTECH タスク管理アプリ

○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○
○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○

## 作成者

石川　浩子

## 使用技術

PHP 8.3.6
laravel
MySQL
Nginx
Docker version 29.5.3
git version 2.43.0


## ER図
[users]                     [categories]
  id (PK)                     id (PK)
  name                        name
  email                       created_at
  password                    updated_at
  created_at                    |
  updated_at                    |
    |                           |
    | 1:多                      | 1:多
    |                           |
    +---------------------------+
                |
                v
            [tasks]
              id (PK)
              user_id (FK) -----> users.id
              category_id (FK) -> categories.id
              title
              description
              priority
              created_at
              updated_at


## 開発環境URL

http://localhost

## 動作環境

Docker version 29.5.3


## 環境構築手順

1. **リポジトリをクローン**

    ```bash
    git clone https://○○○○○○
    ```

2. **.envファイルの準備**

  DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password

3. **Composer依存パッケージのインストール**

 docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer create-project laravel/laravel:^10.0 task-manager-app

4. **Laravel Sailの起動**

    # Laravel Sailをインストール
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer require laravel/sail --dev

# Sailの設定ファイルをパブリッシュ（MySQLを選択）
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    php artisan sail:install --with=mysql

5. **アプリケーションキーの生成**

   sail artisan key:generate

6. **データベースのマイグレーションと初期データ投入**

   sail artisan migrate


7. **フロントエンドのビルド**
./vendor/bin/sail up -d
sail npm install
sail npm install -D tailwindcss@^3.4.0 postcss autoprefixer
sail npx tailwindcss init -p

   
8. **アプリケーションへのアクセス**

    ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○
    ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○ ○○○○○○

## テスト実行

  # 全てのテストを実行
sail test

# 特定のテストファイルを実行
sail test tests/Feature/TaskControllerTest.php

# 特定のテストメソッドを実行
sail test --filter=ユーザーはタスク一覧を取得できる

# ApiTaskTestを実行
sail test tests/Feature/ApiTaskTest.php


## 機能一覧

- User　登録機能・ログイン・ログアウト
- Task 一覧機能（自分ののみ）・詳細機能・登録機能・編集機能(自分ののみ）・削除機能(自分ののみ）
- Category 一覧機能・登録機能・編集機能・削除機能
- 
- 

## APIエンドポイント一覧

一覧取得 GET	/api/tasks
登録	POST	/api/tasks
更新	PUT / PATCH	/api/tasks/〇
削除	DELETE	/api/tasks/〇




| HTTPメソッド | URI | 概要 |
|---|---|---|
| GET | /○○○○○○/○○○○○○/○○○○○○ | ○○○○○○ |
| GET | /○○○○○○/○○○○○○/○○○○○○ | ○○○○○○ |
| GET | /○○○○○○/○○○○○○/○○○○○○ | ○○○○○○ |
| GET | /○○○○○○/○○○○○○/○○○○○○ | ○○○○○○ |
| GET | /○○○○○○/○○○○○○/○○○○○○ | ○○○○○○ |
