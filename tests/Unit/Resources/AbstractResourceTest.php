<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Resources;

use Atlas\Connectors\DependencyTrack\Exceptions\ApiException;
use Atlas\Connectors\DependencyTrack\Exceptions\AuthenticationException;
use Atlas\Connectors\DependencyTrack\Resources\AbstractResource;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

final class TestResource extends AbstractResource
{
    public function testRequest(string $method, string $uri): mixed
    {
        return $this->request($method, $uri);
    }
}

#[CoversClass(AbstractResource::class)]
final class AbstractResourceTest extends TestCase
{
    private function createResource(MockHandler $mock): TestResource
    {
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        return new TestResource($client);
    }

    public function testRequestThrowsAuthenticationExceptionOn401(): void
    {
        $mock = new MockHandler([
            new Response(401),
        ]);

        $resource = $this->createResource($mock);

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Unauthorized');
        $this->expectExceptionCode(401);

        $resource->testRequest('GET', '/test');
    }

    public function testRequestThrowsApiExceptionOnOtherErrors(): void
    {
        $mock = new MockHandler([
            new Response(404, [], 'Not Found'),
        ]);

        $resource = $this->createResource($mock);

        try {
            $resource->testRequest('GET', '/test');
            $this->fail('Expected ApiException was not thrown.');
        } catch (ApiException $e) {
            $this->assertSame(404, $e->getCode());
            $this->assertSame('Not Found', $e->getResponse()->getBody()->getContents());
        }
    }
}
