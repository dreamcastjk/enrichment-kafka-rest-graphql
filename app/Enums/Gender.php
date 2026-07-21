<?php

declare(strict_types=1);

namespace App\Enums;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';

    public static function getList(bool $asArray = false): array
    {
        $list = [self::Male, self::Female];

         return $asArray ? $list : array_map(static fn (self $sex) => $sex->value, $list);
    }
}
