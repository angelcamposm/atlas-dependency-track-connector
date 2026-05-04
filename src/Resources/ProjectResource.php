<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Resources;

use Atlas\Connectors\DependencyTrack\Enums\SortOrder;

final class ProjectResource extends AbstractResource
{
    /**
     * Returns a list of all projects.
     *
     * @param array{
     *     pageNumber?: int,
     *     pageSize?: int,
     *     offset?: int,
     *     limit?: int,
     *     sortName?: string,
     *     sortOrder?: SortOrder|'asc'|'desc',
     *     name?: string,
     *     excludeInactive?: bool,
     *     onlyRoot?: bool,
     *     notAssignedToTeamWithUuid?: string,
     * } $parameters
     *
     * @return mixed
     */
    public function all(array $parameters = []): mixed
    {
        return $this->request('GET', 'v1/project', [
            'query' => $parameters,
        ]);
    }

    /**
     * Returns a specific project.
     *
     * @param string $uuid The UUID of the project to retrieve
     *
     * @return mixed
     */
    public function get(string $uuid): mixed
    {
        return $this->request('GET', "v1/project/{$uuid}");
    }

    /**
     * Returns a specific project.
     *
     * @param string $name The name of the project to retrieve
     * @param string $version The version of the project to retrieve
     *
     * @return mixed
     */
    public function lookup(string $name, string $version): mixed
    {
        return $this->request('GET', 'v1/project/lookup', [
            'query' => [
                'name' => $name,
                'version' => $version,
            ],
        ]);
    }
}
