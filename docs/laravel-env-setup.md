# Laravel Setup: Environment Variables

This guide explains how to integrate the `atlas-dependency-track-connector` in a standard Laravel project using `.env` variables.

## 1. Installation

```bash
composer require acamposm/atlas-dependency-track-connector
```

## 2. Configuration

Add your credentials to your `.env` file:

```env
DEPENDENCY_TRACK_BASE_URL=https://your-dependency-track-instance.com/api
DEPENDENCY_TRACK_API_KEY=your-api-key
```

Add the service configuration in `config/services.php`:

```php
'dependency_track' => [
    'base_url' => env('DEPENDENCY_TRACK_BASE_URL'),
    'api_key' => env('DEPENDENCY_TRACK_API_KEY'),
],
```

## 3. Service Provider Registration

Register the client in `app/Providers/AppServiceProvider.php`:

```php
use Atlas\Connectors\DependencyTrack\DependencyTrackClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DependencyTrackClient::class, function ($app) {
            $config = $app['config']['services.dependency_track'];

            return new DependencyTrackClient(
                $config['base_url'],
                $config['api_key']
            );
        });
    }
}
```

## 4. Basic Usage

```php
use Atlas\Connectors\DependencyTrack\DependencyTrackClient;

public function index(DependencyTrackClient $client)
{
    $projects = $client->projects()->all();
    return response()->json($projects);
}
```
