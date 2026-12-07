<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weather - {{ $city }}</title>

</head>
<body>
    <h1>Current Weather</h1>

    <!-- City Search Input -->
    <form method="GET" action="{{ route('weather.show') }}">
        <input
            type="text"
            name="city"
            value="{{ $city ?? '' }}"
            placeholder="Enter a city name..."
            required
        >
        <button type="submit">Search</button>
    </form>

    @isset($error)
        <p style="color: red;">{{ $error }}</p>
    @endisset

    @isset($place)
        <p>
            {{ $place['name'] }}@if($place['state']), {{ $place['state'] }}@endif, {{ $place['country'] }}
            (lat: {{ $place['lat'] }}, lon: {{ $place['lon'] }})
        </p>
    @endisset

    @if(isset($weather) && isset($weather['main']))
        <div>
            <h2>{{ $place['name'] ?? $weather['name'] ?? $city }}</h2>

            <div>
                {{ round($weather['main']['temp']) }}°C
            </div>

            <p>
                {{ $weather['weather'][0]['description'] ?? '' }}
            </p>

            <div>
                <p>Feels like: {{ round($weather['main']['feels_like']) }}°C</p>
                <p>Humidity: {{ $weather['main']['humidity'] }}%</p>
            </div>
        </div>
    @endif

    @if(isset($forecast) && ! empty($forecast['list']))
        <h2>Forecast (5 days / 3 hours)</h2>

        <p>
            <a href="{{ route('weather.export', ['city' => $place['name']]) }}">Download forecast (.csv)</a>
        </p>

        <table border="1" cellpadding="4">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Temperature</th>
                    <th>Description</th>
                    <th>Humidity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($forecast['list'] as $item)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::createFromTimestampUTC($item['dt'] + ($forecast['city']['timezone'] ?? 0))->format('D d/m H:i') }}</td>
                        <td>{{ round($item['main']['temp']) }}°C</td>
                        <td>{{ $item['weather'][0]['description'] ?? '' }}</td>
                        <td>{{ $item['main']['humidity'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
