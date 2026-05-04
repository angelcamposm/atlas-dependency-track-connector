<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Resources;

use Atlas\Connectors\DependencyTrack\Resources\SystemResource;
use Atlas\Connectors\DependencyTrack\Resources\AbstractResource;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SystemResource::class)]
#[UsesClass(AbstractResource::class)]
final class SystemResourceTest extends TestCase
{
    public function testVersionReturnsDecodedJson(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['version' => '4.10.0'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new SystemResource($client);
        $result = $resource->version();

        $this->assertSame(['version' => '4.10.0'], $result);
    }

    public function testVersionReturnsRawBodyWhenNotJson(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'text/plain'], '4.10.0'),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $resource = new SystemResource($client);
        $result = $resource->version();

        $this->assertSame('4.10.0', $result);
    }
}
