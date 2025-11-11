<?php

namespace laravel;

use Castor\Attribute\AsRawTokens;
use Castor\Attribute\AsTask;

/** @param string[] $args */
#[AsTask(description: 'Execute a Laravel Artisan command', aliases: ['artisan'])]
function artisan(
    #[AsRawTokens]
    array $args = [],
): void {
    \docker\exec(SERVICE_PHP, \array_merge(['php', 'artisan'], $args));
}
