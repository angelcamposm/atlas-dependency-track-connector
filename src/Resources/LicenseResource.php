<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Resources;

use Atlas\Connectors\DependencyTrack\Enums\SortOrder;

final class LicenseResource extends AbstractResource
{
    /**
     * Returns a list of all licenses.
     *
     * @param array{
     *     pageNumber?: int,
     *     pageSize?: int,
     *     offset?: int,
     *     limit?: int,
     *     sortName?: string,
     *     sortOrder?: SortOrder|'asc'|'desc',
     * } $parameters
     *
     * @return mixed
     */
    public function all(array $parameters = []): mixed
    {
        return $this->request('GET', 'v1/license', [
            'query' => $parameters,
        ]);
    }

    /**
     * Returns a specific license.
     *
     * @param string $licenseId The SPDX license ID of the license to retrieve
     *
     * @return mixed
     */
    public function get(string $licenseId): mixed
    {
        return $this->request('GET', "v1/license/{$licenseId}");
    }
}
