<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class OpenWeatherService
{
    private const BASE_URL = 'https://api.openweathermap.org';

    /**
     * Get the coordinates of a city (/geo/1.0/direct).
     *Returns null when the city is unknown.*/

    public function coordinates(string $city): ?array
    {
        $places = $this->client()
            ->get('/geo/1.0/direct', [
                'q' => $city,
                'limit' => 1,
            ])
            ->throw()
            ->json();

        if (empty($places)) {
            return null;
        }

        $place = $places[0];

        return [
            'name' => $place['name'],
            'country' => $place['country'],
            'state' => $place['state'] ?? null,
            'lat' => $place['lat'],
            'lon' => $place['lon'],
        ];
    }

    /*Get the current weather for coordinates.*/
    public function currentWeather(float $lat, float $lon): array
    {
        return $this->client()
            ->get('/data/2.5/weather', [
                'lat' => $lat,
                'lon' => $lon,
                'units' => 'metric',
                'lang' => 'en',
            ])
            ->throw()
            ->json();
    }

    /* Get the 5 days / 3 hour forecast for coordinates. */
     
    public function forecast(float $lat, float $lon): array
    {
        return $this->client()
            ->get('/data/2.5/forecast', [
                'lat' => $lat,
                'lon' => $lon,
                'units' => 'metric',
                'lang' => 'en',
            ])
            ->throw()
            ->json();
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl(self::BASE_URL)
            ->withoutVerifying()
            ->withQueryParameters(['appid' => config('services.openweather.key')])
            ->timeout(10);
    }
}
