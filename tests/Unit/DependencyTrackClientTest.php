<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit;

use Atlas\Connectors\DependencyTrack\DependencyTrackClient;
use Atlas\Connectors\DependencyTrack\Resources\BomResource;
use Atlas\Connectors\DependencyTrack\Resources\ComponentResource;
use Atlas\Connectors\DependencyTrack\Resources\FindingResource;
use Atlas\Connectors\DependencyTrack\Resources\LicenseResource;
use Atlas\Connectors\DependencyTrack\Resources\ProjectResource;
use Atlas\Connectors\DependencyTrack\Resources\SystemResource;
use Atlas\Connectors\DependencyTrack\Resources\VulnerabilityResource;
use GuzzleHttp\Client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DependencyTrackClient::class)]
final class DependencyTrackClientTest extends TestCase
{
    private DependencyTrackClient $client;

    protected function setUp(): void
    {
        $this->client = new DependencyTrackClient('https://example.com', 'api-key');
    }

    public function testHttpClientPropertyHook(): void
    {
        $this->assertInstanceOf(Client::class, $this->client->httpClient);
    }

    public function testBomResourceAccess(): void
    {
        $this->assertInstanceOf(BomResource::class, $this->client->bom());
    }

    public function testComponentsResourceAccess(): void
    {
        $this->assertInstanceOf(ComponentResource::class, $this->client->components());
    }

    public function testFindingsResourceAccess(): void
    {
        $this->assertInstanceOf(FindingResource::class, $this->client->findings());
    }

    public function testLicensesResourceAccess(): void
    {
        $this->assertInstanceOf(LicenseResource::class, $this->client->licenses());
    }

    public function testProjectsResourceAccess(): void
    {
        $this->assertInstanceOf(ProjectResource::class, $this->client->projects());
    }

    public function testSystemResourceAccess(): void
    {
        $this->assertInstanceOf(SystemResource::class, $this->client->system());
    }

    public function testVulnerabilitiesResourceAccess(): void
    {
        $this->assertInstanceOf(VulnerabilityResource::class, $this->client->vulnerabilities());
    }
}
