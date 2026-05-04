<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Resources;

use Atlas\Connectors\DependencyTrack\Resources\FindingResource;
use Atlas\Connectors\DependencyTrack\Resources\AbstractResource;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(FindingResource::class)]
#[UsesClass(AbstractResource::class)]
final class FindingResourceTest extends TestCase
{
    public function testAllReturnsDecodedJson(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['component' => ['name' => 'Comp 1']]])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new FindingResource($client);
        $result = $resource->all();

        $this->assertSame([['component' => ['name' => 'Comp 1']]], $result);
    }

    public function testForProjectReturnsDecodedJson(): void
    {
        $projectUuid = '550e8400-e29b-41d4-a716-446655440000';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['component' => ['name' => 'Comp 1']]])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new FindingResource($client);
        $result = $resource->forProject($projectUuid);

        $this->assertSame([['component' => ['name' => 'Comp 1']]], $result);
    }

    public function testAnalyzeReturnsEmptyResponse(): void
    {
        $projectUuid = '550e8400-e29b-41d4-a716-446655440000';
        $mock = new MockHandler([
            new Response(200),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new FindingResource($client);
        $result = $resource->analyze($projectUuid);

        $this->assertSame('', $result);
    }

    public function testExportReturnsDecodedJson(): void
    {
        $projectUuid = '550e8400-e29b-41d4-a716-446655440000';
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['finding' => []]])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new FindingResource($client);
        $result = $resource->export($projectUuid);

        $this->assertSame([['finding' => []]], $result);
    }
}
