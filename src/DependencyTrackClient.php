<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack;

use Atlas\Connectors\DependencyTrack\Resources\BomResource;
use Atlas\Connectors\DependencyTrack\Resources\ComponentResource;
use Atlas\Connectors\DependencyTrack\Resources\FindingResource;
use Atlas\Connectors\DependencyTrack\Resources\LicenseResource;
use Atlas\Connectors\DependencyTrack\Resources\ProjectResource;
use Atlas\Connectors\DependencyTrack\Resources\SystemResource;
use Atlas\Connectors\DependencyTrack\Resources\VulnerabilityResource;
use GuzzleHttp\Client;

final class DependencyTrackClient
{
    private readonly Client $client;

    /**
     * DependencyTrackClient constructor.
     *
     * @param string $baseUrl The base URL of the Dependency-Track API
     * @param string $apiKey The API key for authentication
     */
    public function __construct(
        string $baseUrl,
        string $apiKey,
    ) {
        $this->client = new Client([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'headers' => [
                'X-Api-Key' => $apiKey,
                'Accept' => 'application/json',
            ],
        ]);
    }

    public Client $httpClient {
        get => $this->client;
    }

    /**
     * Returns the BOM resource.
     *
     * @return BomResource
     */
    public function bom(): BomResource
    {
        return new BomResource($this->client);
    }

    /**
     * Returns the component resource.
     *
     * @return ComponentResource
     */
    public function components(): ComponentResource
    {
        return new ComponentResource($this->client);
    }

    /**
     * Returns the finding resource.
     *
     * @return FindingResource
     */
    public function findings(): FindingResource
    {
        return new FindingResource($this->client);
    }

    /**
     * Returns the license resource.
     *
     * @return LicenseResource
     */
    public function licenses(): LicenseResource
    {
        return new LicenseResource($this->client);
    }

    /**
     * Returns the project resource.
     *
     * @return ProjectResource
     */
    public function projects(): ProjectResource
    {
        return new ProjectResource($this->client);
    }

    /**
     * Returns the system resource.
     *
     * @return SystemResource
     */
    public function system(): SystemResource
    {
        return new SystemResource($this->client);
    }

    /**
     * Returns the vulnerability resource.
     *
     * @return VulnerabilityResource
     */
    public function vulnerabilities(): VulnerabilityResource
    {
        return new VulnerabilityResource($this->client);
    }
}
