<?php

namespace App\Http\Controllers;

use App\Exports\ForecastExport;
use App\Services\OpenWeatherService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class WeatherController extends Controller
{
    /*Display the current weather and the forecast of a city.*/
    public function show(Request $request, OpenWeatherService $openWeather)
    {
        $city = $request->input('city', 'Dijon');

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

    /*Download the forecast of a city as a CSV file.*/
    
    public function export(Request $request, OpenWeatherService $openWeather)
    {
        $validated = $request->validate([
            'city' => ['required', 'string', 'max:255'],
        ]);

        try {
            $place = $openWeather->coordinates($validated['city']);

            if ($place === null) {
                return redirect()
                    ->route('weather.show', ['city' => $validated['city']]);
            }

            $forecast = $openWeather->forecast($place['lat'], $place['lon']);
        } catch (RequestException) {
            return redirect()
                ->route('weather.show', ['city' => $validated['city']]);
        }

        $fileName = 'forecast-'.Str::slug($place['name']).'-'.now()->format('Y-m-d').'.csv';

        return Excel::download(new ForecastExport($forecast), $fileName, ExcelFormat::CSV);
    }
}
