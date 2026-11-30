<?php

declare(strict_types=1);

class C5R4Text
{
    public static function length(string $value): int
    {
        $count = preg_match_all('/./us', $value, $matches);
        return $count === false ? strlen($value) : $count;
    }
}
