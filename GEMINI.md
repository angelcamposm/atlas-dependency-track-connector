# Project Instructions: Atlas Dependency Track Connector

This document defines the foundational mandates, architectural patterns, and development workflows for the `atlas-dependency-track-connector` project.

## Technical Standards

- **PHP Version**: 8.5+ (Utilizing modern features like Property Hooks and Enums).
- **Strict Typing**: Every PHP file MUST start with `declare(strict_types=1);`.
- **Static Analysis**: PHPStan MUST pass at Level 9.
- **Testing**: 100% test coverage is expected using PHPUnit 11+.
- **Coding Style**: Adhere to PSR-12 and existing project conventions (final classes, readonly properties).

## Architectural Patterns

### Resource-based Architecture
The client is organized into specialized resource classes located in `src/Resources/`.
- All resources MUST extend `Atlas\Connectors\DependencyTrack\Resources\AbstractResource`.
- The `DependencyTrackClient` serves as the entry point and provides factory methods for these resources.

### Request Handling
- Use the `request()` method from `AbstractResource` for all API calls.
- `AbstractResource` automatically handles:
    - Normalization of `BackedEnum` parameters in `query` and `json` options.
    - Decodification of JSON responses.
    - Mapping of HTTP errors to custom exceptions.

### Error Handling
- **`AuthenticationException`**: Thrown on 401 Unauthorized errors.
- **`ApiException`**: Thrown for other non-2xx responses.
- All exceptions MUST implement `Atlas\Connectors\DependencyTrack\Exceptions\DependencyTrackException`.

## Development Workflow

### Adding a New Resource
1.  Check the OpenAPI schema (`resources/dependency-track.oas.json`) for the relevant tags and endpoints.
2.  Create a new resource class in `src/Resources/`.
3.  Implement methods with comprehensive PHPDoc, specifying parameter arrays and return types.
4.  Add a factory method to `src/DependencyTrackClient.php`.
5.  Create a corresponding test class in `tests/Unit/Resources/` (using the `Atlas\Connectors\DependencyTrack\Tests\Unit\Resources` namespace).

### Verification
Before finalizing any change, you MUST:
1.  Run the full test suite: `composer test`.
2.  Run static analysis: `composer phpstan`.
3.  Ensure all methods have complete PHPDoc documentation.

## Documentation
- Keep the `README.md` updated with high-level features and quick-start examples.
- Laravel-specific documentation should be maintained in the `docs/` folder.
- Maintain the `CHANGELOG.md` following the [Keep a Changelog](https://keepachangelog.com/en/1.0.0/) format.
