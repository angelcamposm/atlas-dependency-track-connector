# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- `ProjectResource` with `all()`, `get()`, and `lookup()` methods.
- `BomResource` with `upload()`, `tokenStatus()`, and `export()` methods.
- `ComponentResource` with `all()`, `get()`, `byHash()`, and `identity()` methods.
- `VulnerabilityResource` with `all()`, `get()`, `forComponent()`, and `forProject()` methods.
- `FindingResource` with `all()`, `forProject()`, `analyze()`, and `export()` methods.
- `LicenseResource` with `all()` and `get()` methods.
- `SortOrder` enum for type-safe sorting.
- Comprehensive PHPDoc documentation for all methods.
- Laravel integration tutorials in `docs/`.

### Changed
- `SystemResource::version()` now uses the correct API endpoint.
- Updated `DependencyTrackClient` to expose all new resources.
- `AbstractResource` now automatically normalizes BackedEnum parameters.

### Removed
- `symfony/polyfill-mbstring` (no longer needed).
