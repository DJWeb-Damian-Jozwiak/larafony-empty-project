# CLAUDE.md

This file provides guidance to Claude Code when working with this Larafony application.

## Project Overview

This is a **Larafony** application - a modern PHP 8.6 framework combining Laravel's developer experience with Symfony's robustness and PSR standards.

**Key principles:**
- PSR-first (PSR-7, PSR-11, PSR-15, PSR-3, PSR-14)
- Attribute-based configuration (no YAML/XML)
- PHP 8.6 features (property hooks, pipe operator, asymmetric visibility)
- Minimal dependencies

## Project Structure

```
├── bin/larafony           # CLI entry point
├── bootstrap/
│   ├── app.php            # Web application bootstrap
│   └── console.php        # Console application bootstrap
├── config/                # Configuration files
├── database/
│   ├── factories/         # Model factories
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── public/index.php       # Web entry point
├── resources/views/blade/ # Blade templates
├── src/
│   ├── Controllers/       # HTTP controllers
│   ├── Models/            # Eloquent-like models (when using DB)
│   ├── Middleware/        # HTTP middleware
│   └── View/Components/   # Blade components
└── storage/
    ├── cache/             # Compiled views
    └── logs/              # Application logs
```

## Development Commands

```bash
composer serve              # Start PHP built-in server at localhost:8000
php bin/larafony            # Run CLI commands
php bin/larafony migrate    # Run database migrations
php bin/larafony seed       # Run database seeders
```

## Creating Controllers

Controllers go in `src/Controllers/` and must extend `Controller`:

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use Larafony\Framework\Routing\Advanced\Attributes\Route;
use Larafony\Framework\Web\Controller;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class ExampleController extends Controller
{
    #[Route('/example', 'GET')]
    public function index(ServerRequestInterface $request): ResponseInterface
    {
        return $this->render('example', [
            'title' => 'Example Page',
            'items' => ['one', 'two', 'three'],
        ]);
    }

    #[Route('/example/<id:\d+>', 'GET')]
    public function show(int $id): ResponseInterface
    {
        return $this->json(['id' => $id]);
    }

    #[Route('/example', 'POST')]
    public function store(ServerRequestInterface $request): ResponseInterface
    {
        $data = $request->getParsedBody();
        // Process data...
        return $this->redirect('/example');
    }
}
```

**Available controller methods:**
- `$this->render('view', $data)` - Render Blade template
- `$this->json($data)` - Return JSON response
- `$this->redirect('/path')` - Redirect to URL

## Creating Blade Views

Views go in `resources/views/blade/`. Use the Layout component for consistent structure:

```blade
{{-- resources/views/blade/example.blade.php --}}
<x-layout title="Example Page">
    <h1>{{ $title }}</h1>

    @if(count($items) > 0)
        <ul>
            @foreach($items as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    @else
        <p>No items found.</p>
    @endif
</x-layout>
```

**Available directives:** `@if`, `@else`, `@elseif`, `@endif`, `@foreach`, `@endforeach`, `@for`, `@endfor`, `@while`, `@endwhile`, `@switch`, `@case`, `@break`, `@default`, `@endswitch`, `@isset`, `@empty`, `@auth`, `@guest`, `@include`, `@extends`, `@section`, `@yield`

## Creating Blade Components

### 1. Create Component Class

```php
<?php
// src/View/Components/Alert.php

declare(strict_types=1);

namespace App\View\Components;

use Larafony\Framework\View\Component;

class Alert extends Component
{
    public function __construct(
        public readonly string $type = 'info',
        public readonly string $message = '',
    ) {
    }

    protected function getView(): string
    {
        return 'components.Alert';
    }
}
```

### 2. Create Component Template

```blade
{{-- resources/views/blade/components/Alert.blade.php --}}
<div class="alert alert-{{ $type }}">
    {{ $message }}
    {!! $slot !!}
</div>
```

### 3. Use Component

```blade
<x-alert type="success" message="Operation completed!" />

<x-alert type="warning">
    <strong>Warning:</strong> This action cannot be undone.
</x-alert>
```

## Enabling Database Support

### 1. Uncomment DatabaseServiceProvider

In `bootstrap/app.php`:
```php
$app->withServiceProviders([
    // ... other providers
    DatabaseServiceProvider::class,  // Uncomment this line
]);
```

In `bootstrap/console.php`:
```php
$app->withServiceProviders([
    // ... other providers
    DatabaseServiceProvider::class,  // Uncomment this line
]);
```

### 2. Configure Environment

Copy `.env.example` to `.env` and configure:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

## Creating Models

Models go in `src/Models/` and extend the base Model class:

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Larafony\Framework\Database\ORM\Attributes\BelongsTo;
use Larafony\Framework\Database\ORM\Attributes\HasMany;
use Larafony\Framework\Database\ORM\Model;

class Post extends Model
{

    public ?string $title {
        get => $this->title ?? null;
        set {
            $this->title = $value;
            $this->markPropertyAsChanged('title');
        }
    }
    // BelongsTo relationship
    #[BelongsTo(related: User::class, foreign_key: 'user_id')]
    public ?User $author {
        get => $this->relations->getRelation('author');
    }

    // HasMany relationship
    #[HasMany(related: Comment::class, foreign_key: 'post_id')]
    public array $comments {
        get => $this->relations->getRelation('comments');
        set {
            $relation =$this->relations->getRelationInstance('comments');
            $relation->attach(array_map(fn(Comment $comment) => $comment->id);
            return $value;
        }
    }
    
   #[CastUsing(ClockFactory::parse(...))]
    public Clock $created_at {
        get => $this->created_at;
        set {
            $this->created_at = $value;
            $this->markPropertyAsChanged('created_at');
        }
    }
}
```

**Using models:**
```php
// Create
$post = new Post()->fill(['title' => 'Hello', 'content' => 'World'])->save();


// Query
$posts = Post::query()
    ->where('user_id', '=', 1)
    ->orderBy('created_at', \SortDirection::Descending)
    ->get();

// With relationships
$post = Post::with(['author', 'comments'])->find(1);
```

## Creating Middleware

Middleware goes in `src/Middleware/`:

```php
<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ExampleMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        // Before request handling
        $request = $request->withAttribute('example', 'value');

        // Handle request
        $response = $handler->handle($request);

        // After request handling
        return $response->withHeader('X-Example', 'header');
    }
}
```

**Register middleware** by adding to the route attribute or global middleware stack.

## Creating DTOs (Data Transfer Objects)

DTOs provide type-safe request validation:

```php
<?php

declare(strict_types=1);

namespace App\DTOs;

use Larafony\Framework\Validation\Attributes\IsValidated;
use Larafony\Framework\Validation\Attributes\Required;
use Larafony\Framework\Validation\Attributes\Email;
use Larafony\Framework\Validation\Attributes\MinLength;

class CreateUserDto
{
    #[IsValidated]
    #[Required]
    #[MinLength(3)]
    public string $name;

    #[IsValidated]
    #[Required]
    #[Email]
    public string $email;

    #[IsValidated]
    #[Required]
    #[MinLength(8)]
    public string $password;
}
```

**Use in controller:**
```php
#[Route('/users', 'POST')]
public function store(CreateUserDto $dto): ResponseInterface
{
    // $dto is automatically validated
    $user = new User();
    $user->fill([
        'name' => $dto->name,
        'email' => $dto->email,
        'password' => password_hash($dto->password, PASSWORD_DEFAULT),
    ]);
    $user->save();

    return $this->redirect('/users');
}
```

## Creating Console Commands

Commands go in `src/Console/Commands/`:

```php
<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Larafony\Framework\Console\Attributes\AsCommand;
use Larafony\Framework\Console\Attributes\CommandArgument;use Larafony\Framework\Console\Command;

#[AsCommand(name: 'app:example', description: 'An example command')]
class ExampleCommand extends Command
{
    #[CommandArgument(name: 'User name')]
    public string $name;
    
    public function handle(): int
    {
        $this->info('Hello from example command!');

        $this->success("Hello, {$this->name}!");

        return self::SUCCESS;
    }
}
```

**Run command:**
```bash
php bin/larafony app:example
```

## Creating Migrations

Migrations go in `database/migrations/`:

```php
<?php

declare(strict_types=1);

use Larafony\Framework\Database\Migrations\Migration;
use Larafony\Framework\Database\Schema\Blueprint;
use Larafony\Framework\Database\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable(true);
            $table->timestamps();
        }) |> Schema::execute(...);
    }

    public function down(): void
    {
        Schema::dropIfExists('posts') |> Schema::execute(...);
    }
};
```

**Run migrations:**
```bash
php bin/larafony migrate
```

## PHP 8.6 Features Used

### Property Hooks
```php
public string $fullName {
    get => $this->firstName . ' ' . $this->lastName;
}
```

### Asymmetric Visibility
```php
public protected(set) string $name;
```

### Attributes
```php
#[Route('/path', 'GET')]
#[BelongsTo(related: User::class)]
```

## Important Notes

- Always use `declare(strict_types=1);` in PHP files
- Controllers must return `ResponseInterface`
- Follow PSR-12 coding standards
- Use attributes for routing, not configuration files
- Blade views use `.blade.php` extension
- Run `composer serve` for development, not production
- Inertia.js is available for frontend development via $this->inertia() in controllers

## Troubleshooting

**Views not updating?**
Clear the cache: `rm -rf storage/cache/blade/*`

**Routes not found?**
Ensure controller is in `src/Controllers/` and has proper namespace `App\Controllers`

**Database connection failed?**
Check `.env` file exists and has correct credentials
