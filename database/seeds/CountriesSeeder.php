<?php

use Illuminate\Database\Seeder;
use App\Country;

class CountriesSeeder extends Seeder
{
    public function run()
    {
        $countries = [
            ['name' => 'India', 'code' => 'IN'],
            ['name' => 'United States', 'code' => 'US'],
            ['name' => 'United Kingdom', 'code' => 'GB'],
            ['name' => 'United Arab Emirates', 'code' => 'AE'],
            ['name' => 'Saudi Arabia', 'code' => 'SA'],
            ['name' => 'Germany', 'code' => 'DE'],
            ['name' => 'France', 'code' => 'FR'],
            ['name' => 'Australia', 'code' => 'AU'],
            ['name' => 'Canada', 'code' => 'CA'],
            ['name' => 'Singapore', 'code' => 'SG'],
            ['name' => 'China', 'code' => 'CN'],
            ['name' => 'Japan', 'code' => 'JP'],
            ['name' => 'South Korea', 'code' => 'KR'],
            ['name' => 'Brazil', 'code' => 'BR'],
            ['name' => 'South Africa', 'code' => 'ZA'],
            ['name' => 'Nigeria', 'code' => 'NG'],
            ['name' => 'Kenya', 'code' => 'KE'],
            ['name' => 'Egypt', 'code' => 'EG'],
            ['name' => 'Turkey', 'code' => 'TR'],
            ['name' => 'Malaysia', 'code' => 'MY'],
            ['name' => 'Indonesia', 'code' => 'ID'],
            ['name' => 'Thailand', 'code' => 'TH'],
            ['name' => 'Bangladesh', 'code' => 'BD'],
            ['name' => 'Pakistan', 'code' => 'PK'],
            ['name' => 'Sri Lanka', 'code' => 'LK'],
            ['name' => 'Nepal', 'code' => 'NP'],
            ['name' => 'Qatar', 'code' => 'QA'],
            ['name' => 'Kuwait', 'code' => 'KW'],
            ['name' => 'Oman', 'code' => 'OM'],
            ['name' => 'Bahrain', 'code' => 'BH'],
            ['name' => 'Netherlands', 'code' => 'NL'],
            ['name' => 'Italy', 'code' => 'IT'],
            ['name' => 'Spain', 'code' => 'ES'],
            ['name' => 'Russia', 'code' => 'RU'],
            ['name' => 'Mexico', 'code' => 'MX'],
            ['name' => 'Argentina', 'code' => 'AR'],
            ['name' => 'New Zealand', 'code' => 'NZ'],
            ['name' => 'Switzerland', 'code' => 'CH'],
            ['name' => 'Sweden', 'code' => 'SE'],
            ['name' => 'Norway', 'code' => 'NO'],
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate(
                ['name' => $country['name']],
                ['code' => $country['code'], 'is_active' => true]
            );
        }
    }
}
