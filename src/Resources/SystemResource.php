<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Resources;

use GuzzleHttp\Exception\GuzzleException;
use JsonException;

final class SystemResource extends AbstractResource
{
    /**
     * Returns application version information.
     *
     * @return mixed
     *
     * @throws GuzzleException
     * @throws JsonException
     */
    public function version(): mixed
    {
        return $this->request('GET', 'version');
    }
}
