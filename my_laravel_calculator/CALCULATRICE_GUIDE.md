# Laravel Calculator: Beginner Study Guide

This guide explains the calculator in this Laravel project, what each file does, and where to start reading the code.

## Open the calculator

The main calculator page is:

[http://127.0.0.1:8001/calculatrice](http://127.0.0.1:8001/calculatrice)

It displays the result of `10 + 20`, which is `30`. Port `8000` was already being used by another Laravel project, so this project was started on port `8001`.

To start it in PowerShell:

```powershell
Set-Location "C:\Apache24\htdocs\box\box10\my-laravel-app"
php artisan serve --port=8001
```

Keep the terminal open while using the app. Press `Ctrl+C` to stop the server. If port `8001` is also in use, choose another port, for example `8002`, and use that port in the browser URL.

## Start studying here

Follow the main calculator in this order:

1. [routes/web.php](routes/web.php): connects the URL `/calculatrice` to the controller.
2. [CalculatriceController.php](app/Http/Controllers/CalculatriceController.php): coordinates the calculation and chooses the view.
3. [CalculatriceService.php](app/Services/CalculatriceService.php): performs the addition.
4. [calculatrice.blade.php](resources/views/calculatrice.blade.php): displays the result as HTML.
5. [ExampleTest.php](tests/Feature/ExampleTest.php): checks that the routes return the expected page and result.

Read `bootstrap/app.php` and `RouteServiceProvider.php` after this flow. They explain how Laravel starts and loads the route file, but you do not need to change them to understand the calculation.

## Main request flow

```mermaid
flowchart TD
    Browser[Browser sends GET /calculatrice] --> Entry[public/index.php]
    Entry --> Bootstrap[bootstrap/app.php]
    Bootstrap --> Provider[RouteServiceProvider]
    Provider --> Routes[routes/web.php]
    Routes --> Controller[CalculatriceController::index]
    Controller --> Service[CalculatriceService::additionner]
    Service --> Controller
    Controller --> View[calculatrice.blade.php]
    View --> Response[HTML response: La somme est 30]
```

```mermaid
sequenceDiagram
    actor User as Browser user
    participant Route as routes/web.php
    participant Controller as CalculatriceController
    participant Service as CalculatriceService
    participant View as calculatrice.blade.php

    User->>Route: GET /calculatrice
    Route->>Controller: index()
    Controller->>Service: additionner(10, 20)
    Service-->>Controller: 30
    Controller->>View: view with somme = 30
    View-->>User: HTML displays "La somme est : 30"
```

## Main calculator source

### 1. Route: `routes/web.php`

Laravel matches the requested URL to a route. The route for `/calculatrice` calls `CalculatriceController::index()`. This is the only calculator route in the app.

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatriceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/calculatrice', [CalculatriceController::class, 'index']);
```

`Route::get` registers a page that responds to an HTTP GET request. The array `[CalculatriceController::class, 'index']` means: call the `index` method on this controller when `/calculatrice` is requested.

The home route returns [welcome.blade.php](resources/views/welcome.blade.php):

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
</head>
<body>
    <h1>Bienvenue</h1>
    <p><a href="{{ url('/calculatrice') }}">Ouvrir la calculatrice</a></p>
</body>
</html>
```

### 2. Controller: `app/Http/Controllers/CalculatriceController.php`

The controller asks the service to add two numbers, then returns the Blade view with the result.

```php
<?php

namespace App\Http\Controllers;

use App\Services\CalculatriceService;

class CalculatriceController extends Controller
{
    public function index()
    {
        $calculatrice = new CalculatriceService();

        $somme = $calculatrice->additionner(10, 20);

        return view('calculatrice', compact('somme'));
    }
}
```

`compact('somme')` creates data for the view, equivalent to `['somme' => $somme]`. The view can then use `$somme`.

### 3. Service: `app/Services/CalculatriceService.php`

The service contains the addition logic so the controller does not need to implement the arithmetic itself.

```php
<?php

namespace App\Services;

class CalculatriceService
{
    public function additionner($a, $b)
    {
        return $a + $b;
    }
}
```

### 4. View: `resources/views/calculatrice.blade.php`

Laravel Blade views are HTML files. The `{{ $somme }}` expression prints the value passed by the controller and escapes it for HTML output.

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
</head>
<body>
    <h1>Ma calculatrice</h1>
    <p>La somme est : {{ $somme }}</p>
</body>
</html>
```

## How Laravel loads the route file

This project uses Laravel 10. The web routes are loaded by [RouteServiceProvider.php](app/Providers/RouteServiceProvider.php), while [bootstrap/app.php](bootstrap/app.php) creates the Laravel application and binds its HTTP, console, and exception-handling classes. This is why the Laravel 11 `Application::configure()` example does not belong in this project's Laravel 10 bootstrap.

Current source for `bootstrap/app.php`:

```php
<?php

use Illuminate\Foundation\Application;

$app = new Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

return $app;
```

The relevant Laravel 10 route-loading code is:

```php
$this->routes(function () {
    Route::middleware('api')
        ->prefix('api')
        ->group(base_path('routes/api.php'));

    Route::middleware('web')
        ->group(base_path('routes/web.php'));
});
```

## Tests

This one feature test requests `/calculatrice` and checks that the page is successful and displays the expected sum.

Path: [tests/Feature/ExampleTest.php](tests/Feature/ExampleTest.php)

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_calculatrice_displays_sum(): void
    {
        $this->get('/calculatrice')
            ->assertOk()
            ->assertSee('La somme est : 30');
    }
}
```

Run the tests from PowerShell in the project directory:

```powershell
php artisan test --filter=calculatrice_displays_sum
```

The main calculator test checks that `/calculatrice` responds successfully and that its HTML contains `La somme est : 30`.

## Beginner practice

1. Change `10` and `20` in `CalculatriceController::index()` and reload `/calculatrice`.
2. Add a `soustraire($a, $b)` method to `CalculatriceService`, call it from the controller, and display the result in the view.
3. Update the test in `ExampleTest.php` to check the new result.
4. Trace how the controller passes `$somme` to the Blade view.

Try to make one small change at a time, then refresh the page or run the focused test.
