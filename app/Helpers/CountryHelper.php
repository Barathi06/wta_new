<?php

namespace App\Helpers;

class CountryHelper
{
    public static function getCountries()
    {
        $json = file_get_contents(base_path('vendor/mledoze/countries/dist/countries.json'));
        $countries = json_decode($json, true);

        return collect($countries)->mapWithKeys(function ($country) {
            $common_name = $country['name']['common'];
            $official_name = $country['name']['official'];

            $dial_code = isset($country['idd']['root']) && isset($country['idd']['suffixes'][0])
                ? $country['idd']['root'] . $country['idd']['suffixes'][0]
                : null;

            return [
                $common_name => $official_name . ($dial_code ? ' (' . $dial_code . ')' : ''),
            ];
        });
    }

    public static function getCountryTimezones()
    {
        $json = file_get_contents(base_path('vendor/mledoze/countries/dist/countries.json'));
        $countries = json_decode($json, true);

        $timezones = [];

        foreach ($countries as $country) {
            $common_name = $country['name']['common'];

            if (!empty($country['timezones'])) {
                foreach ($country['timezones'] as $tz) {
                    try {
                        $dt = new \DateTime('now', new \DateTimeZone($tz));
                        $offset = $dt->format('P'); // Example: +05:30

                        // Here, directly map country => [timezones...]
                        $timezones[$common_name][] = $tz;
                    } catch (\Exception $e) {
                        continue; // Skip invalid
                    }
                }
            }
        }

        return $timezones;
    }
}
