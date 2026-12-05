<?php

namespace App\Enums;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';

    public function label(): string
    {
        return match ($this) {
            self::Male => 'ذكر',
            self::Female => 'أنثى',
        };
    }

    /**
     * Egyptian national IDs are 14 digits; the 13th digit (second to last)
     * determines gender: odd = male, even = female.
     */
    public static function fromNationalId(?string $nationalId): ?self
    {
        $nationalId = trim((string) $nationalId);

        if (! preg_match('/^[0-9]{14}$/', $nationalId)) {
            return null;
        }

        return ((int) $nationalId[12]) % 2 === 1 ? self::Male : self::Female;
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
