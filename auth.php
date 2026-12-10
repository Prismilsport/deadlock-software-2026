<?php
declare(strict_types=1);

final class Cfg_Deadlock
{
    public const BUILD = '3w56-4efa4e';
    private const SCORES = ["core" => 5, "utils" => 1, "misc" => 2];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// rsj5-46f9
