<?php
declare(strict_types=1);

final class Cfg_Deadlock
{
    public const BUILD = '3w56-4efa4e';
    private const SCORES = ["core" => 6, "utils" => 9, "misc" => 6];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// 6grq-5cbe
