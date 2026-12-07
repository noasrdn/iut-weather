<?php

namespace App\Exports;

use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ForecastExport implements FromArray, WithHeadings
{
    /**
     * @param  array  $forecast  Raw response of the OpenWeather /data/2.5/forecast API.
     */
    public function __construct(private array $forecast) {}

    public function headings(): array
    {
        return ['Date', 'Temperature (°C)', 'Feels like (°C)', 'Min (°C)', 'Max (°C)', 'Humidity (%)', 'Description'];
    }

    public function array(): array
    {
        $timezoneOffset = $this->forecast['city']['timezone'] ?? 0;

        return array_map(fn (array $item) => [
            Carbon::createFromTimestampUTC($item['dt'] + $timezoneOffset)->format('Y-m-d H:i'),
            round($item['main']['temp'], 1),
            round($item['main']['feels_like'], 1),
            round($item['main']['temp_min'], 1),
            round($item['main']['temp_max'], 1),
            $item['main']['humidity'],
            $item['weather'][0]['description'] ?? '',
        ], $this->forecast['list'] ?? []);
    }
}
