# Run the Calculator in PowerShell

This project uses Laravel 10 and PHP 8.1 or later.

## 1. Open the project folder

Open PowerShell and run:

```powershell
Set-Location "C:\Apache24\htdocs\box\box10\my-laravel-app"
```

## 2. Check PHP and Composer

```powershell
php -v
composer --version
```

If PowerShell says a command is not recognized, install PHP or Composer and add it to your Windows `PATH`.

## 3. Install dependencies if needed

The project already includes `vendor`. If it is missing, install the Composer dependencies:

```powershell
composer install
```

## 4. Create the local environment file if needed

This project currently has no `.env` file. Create one from the example and generate the Laravel application key:

```powershell
if (-not (Test-Path .\.env)) {
    Copy-Item .\.env.example .\.env
    php artisan key:generate
}
```

If `.env` already exists, do not overwrite it. If its `APP_KEY` value is empty, run `php artisan key:generate` once.

## 5. Start Laravel

```powershell
php artisan serve
```

Leave this PowerShell window open while using the app. Laravel prints the local URL, normally:

```text
http://127.0.0.1:8000
```

Open the main calculator directly at:

```text
http://127.0.0.1:8000/calculatrice
```

The controller adds 10 and 20, and the page displays the result, 30. The home page at `/` shows links to the calculator routes. Press `Ctrl+C` in PowerShell to stop the server.

## 6. Run the calculator tests (optional)

In another PowerShell window, navigate to the project folder and run:

```powershell
php artisan test --filter=ExampleTest
```

## Laravel bootstrap note

`composer.json` requires Laravel `^10.10`, so do not replace `bootstrap/app.php` with the supplied Laravel 11 `Application::configure()` example. The adapted Laravel 10 file uses `new Application(...)` and binds the HTTP kernel, console kernel, and exception handler. Laravel 10 loads `routes/web.php` through `app/Providers/RouteServiceProvider.php`; middleware and exception handling are configured in `app/Http/Kernel.php` and `app/Exceptions/Handler.php`. The supplied `withExceptions()` / `shouldRenderJsonWhen()` callback is not part of this installed Laravel 10 API and is not needed to run the calculator.

The requested routes are in `routes/web.php`: `/` displays the `welcome` view, and `/calculatrice` calls `CalculatriceController::index()`. Other existing calculator routes are kept as well.
