<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function show(Request $request, OpenWeatherService $openWeather)
    {
        $city = $request->input('city', 'Paris');

        try {
            $place = $openWeather->coordinates($city);

            if ($place === null) {
                return view('weather', [
                    'city' => $city,
                    'error' => "City \"{$city}\" not found.",
                ]);
            }

            $weather = $openWeather->currentWeather($place['lat'], $place['lon']);
            $forecast = $openWeather->forecast($place['lat'], $place['lon']);
        } catch (RequestException) {
            return view('weather', [
                'city' => $city,
                'error' => 'Unable to reach the weather service, please try again later.',
            ]);
        }

        return view('weather', compact('city', 'place', 'weather', 'forecast'));
    }
}
