<?php

namespace tools;

use Castor\Attribute\AsTask;

use function Castor\io;

#[AsTask(description: 'Generate a random password', aliases: ['password'])]
function password(int $length = 16): void
{
    $lowercase = range('a', 'z');
    $uppercase = range('A', 'Z');
    $numbers = range('0', '9');
    $special = str_split('!@#$%&*-_+=?');

    $allCharacters = array_merge($lowercase, $uppercase, $numbers, $special);
    $allLength = count($allCharacters);

    // ensure minimum length
    $length = max(12, $length);

    // generate password ensuring at least one character from each category
    $password = '';
    $password .= $lowercase[random_int(0, count($lowercase) - 1)];
    $password .= $uppercase[random_int(0, count($uppercase) - 1)];
    $password .= $numbers[random_int(0, count($numbers) - 1)];
    $password .= $special[random_int(0, count($special) - 1)];

    // fill the rest randomly using random_bytes for more entropy
    for ($i = 4; $i < $length; $i++) {
        $randomIndex = ord(random_bytes(1)) % $allLength;
        $password .= $allCharacters[$randomIndex];
    }

    $password = str_shuffle($password);

    io()->text('Copy+Paste your new password : ' . $password);
}
