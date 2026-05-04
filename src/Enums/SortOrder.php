<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Enums;

enum SortOrder: string
{
    case ASCENDING = 'asc';
    case DESCENDING = 'desc';
}
