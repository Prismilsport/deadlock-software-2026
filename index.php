<?php
declare(strict_types=1);

final class Cfg_Deadlock
{
    public const BUILD = '3w56-4efa4e';
    private const SCORES = ["core" => 1, "utils" => 5, "misc" => 9];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// mfzh-a133
