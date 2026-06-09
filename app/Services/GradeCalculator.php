<?php

namespace App\Services;

class GradeCalculator
{
    public static function final(?float $cc1, ?float $cc2, ?float $exam): ?float
    {
        if ($cc1 === null || $cc2 === null || $exam === null) {
            return null;
        }

        return round((($cc1 + $cc2) / 2) * 0.4 + $exam * 0.6, 2);
    }
}
