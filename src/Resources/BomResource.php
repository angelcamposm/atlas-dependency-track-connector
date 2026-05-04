<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Resources;

final class BomResource extends AbstractResource
{
    /**
     * Upload a supported bill of material format document (Base64 encoded).
     *
     * @param array{
     *     bom: string,
     *     project?: string,
     *     projectName?: string,
     *     projectVersion?: string,
     *     autoCreate?: bool,
     *     parentUUID?: string,
     *     parentName?: string,
     *     parentVersion?: string,
     *     isLatest?: bool,
     * } $data
     *
     * @return mixed
     */
    public function upload(array $data): mixed
    {
        return $this->request('PUT', 'v1/bom', [
            'json' => $data,
        ]);
    }

    /**
     * Determines if there are any tasks associated with the token that are being processed.
     *
     * @param string $token The UUID of the token to query
     *
     * @return mixed
     */
    public function tokenStatus(string $token): mixed
    {
        return $this->request('GET', "v1/bom/token/{$token}");
    }

    /**
     * Returns dependency metadata for a project in CycloneDX format.
     *
     * @param string $uuid The UUID of the project to export
     * @param array{
     *     format?: string,
     *     variant?: 'inventory'|'withVulnerabilities',
     *     download?: bool,
     *     version?: string,
     * } $parameters
     *
     * @return mixed
     */
    public function export(string $uuid, array $parameters = []): mixed
    {
        return $this->request('GET', "v1/bom/cyclonedx/project/{$uuid}", [
            'query' => $parameters,
        ]);
    }
}
