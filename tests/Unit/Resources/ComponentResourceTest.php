<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Resources;

use Atlas\Connectors\DependencyTrack\Resources\ComponentResource;
use Atlas\Connectors\DependencyTrack\Resources\AbstractResource;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ComponentResource::class)]
#[UsesClass(AbstractResource::class)]
final class ComponentResourceTest extends TestCase
{
    public function testAllReturnsDecodedJson(): void
    {
        $projectUuid = '38640b33-4ba9-4733-bdab-cbfc40c6f8aa';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['name' => 'Component 1']])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ComponentResource($client);
        $result = $resource->all($projectUuid);

        $this->assertSame([['name' => 'Component 1']], $result);
    }

    public function testGetReturnsDecodedJson(): void
    {
        $uuid = '550e8400-e29b-41d4-a716-446655440000';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['uuid' => $uuid, 'name' => 'Component 1'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ComponentResource($client);
        $result = $resource->get($uuid);

        $this->assertSame(['uuid' => $uuid, 'name' => 'Component 1'], $result);
    }

    public function testByHashReturnsDecodedJson(): void
    {
        $hash = '5eb63bbbe01eeed093cb22bb8f5acdc3';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['name' => 'Component 1']])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ComponentResource($client);
        $result = $resource->byHash($hash);

        $this->assertSame([['name' => 'Component 1']], $result);
    }

    public function testIdentityReturnsDecodedJson(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['name' => 'Component 1']])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ComponentResource($client);
        $result = $resource->identity(['purl' => 'pkg:composer/atlas/connector']);

        $this->assertSame([['name' => 'Component 1']], $result);
    }
}
