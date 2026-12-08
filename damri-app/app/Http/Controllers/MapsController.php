<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Services\GoogleMapsService;
use Illuminate\Http\Request;

class MapsController extends Controller
{
    protected $mapsService;

    public function __construct(GoogleMapsService $mapsService)
    {
        $this->mapsService = $mapsService;
    }

    /**
     * Get jarak dan waktu antar lokasi
     */
    public function getDistanceAndDuration(Request $request)
    {
        $request->validate([
            'from_id' => 'required|exists:lokasis,id',
            'to_id' => 'required|exists:lokasis,id',
        ]);

        $from = Lokasi::findOrFail($request->from_id);
        $to = Lokasi::findOrFail($request->to_id);

        $result = $this->mapsService->getDistanceAndDuration(
            $from->latitude,
            $from->longitude,
            $to->latitude,
            $to->longitude
        );

        if (!$result) {
            return response()->json(['error' => 'Tidak dapat menghitung jarak'], 400);
        }

        return response()->json([
            'from' => $from->nama_jalan,
            'to' => $to->nama_jalan,
            'distance' => $result['distance'],
            'duration' => $result['duration'],
        ]);
    }

    /**
     * Get directions antara dua lokasi
     */
    public function getDirections(Request $request)
    {
        $request->validate([
            'from_id' => 'required|exists:lokasis,id',
            'to_id' => 'required|exists:lokasis,id',
        ]);

        $from = Lokasi::findOrFail($request->from_id);
        $to = Lokasi::findOrFail($request->to_id);

        $result = $this->mapsService->getDirections(
            $from->latitude,
            $from->longitude,
            $to->latitude,
            $to->longitude
        );

        if (!$result) {
            return response()->json(['error' => 'Tidak dapat mendapatkan rute'], 400);
        }

        return response()->json([
            'from' => [
                'name' => $from->nama_jalan,
                'lat' => $from->latitude,
                'lng' => $from->longitude,
            ],
            'to' => [
                'name' => $to->nama_jalan,
                'lat' => $to->latitude,
                'lng' => $to->longitude,
            ],
            'polyline' => $result['polyline'],
            'distance' => $result['distance'],
            'duration' => $result['duration'],
            'steps' => $result['steps'],
        ]);
    }

    /**
     * Get semua lokasi untuk ditampilkan di peta
     */
    public function getAllLocations(Request $request)
    {
        $lokasis = Lokasi::where('status', 'Aktif')->get();

        return response()->json([
            'locations' => $lokasis->map(function ($lokasi) {
                return [
                    'id' => $lokasi->id,
                    'name' => $lokasi->nama_jalan,
                    'area' => $lokasi->area,
                    'title' => $lokasi->titik_lokasi,
                    'latitude' => $lokasi->latitude,
                    'longitude' => $lokasi->longitude,
                ];
            }),
        ]);
    }

    /**
     * Get lokasi terdekat dari koordinat
     */
    public function getNearestLocations(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'numeric|min:1|max:50', // dalam km
        ]);

        $radius = $request->radius ?? 5;
        $latitude = $request->latitude;
        $longitude = $request->longitude;

        // Formula Haversine untuk menghitung jarak
        $lokasis = Lokasi::where('status', 'Aktif')
            ->selectRaw(
                "*,
                (6371 * acos(
                    cos(radians($latitude)) * cos(radians(latitude)) *
                    cos(radians(longitude) - radians($longitude)) +
                    sin(radians($latitude)) * sin(radians(latitude))
                )) AS distance"
            )
            ->having('distance', '<', $radius)
            ->orderBy('distance')
            ->get();

        return response()->json([
            'center' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'radius' => $radius,
            'locations' => $lokasis->map(function ($lokasi) {
                return [
                    'id' => $lokasi->id,
                    'name' => $lokasi->nama_jalan,
                    'area' => $lokasi->area,
                    'title' => $lokasi->titik_lokasi,
                    'latitude' => $lokasi->latitude,
                    'longitude' => $lokasi->longitude,
                    'distance' => round($lokasi->distance, 2),
                ];
            }),
        ]);
    }
}
