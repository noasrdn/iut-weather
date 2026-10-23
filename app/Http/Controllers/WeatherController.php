<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function show(Request $request)
    {
        $city = $request->input('city', 'Paris');
        $apiKey = config('services.openweather.key');

        $response = Http::withoutVerifying()->get("https://api.openweathermap.org/data/2.5/weather", [
            'q' => $city,
            'appid' => $apiKey,
            'units' => 'metric',
            'lang' => 'en', 
        ]);

        if ($response->successful()) {
            $weather = $response->json();
            return view('weather', compact('weather', 'city'));
        }

//error
        dd($response->json(), $response->status());
    }
}