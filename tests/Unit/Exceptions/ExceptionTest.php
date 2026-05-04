<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Tests\Unit\Exceptions;

use Atlas\Connectors\DependencyTrack\Exceptions\ApiException;
use Atlas\Connectors\DependencyTrack\Exceptions\AuthenticationException;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ApiException::class)]
final class ApiExceptionTest extends TestCase
{
    public function testGetResponse(): void
    {
        $response = new Response(500, [], 'Internal Server Error');
        $exception = new ApiException('Error', 500, $response);

        $this->assertSame($response, $exception->getResponse());
        $this->assertSame(500, $exception->getCode());
        $this->assertSame('Error', $exception->getMessage());
    }
}

#[CoversClass(AuthenticationException::class)]
final class AuthenticationExceptionTest extends TestCase
{
    public function testException(): void
    {
        $exception = new AuthenticationException('Unauthorized', 401);

        $this->assertSame('Unauthorized', $exception->getMessage());
        $this->assertSame(401, $exception->getCode());
    }
}
