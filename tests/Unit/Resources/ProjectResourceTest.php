<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Resources;

use Atlas\Connectors\DependencyTrack\Enums\SortOrder;
use Atlas\Connectors\DependencyTrack\Resources\ProjectResource;
use Atlas\Connectors\DependencyTrack\Resources\AbstractResource;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ProjectResource::class)]
#[UsesClass(AbstractResource::class)]
final class ProjectResourceTest extends TestCase
{
    public function testAllReturnsDecodedJson(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['name' => 'Project 1']])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ProjectResource($client);
        $result = $resource->all();

        $this->assertSame([['name' => 'Project 1']], $result);
    }

    public function testAllWithSortOrderEnum(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['name' => 'Project 1']])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ProjectResource($client);
        $result = $resource->all([
            'sortOrder' => SortOrder::ASCENDING,
        ]);

        $this->assertSame([['name' => 'Project 1']], $result);
        $this->assertSame('sortOrder=asc', $mock->getLastRequest()->getUri()->getQuery());
    }

    public function testGetReturnsDecodedJson(): void
    {
        $uuid = '550e8400-e29b-41d4-a716-446655440000';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['uuid' => $uuid, 'name' => 'Project 1'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ProjectResource($client);
        $result = $resource->get($uuid);

        $this->assertSame(['uuid' => $uuid, 'name' => 'Project 1'], $result);
    }

    public function testLookupReturnsDecodedJson(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['name' => 'Project 1', 'version' => '1.0.0'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new ProjectResource($client);
        $result = $resource->lookup('Project 1', '1.0.0');

        $this->assertSame(['name' => 'Project 1', 'version' => '1.0.0'], $result);
    }
}
