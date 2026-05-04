# Laravel Setup: Database-driven Configuration

This guide explains how to store both the **API Host** and **API Key** in your database, allowing for dynamic configuration and secure rotation.

## 1. Installation

```bash
composer require acamposm/atlas-dependency-track-connector
```

## 2. Database Schema

Create a migration to store your connection settings:

```bash
php artisan make:migration create_dependency_track_settings_table
```

```php
public function up(): void
{
    Schema::create('dependency_track_settings', function (Blueprint $table) {
        $table->id();
        $table->string('environment')->unique(); // e.g., 'production', 'staging'
        $table->string('base_url');
        $table->text('api_key'); // Will be stored encrypted
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
```

## 3. Model with Encryption

Use Laravel's **Encrypted Casting** for the API key.

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DependencyTrackSetting extends Model
{
    protected $casts = [
        'api_key' => 'encrypted',
    ];

    protected $fillable = ['environment', 'base_url', 'api_key', 'is_active'];
}
```

## 4. Service Provider Integration

Update your `AppServiceProvider` to resolve the client using database values.

```php
use App\Models\DependencyTrackSetting;
use Atlas\Connectors\DependencyTrack\DependencyTrackClient;

public function register(): void
{
    $this->app->singleton(DependencyTrackClient::class, function ($app) {
        // Fetch the active setting for the current environment
        $setting = DependencyTrackSetting::where('is_active', true)
            ->first();

        if (!$setting) {
            throw new \Exception("Dependency-Track configuration not found in database.");
        }

        return new DependencyTrackClient(
            $setting->base_url,
            $setting->api_key
        );
    });
}
```

## 5. Dynamic Rotation & Multi-Host Management

Because the host is in the database, you can switch between different Dependency-Track instances (e.g., migrating to a new server) by simply updating the `base_url` record.

```php
public function updateConnection(string $newUrl, string $newKey): void
{
    DependencyTrackSetting::updateOrCreate(
        ['environment' => 'production'],
        [
            'base_url' => $newUrl,
            'api_key' => $newKey,
            'is_active' => true
        ]
    );
}
```
