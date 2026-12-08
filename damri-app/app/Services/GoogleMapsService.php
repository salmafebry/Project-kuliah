<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleMapsService
{
    private $apiKey;
    private $baseUrl = 'https://maps.googleapis.com/maps/api';

    public function __construct()
    {
        $this->apiKey = config('services.google.maps_api_key') ?? env('GOOGLE_MAPS_API_KEY');
    }

    /**
     * Geocode address ke koordinat
     */
    public function geocodeAddress($address, $city = 'Bandung')
    {
        $fullAddress = $address . ', ' . $city . ', Indonesia';
        
        $response = Http::get($this->baseUrl . '/geocode/json', [
            'address' => $fullAddress,
            'key' => $this->apiKey,
        ]);

        if ($response->successful() && $response['status'] === 'OK') {
            $location = $response['results'][0]['geometry']['location'];
            return [
                'latitude' => $location['lat'],
                'longitude' => $location['lng'],
                'formatted_address' => $response['results'][0]['formatted_address'],
            ];
        }

        return null;
    }

    /**
     * Hitung distance & duration antara dua koordinat
     */
    public function getDistanceAndDuration($originLat, $originLng, $destinationLat, $destinationLng)
    {
        $response = Http::get($this->baseUrl . '/distancematrix/json', [
            'origins' => $originLat . ',' . $originLng,
            'destinations' => $destinationLat . ',' . $destinationLng,
            'mode' => 'driving',
            'key' => $this->apiKey,
        ]);

        if ($response->successful() && $response['status'] === 'OK') {
            $element = $response['rows'][0]['elements'][0];
            
            if ($element['status'] === 'OK') {
                return [
                    'distance' => [
                        'text' => $element['distance']['text'],
                        'value' => $element['distance']['value'], // dalam meter
                        'km' => round($element['distance']['value'] / 1000, 2),
                    ],
                    'duration' => [
                        'text' => $element['duration']['text'],
                        'value' => $element['duration']['value'], // dalam detik
                        'minutes' => round($element['duration']['value'] / 60),
                    ],
                ];
            }
        }

        return null;
    }

    /**
     * Get directions antara dua koordinat (untuk rute)
     */
    public function getDirections($originLat, $originLng, $destinationLat, $destinationLng)
    {
        $response = Http::get($this->baseUrl . '/directions/json', [
            'origin' => $originLat . ',' . $originLng,
            'destination' => $destinationLat . ',' . $destinationLng,
            'mode' => 'driving',
            'key' => $this->apiKey,
        ]);

        if ($response->successful() && $response['status'] === 'OK') {
            $route = $response['routes'][0];
            
            return [
                'polyline' => $route['overview_polyline']['points'],
                'legs' => $route['legs'],
                'distance' => $route['legs'][0]['distance'],
                'duration' => $route['legs'][0]['duration'],
                'steps' => $route['legs'][0]['steps'],
            ];
        }

        return null;
    }

    /**
     * Autocomplete untuk location search
     */
    public function placeAutocomplete($input)
    {
        $response = Http::get($this->baseUrl . '/place/autocomplete/json', [
            'input' => $input,
            'components' => 'country:id',
            'key' => $this->apiKey,
        ]);

        if ($response->successful() && $response['status'] === 'OK') {
            return $response['predictions'];
        }

        return [];
    }

    /**
     * Get details dari place
     */
    public function getPlaceDetails($placeId)
    {
        $response = Http::get($this->baseUrl . '/place/details/json', [
            'place_id' => $placeId,
            'fields' => 'geometry,formatted_address,name',
            'key' => $this->apiKey,
        ]);

        if ($response->successful() && $response['status'] === 'OK') {
            $result = $response['result'];
            return [
                'latitude' => $result['geometry']['location']['lat'],
                'longitude' => $result['geometry']['location']['lng'],
                'address' => $result['formatted_address'],
                'name' => $result['name'] ?? '',
            ];
        }

        return null;
    }
}
