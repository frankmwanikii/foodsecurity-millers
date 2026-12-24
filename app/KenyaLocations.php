<?php

namespace App;

class KenyaLocations
{
    /**
     * @return list<string>
     */
    public static function counties(): array
    {
        return array_keys(self::all());
    }

    /**
     * @return array<string, array<string, list<string>>>
     */
    public static function all(): array
    {
        /** @var array<string, array<string, list<string>>> $locations */
        $locations = config('kenya_locations');

        return $locations;
    }

    /**
     * @return array{constituency: string, ward: string}|null
     */
    public static function find(string $county, string $value): ?array
    {
        $locations = self::all();

        if (! isset($locations[$county]) || ! str_contains($value, '|')) {
            return null;
        }

        [$constituency, $ward] = explode('|', $value, 2);

        if (! in_array($ward, $locations[$county][$constituency] ?? [], true)) {
            return null;
        }

        return [
            'constituency' => $constituency,
            'ward' => $ward,
        ];
    }

    public static function value(string $constituency, string $ward): string
    {
        return $constituency.'|'.$ward;
    }
}
