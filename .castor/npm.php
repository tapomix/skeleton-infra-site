<?php

namespace npm;

use Castor\Attribute\AsRawTokens;
use Castor\Attribute\AsTask;

/** @param string[] $args */
#[AsTask(description: 'Execute Npm command', aliases: ['npm'])]
function execute(
    #[AsRawTokens]
    array $args = [],
): void {
    \docker\exec(SERVICE_NODE, \array_merge(['npm'], $args));
}
