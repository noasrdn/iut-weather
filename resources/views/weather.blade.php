<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weather - {{ $city }}</title>
</head>
<body>
    <h1>Current Weather</h1>
    
    <!-- City Search Form -->
    <form method="GET" action="{{ route('weather.show') }}">
        <input 
            type="text" 
            name="city" 
            value="{{ $city ?? '' }}" 
            placeholder="Enter a city..." 
            required
        >
        <button type="submit">Search</button>
    </form>

    @if(isset($weather) && isset($weather['main']))
        <div>
            <h2>{{ $weather['name'] ?? $city }}</h2>
            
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
</body>
</html>