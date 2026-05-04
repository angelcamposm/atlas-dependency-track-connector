<?php

declare(strict_types=1);

namespace Atlas\Connectors\DependencyTrack\Exceptions;

use RuntimeException;

final class AuthenticationException extends RuntimeException implements DependencyTrackException
{
}
