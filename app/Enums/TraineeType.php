<?php

namespace App\Enums;

enum TraineeType: string
{
    case Employee = 'employee';
    case Citizen = 'citizen';

    public function label(): string
    {
        return match ($this) {
            self::Employee => 'موظف',
            self::Citizen => 'مواطن',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
