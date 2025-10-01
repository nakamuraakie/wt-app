# Dockerビルド
git clone git@github.com:nakamuraakie/wt-app.git
docker-compose up -d -build

#Laravel環境構築
docker-compose exec php bash
composer install
.env.exampleファイルから.envを作成して環境変数を変更
php artisan key:generate
php artisan migrate
php artisan db:seed

使用技術
PHP	8.1.33
Laravel	8.83.8
MySQL	9.3.0 (macOS, Homebrew)

URL
環境開発 : http://localhost/register/step1
phpMyAdmin : http://http://localhost:8080
