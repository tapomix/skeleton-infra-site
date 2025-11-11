<?php

namespace tools\browser;

use Castor\Attribute\AsTask;

use function Castor\capture;

#[AsTask(description: 'Open app in browser', aliases: ['open', 'browser'])]
function open(string $browser = DEFAULT_BROWSER): void
{
    // launch browser in background and detach from process
    capture(sprintf('%s %s &', $browser, \escapeshellarg('https://' . $_SERVER['SERVER_NAME'])));
}
