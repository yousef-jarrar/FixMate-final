<?php

namespace App\Services;

use App\Models\VendorProfile;

class JordanAreas
{
    public static function names(): array
    {
        $names = [];
        foreach (config('jordan_areas') as $ar => [$en, $districts]) {
            $names += [$ar => $en] + $districts;
        }

        return $names;
    }

    public static function canonical(string $name): string
    {
        $normalized = VendorProfile::normalizeArea($name);
        foreach (self::names() as $ar => $en) {
            if (VendorProfile::normalizeArea($en) === $normalized) return $ar;
        }

        return $normalized;
    }

    public static function label(string $name): string
    {
        return app()->isLocale('en') ? (self::names()[$name] ?? $name) : $name;
    }
}
