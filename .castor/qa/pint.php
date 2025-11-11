<?php

namespace qa\pint;

use Castor\Attribute\AsOption;
use Castor\Attribute\AsTask;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Process\Process;

use function Castor\fs;
use function Castor\io;
use function qa\buildLocalPath;
use function qa\isLaravelProject;

#[AsTask(description: 'Run Pint', aliases: ['pint'])]
function analyze(
    #[AsOption(shortcut: 'f', description: 'Really fix issues', mode: InputOption::VALUE_NEGATABLE)]
    bool $fix = false,
): ?Process
{
    $binary = 'vendor/bin/pint';

    if (!fs()->exists(buildLocalPath($binary))) {
        if (isLaravelProject()) {
            io()->warning('Binary pint not found');
        }

        return null;
    }

    $cmd = [$binary, 'app/'];
    if (!$fix) {
        $cmd = \array_merge($cmd, ['--test', '-v']);
    }

    io()->title('Running Pint' . ($fix ? '' : ' (**dry-run**)'));

    return \docker\exec(SERVICE_PHP, $cmd);
}
