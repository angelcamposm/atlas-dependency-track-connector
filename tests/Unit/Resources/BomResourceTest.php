<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Resources;

use Atlas\Connectors\DependencyTrack\Resources\BomResource;
use Atlas\Connectors\DependencyTrack\Resources\AbstractResource;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BomResource::class)]
#[UsesClass(AbstractResource::class)]
final class BomResourceTest extends TestCase
{
    public function testUploadReturnsToken(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['token' => '550e8400-e29b-41d4-a716-446655440000'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new BomResource($client);
        $result = $resource->upload([
            'bom' => 'base64-encoded-bom',
            'project' => '38640b33-4ba9-4733-bdab-cbfc40c6f8aa',
        ]);

        $this->assertSame(['token' => '550e8400-e29b-41d4-a716-446655440000'], $result);
    }

    public function testTokenStatusReturnsProcessingStatus(): void
    {
        $token = '550e8400-e29b-41d4-a716-446655440000';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['processing' => true])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new BomResource($client);
        $result = $resource->tokenStatus($token);

        $this->assertSame(['processing' => true], $result);
    }

    public function testExportReturnsCycloneDx(): void
    {
        $uuid = '38640b33-4ba9-4733-bdab-cbfc40c6f8aa';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/vnd.cyclonedx+json'], '{"bomFormat": "CycloneDX"}'),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new BomResource($client);
        $result = $resource->export($uuid);

        $this->assertSame('{"bomFormat": "CycloneDX"}', $result);
    }
}
