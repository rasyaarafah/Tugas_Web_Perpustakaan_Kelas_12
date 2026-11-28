<?php

namespace App\Services;

class FineService
{
    public const LATE_PER_DAY = 1000;
    public const DAMAGED      = 25000;
    public const LOST         = 75000;

    public function late(int $days, int $bookCount): int
    {
        return $days * $bookCount * self::LATE_PER_DAY;
    }

    public function damaged(int $count): int
    {
        return $count * self::DAMAGED;
    }

    public function lost(int $count): int
    {
        return $count * self::LOST;
    }
}