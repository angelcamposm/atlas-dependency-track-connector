# Atlas Dependency Track Connector

A robust, modern PHP API client for OWASP Dependency Track.

## Features

- **Modern PHP**: Built for PHP 8.5+ using features like Property Hooks and Enums.
- **Resource-based**: Clean API surface using organized resources (`Projects`, `BOM`, `Vulnerabilities`, etc.).
- **Type-safe**: Comprehensive type hints and PHPDoc for excellent IDE support.
- **Battle-tested**: 100% test coverage with PHPUnit.
- **Clean Code**: Static analysis with PHPStan at the highest level.

## Installation

```bash
composer require acamposm/atlas-dependency-track-connector
```

## Quick Start

```php
use Atlas\Connectors\DependencyTrack\DependencyTrackClient;
use Atlas\Connectors\DependencyTrack\Enums\SortOrder;

$client = new DependencyTrackClient('https://dtrack.example.com/api', 'your-api-key');

// Get all projects sorted by name
$projects = $client->projects()->all([
    'sortName' => 'name',
    'sortOrder' => SortOrder::ASCENDING,
]);

// Upload a BOM
$client->bom()->upload([
    'project' => '38640b33-4ba9-4733-bdab-cbfc40c6f8aa',
    'bom' => base64_encode($cycloneDxContent),
]);
```

## Laravel Integration

For Laravel users, we provide specialized setup guides:

- [Standard Setup (.env)](docs/laravel-env-setup.md)
- [Advanced Database-driven Setup](docs/laravel-db-setup.md)

## Testing

```bash
vendor/bin/phpunit
```

## Static Analysis

```bash
vendor/bin/phpstan analyze
```

## License

This project is licensed under the MIT License - see the [LICENSE.md](LICENSE.md) file for details.

