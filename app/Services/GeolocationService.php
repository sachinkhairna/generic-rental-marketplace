<?php

namespace App\Services;

use Illuminate\Http\Request;

class GeolocationService
{
    public const SESSION_LAT = 'customer_geo_lat';
    public const SESSION_LNG = 'customer_geo_lng';
    public const SESSION_RADIUS = 'customer_geo_radius';

    /**
     * Resolve customer latitude, longitude, and radius from query params or session.
     *
     * @return array{lat: ?float, lng: ?float, radius: ?float, active: bool}
     */
    public function resolve(Request $request): array
    {
        $lat = $request->has('lat') ? $this->parseCoordinate($request->input('lat'), -90, 90) : null;
        $lng = $request->has('lng') ? $this->parseCoordinate($request->input('lng'), -180, 180) : null;

        if ($lat !== null && $lng !== null) {
            $radius = $this->parseRadius($request->input('radius'));
            $this->storeInSession($lat, $lng, $radius);

            return [
                'lat' => $lat,
                'lng' => $lng,
                'radius' => $radius,
                'active' => true,
            ];
        }

        $sessionLat = $this->parseCoordinate(session(self::SESSION_LAT), -90, 90);
        $sessionLng = $this->parseCoordinate(session(self::SESSION_LNG), -180, 180);

        if ($sessionLat !== null && $sessionLng !== null) {
            $radius = $request->has('radius')
                ? $this->parseRadius($request->input('radius'))
                : $this->parseRadius(session(self::SESSION_RADIUS));

            if ($request->has('radius')) {
                session([self::SESSION_RADIUS => $radius]);
            }

            return [
                'lat' => $sessionLat,
                'lng' => $sessionLng,
                'radius' => $radius,
                'active' => true,
            ];
        }

        return [
            'lat' => null,
            'lng' => null,
            'radius' => null,
            'active' => false,
        ];
    }

    public function storeInSession(float $lat, float $lng, ?float $radius = null): void
    {
        session([
            self::SESSION_LAT => round($lat, 7),
            self::SESSION_LNG => round($lng, 7),
            self::SESSION_RADIUS => $radius,
        ]);
    }

    public function clearSession(): void
    {
        session()->forget([self::SESSION_LAT, self::SESSION_LNG, self::SESSION_RADIUS]);
    }

    protected function parseCoordinate($value, float $min, float $max): ?float
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return null;
        }

        $num = (float) $value;
        if ($num < $min || $num > $max) {
            return null;
        }

        return $num;
    }

    protected function parseRadius($value): ?float
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return null;
        }

        $r = (float) $value;
        if ($r <= 0 || $r > 500) {
            return null;
        }

        return $r;
    }
}
