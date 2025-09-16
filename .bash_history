php artisan make:middleware QueryModeMiddleware
composer install
php artisan make:middleware QueryModeMiddleware
'query.mode' => \App\Http\Middleware\QueryModeMiddleware::class,
php artisan make:contoller LabController
php artisan make:controller LabController
# Цей файл знаходиться у вашій локальній системі
# Замініть 'your_editor' на назву вашого редактора, наприклад 'code' для VS Code
VS Code app/Http/Controllers/LabController.php
php artisan key:generate
php artisan migrate
sudo docker compose -f docker-compose.local.yml down
php artisan migrate
sudo docker compose -f docker-compose.local.yml down
php artisan migrate
php artisan migrate
php artisan migrate
