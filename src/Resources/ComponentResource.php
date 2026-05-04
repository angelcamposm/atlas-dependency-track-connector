<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Resources;

use Atlas\Connectors\DependencyTrack\Enums\SortOrder;

final class ComponentResource extends AbstractResource
{
    /**
     * Returns a list of all components for a given project.
     *
     * @param string $projectUuid The UUID of the project to retrieve components for
     * @param array{
     *     pageNumber?: int,
     *     pageSize?: int,
     *     offset?: int,
     *     limit?: int,
     *     sortName?: string,
     *     sortOrder?: SortOrder|'asc'|'desc',
     *     onlyOutdated?: bool,
     *     onlyDirect?: bool,
     * } $parameters
     *
     * @return mixed
     */
    public function all(string $projectUuid, array $parameters = []): mixed
    {
        return $this->request('GET', "v1/component/project/{$projectUuid}", [
            'query' => $parameters,
        ]);
    }

    /**
     * Returns a specific component.
     *
     * @param string $uuid The UUID of the component to retrieve
     * @param bool $includeRepositoryMetaData Optionally includes third-party metadata about the component
     *
     * @return mixed
     */
    public function get(string $uuid, bool $includeRepositoryMetaData = false): mixed
    {
        return $this->request('GET', "v1/component/{$uuid}", [
            'query' => [
                'includeRepositoryMetaData' => $includeRepositoryMetaData,
            ],
        ]);
    }

    /**
     * Returns a list of components that have the specified hash value.
     *
     * @param string $hash The MD5, SHA-1, SHA-256, etc. hash of the component
     *
     * @return mixed
     */
    public function byHash(string $hash): mixed
    {
        return $this->request('GET', "v1/component/hash/{$hash}");
    }

    /**
     * Returns a list of components that have the specified component identity.
     *
     * @param array{
     *     group?: string,
     *     name?: string,
     *     version?: string,
     *     purl?: string,
     *     cpe?: string,
     *     swidTagId?: string,
     *     project?: string,
     * } $parameters
     *
     * @return mixed
     */
    public function identity(array $parameters = []): mixed
    {
        return $this->request('GET', 'v1/component/identity', [
            'query' => $parameters,
        ]);
    }
}
