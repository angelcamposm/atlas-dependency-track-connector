<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Resources;

use Atlas\Connectors\DependencyTrack\Resources\LicenseResource;
use Atlas\Connectors\DependencyTrack\Resources\AbstractResource;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(LicenseResource::class)]
#[UsesClass(AbstractResource::class)]
final class LicenseResourceTest extends TestCase
{
    public function testAllReturnsDecodedJson(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['licenseId' => 'MIT']])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new LicenseResource($client);
        $result = $resource->all();

        $this->assertSame([['licenseId' => 'MIT']], $result);
    }

    public function testGetReturnsDecodedJson(): void
    {
        $licenseId = 'MIT';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['licenseId' => $licenseId, 'name' => 'MIT License'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new LicenseResource($client);
        $result = $resource->get($licenseId);

        $this->assertSame(['licenseId' => $licenseId, 'name' => 'MIT License'], $result);
    }
}
