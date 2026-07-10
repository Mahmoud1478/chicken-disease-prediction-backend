<?php

declare(strict_types=1);

namespace App\Services\Locations;

use Exception;

class LocationService
{
    public const EARTH_RADIUS_KM = 6371.01; // Earth's radius in kilometers

    /**
     * @return array{minLat: float, minLon: float, maxLat: float, maxLon: float}
     *
     * @throws Exception
     */
    public static function boundingBoxKM(float $latitude, float $longitude, float $distance): array
    {
        $latLimits = [deg2rad(-90), deg2rad(90)];
        $lonLimits = [deg2rad(-180), deg2rad(180)];
        $radLat = deg2rad($latitude);
        $radLon = deg2rad($longitude);

        throw_if($radLat < $latLimits[0] || $radLat > $latLimits[1]
          || $radLon < $lonLimits[0] || $radLon > $lonLimits[1], Exception::class, 'Invalid Argument');

        // Angular distance in radians on a great circle,
        $angular = $distance / self::EARTH_RADIUS_KM;

        $minLat = $radLat - $angular;
        $maxLat = $radLat + $angular;

        if ($minLat > $latLimits[0] && $maxLat < $latLimits[1]) {
            $deltaLon = asin(sin($angular) / cos($radLat));
            $minLon = $radLon - $deltaLon;

            if ($minLon < $lonLimits[0]) {
                $minLon += 2 * M_PI;
            }

            $maxLon = $radLon + $deltaLon;

            if ($maxLon > $lonLimits[1]) {
                $maxLon -= 2 * M_PI;
            }
        } else {
            // A pole is contained within the distance.
            $minLat = max($minLat, $latLimits[0]);
            $maxLat = min($maxLat, $latLimits[1]);
            $minLon = $lonLimits[0];
            $maxLon = $lonLimits[1];
        }

        return [
            'minLat' => rad2deg($minLat),
            'minLon' => rad2deg($minLon),
            'maxLat' => rad2deg($maxLat),
            'maxLon' => rad2deg($maxLon),
        ];
    }
}
