<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Resources;

final class FindingResource extends AbstractResource
{
    /**
     * Returns a list of all findings.
     *
     * @param array{
     *     showInactive?: bool,
     *     showSuppressed?: bool,
     *     severity?: string,
     *     analysisStatus?: string,
     *     vendorResponse?: string,
     *     publishDateFrom?: string,
     *     publishDateTo?: string,
     *     attributedOnDateFrom?: string,
     *     attributedOnDateTo?: string,
     *     textSearchField?: string,
     *     textSearchInput?: string,
     *     cvssv2From?: string,
     *     cvssv2To?: string,
     *     cvssv3From?: string,
     *     cvssv3To?: string,
     * } $parameters
     *
     * @return mixed
     */
    public function all(array $parameters = []): mixed
    {
        return $this->request('GET', 'v1/finding', [
            'query' => $parameters,
        ]);
    }

    /**
     * Returns a list of all findings for a given project.
     *
     * @param string $projectUuid The UUID of the project to retrieve findings for
     * @param bool $suppressed Optionally includes suppressed findings
     *
     * @return mixed
     */
    public function forProject(string $projectUuid, bool $suppressed = false): mixed
    {
        return $this->request('GET', "v1/finding/project/{$projectUuid}", [
            'query' => [
                'suppressed' => $suppressed,
            ],
        ]);
    }

    /**
     * Triggers an analysis of a project's findings.
     *
     * @param string $projectUuid The UUID of the project to analyze
     *
     * @return mixed
     */
    public function analyze(string $projectUuid): mixed
    {
        return $this->request('POST', "v1/finding/project/{$projectUuid}/analyze");
    }

    /**
     * Returns a list of all findings for a given project in FPF format.
     *
     * @param string $projectUuid The UUID of the project to retrieve findings for
     *
     * @return mixed
     */
    public function export(string $projectUuid): mixed
    {
        return $this->request('GET', "v1/finding/project/{$projectUuid}/export");
    }
}
