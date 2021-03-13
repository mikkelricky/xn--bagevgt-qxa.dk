<?php

namespace App\Misc;

class DecimalHelper
{
    public function getFixed(?string $value): ?string
    {
        return null === $value ? null : number_format($value, 6, '.', null);
    }
}
