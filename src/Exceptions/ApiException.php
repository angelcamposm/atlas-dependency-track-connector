<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Exceptions;

use Psr\Http\Message\ResponseInterface;
use RuntimeException;

final class ApiException extends RuntimeException implements DependencyTrackException
{
    /**
     * ApiException constructor.
     *
     * @param string $message
     * @param int $code
     * @param ResponseInterface $response
     */
    public function __construct(
        string $message,
        int $code,
        private readonly ResponseInterface $response,
    ) {
        parent::__construct($message, $code);
    }

    /**
     * Returns the HTTP response associated with the exception.
     *
     * @return ResponseInterface
     */
    public function getResponse(): ResponseInterface
    {
        return $this->response;
    }
}
