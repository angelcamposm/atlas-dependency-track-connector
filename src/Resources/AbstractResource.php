<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Resources;

use Atlas\Connectors\DependencyTrack\Exceptions\ApiException;
use Atlas\Connectors\DependencyTrack\Exceptions\AuthenticationException;
use BackedEnum;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use JsonException;
use Psr\Http\Message\ResponseInterface;

abstract class AbstractResource
{
    /**
     * AbstractResource constructor.
     *
     * @param Client $httpClient The Guzzle HTTP client
     */
    public function __construct(
        protected readonly Client $httpClient,
    ) {
    }

    /**
     * Executes an HTTP request.
     *
     * @param  string                $method   The HTTP method
     * @param  string                $uri      The URI to request
     * @param  array<string, mixed>  $options  The request options
     *
     * @return mixed
     *
     * @throws AuthenticationException
     * @throws ApiException
     * @throws GuzzleException
     * @throws JsonException
     */
    protected function request(string $method, string $uri, array $options = []): mixed
    {
        if (isset($options['query'])) {
            $options['query'] = $this->normalizeParameters($options['query']);
        }

        if (isset($options['json'])) {
            $options['json'] = $this->normalizeParameters($options['json']);
        }

        try {
            $response = $this->httpClient->request($method, $uri, $options);
        } catch (GuzzleException $e) {
            $this->handleRequestException($e);
        }

        return $this->parseResponse($response);
    }

    /**
     * Recursively normalizes parameters, converting enums to their values.
     *
     * @param array<string, mixed> $parameters
     *
     * @return array<string, mixed>
     */
    private function normalizeParameters(array $parameters): array
    {
        foreach ($parameters as $key => $value) {
            if ($value instanceof BackedEnum) {
                $parameters[$key] = $value->value;
            } elseif (is_array($value)) {
                $parameters[$key] = $this->normalizeParameters($value);
            }
        }

        return $parameters;
    }

    /**
     * Handles request exceptions and maps them to custom exceptions.
     *
     * @param  GuzzleException  $e
     *
     * @return never
     *
     * @throws ApiException
     * @throws GuzzleException
     * @throws AuthenticationException
     */
    private function handleRequestException(GuzzleException $e): never
    {
        $response = method_exists($e, 'getResponse') ? $e->getResponse() : null;
        $code = $response?->getStatusCode() ?? 500;

        if ($code === 401) {
            throw new AuthenticationException('Unauthorized', 401, $e);
        }

        throw new ApiException(
            $e->getMessage(),
            $code,
            $response ?? throw $e,
        );
    }

    /**
     * Parses the HTTP response.
     *
     * @param  ResponseInterface  $response
     *
     * @return mixed
     *
     * @throws JsonException
     */
    private function parseResponse(ResponseInterface $response): mixed
    {
        $contentType = $response->getHeaderLine('Content-Type');

        if (str_contains($contentType, 'application/json')) {
            return json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
        }

        return $response->getBody()->getContents();
    }
}
