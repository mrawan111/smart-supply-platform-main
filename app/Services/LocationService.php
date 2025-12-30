<?php

namespace App\Services;

use Illuminate\Support\Collection;

class LocationService
{
    /**
     * Calculate distance between two coordinates using Haversine formula
     * 
     * @param float $lat1 Latitude of point 1
     * @param float $lon1 Longitude of point 1
     * @param float $lat2 Latitude of point 2
     * @param float $lon2 Longitude of point 2
     * @param string $unit Unit of measurement (K=kilometers, M=miles, N=nautical miles)
     * @return float Distance
     */
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2, $unit = 'K')
    {
        if (($lat1 == $lat2) && ($lon1 == $lon2)) {
            return 0;
        }

        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + 
                cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;

        switch(strtoupper($unit)) {
            case 'K': // Kilometers
                return round($miles * 1.609344, 2);
            case 'N': // Nautical miles
                return round($miles * 0.8684, 2);
            case 'M': // Miles
            default:
                return round($miles, 2);
        }
    }

    /**
     * Sort collection by distance from a point
     * 
     * @param Collection $items Collection with latitude and longitude
     * @param float $fromLat Origin latitude
     * @param float $fromLon Origin longitude
     * @param string $latField Field name for latitude
     * @param string $lonField Field name for longitude
     * @return Collection
     */
    public static function sortByDistance(
        Collection $items, 
        $fromLat, 
        $fromLon, 
        $latField = 'latitude', 
        $lonField = 'longitude'
    ) {
        return $items->map(function ($item) use ($fromLat, $fromLon, $latField, $lonField) {
            if (isset($item->$latField) && isset($item->$lonField)) {
                $item->calculated_distance = self::calculateDistance(
                    $fromLat,
                    $fromLon,
                    $item->$latField,
                    $item->$lonField
                );
            } else {
                $item->calculated_distance = null;
            }
            return $item;
        })->sortBy('calculated_distance');
    }

    /**
     * Filter items within a specific radius
     * 
     * @param Collection $items
     * @param float $fromLat
     * @param float $fromLon
     * @param float $maxDistance Maximum distance in kilometers
     * @param string $latField
     * @param string $lonField
     * @return Collection
     */
    public static function filterByRadius(
        Collection $items,
        $fromLat,
        $fromLon,
        $maxDistance,
        $latField = 'latitude',
        $lonField = 'longitude'
    ) {
        return $items->filter(function ($item) use ($fromLat, $fromLon, $maxDistance, $latField, $lonField) {
            if (!isset($item->$latField) || !isset($item->$lonField)) {
                return false;
            }

            $distance = self::calculateDistance(
                $fromLat,
                $fromLon,
                $item->$latField,
                $item->$lonField
            );

            return $distance <= $maxDistance;
        });
    }

    /**
     * Get the closest item from a collection
     * 
     * @param Collection $items
     * @param float $fromLat
     * @param float $fromLon
     * @param string $latField
     * @param string $lonField
     * @return mixed|null
     */
    public static function getClosest(
        Collection $items,
        $fromLat,
        $fromLon,
        $latField = 'latitude',
        $lonField = 'longitude'
    ) {
        $sorted = self::sortByDistance($items, $fromLat, $fromLon, $latField, $lonField);
        return $sorted->first();
    }

    /**
     * Get multiple closest items
     * 
     * @param Collection $items
     * @param float $fromLat
     * @param float $fromLon
     * @param int $count Number of closest items to return
     * @param string $latField
     * @param string $lonField
     * @return Collection
     */
    public static function getClosestN(
        Collection $items,
        $fromLat,
        $fromLon,
        $count = 5,
        $latField = 'latitude',
        $lonField = 'longitude'
    ) {
        $sorted = self::sortByDistance($items, $fromLat, $fromLon, $latField, $lonField);
        return $sorted->take($count);
    }

    /**
     * Check if a point is within a radius of another point
     * 
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @param float $radius in kilometers
     * @return bool
     */
    public static function isWithinRadius($lat1, $lon1, $lat2, $lon2, $radius)
    {
        $distance = self::calculateDistance($lat1, $lon1, $lat2, $lon2);
        return $distance <= $radius;
    }

    /**
     * Format distance for display
     * 
     * @param float $distance Distance in kilometers
     * @param bool $showUnit Whether to show the unit
     * @return string
     */
    public static function formatDistance($distance, $showUnit = true)
    {
        if ($distance === null) {
            return '-';
        }

        if ($distance < 1) {
            $meters = round($distance * 1000);
            return $meters . ($showUnit ? ' m' : '');
        }

        return number_format($distance, 1) . ($showUnit ? ' km' : '');
    }

    /**
     * Parse coverage collection JSON and add distance calculations
     * 
     * @param string|array $coverageJson
     * @param float $userLat
     * @param float $userLon
     * @return array
     */
    public static function parseCoverageWithDistance($coverageJson, $userLat = null, $userLon = null)
    {
        if (is_string($coverageJson)) {
            try {
                $coverages = json_decode($coverageJson, true);
            } catch (\Exception $e) {
                return [];
            }
        } else {
            $coverages = $coverageJson;
        }

        if (!is_array($coverages)) {
            return [];
        }

        // Add distance calculations if user location provided
        if ($userLat && $userLon) {
            foreach ($coverages as &$coverage) {
                if (isset($coverage['latitude']) && isset($coverage['longitude'])) {
                    $coverage['calculated_distance'] = self::calculateDistance(
                        $userLat,
                        $userLon,
                        $coverage['latitude'],
                        $coverage['longitude']
                    );
                    $coverage['formatted_distance'] = self::formatDistance($coverage['calculated_distance']);
                }
            }
        }

        return $coverages;
    }

    /**
     * Get coverage for specific day of week
     * 
     * @param string|array $coverageJson
     * @param int $dayOfWeek 1-7 (Saturday-Friday)
     * @param float $userLat
     * @param float $userLon
     * @return array
     */
    public static function getCoverageForDay($coverageJson, $dayOfWeek, $userLat = null, $userLon = null)
    {
        $coverages = self::parseCoverageWithDistance($coverageJson, $userLat, $userLon);
        
        return array_filter($coverages, function($coverage) use ($dayOfWeek) {
            return isset($coverage['day']) && 
                   $coverage['day'] == $dayOfWeek && 
                   ($coverage['is_active'] ?? false);
        });
    }

    /**
     * Get day name from day number
     * 
     * @param int $dayNumber 1-7
     * @return string
     */
    public static function getDayName($dayNumber)
    {
        $days = [
            1 => 'Saturday',
            2 => 'Sunday',
            3 => 'Monday',
            4 => 'Tuesday',
            5 => 'Wednesday',
            6 => 'Thursday',
            7 => 'Friday'
        ];
        
        return $days[$dayNumber] ?? '';
    }

    /**
     * Get localized day name
     * 
     * @param int $dayNumber 1-7
     * @param string $locale 'en' or 'ar'
     * @return string
     */
    public static function getLocalizedDayName($dayNumber, $locale = 'en')
    {
        $daysEn = [
            1 => 'Saturday', 2 => 'Sunday', 3 => 'Monday', 4 => 'Tuesday',
            5 => 'Wednesday', 6 => 'Thursday', 7 => 'Friday'
        ];
        
        $daysAr = [
            1 => 'السبت', 2 => 'الأحد', 3 => 'الاثنين', 4 => 'الثلاثاء',
            5 => 'الأربعاء', 6 => 'الخميس', 7 => 'الجمعة'
        ];
        
        if ($locale === 'ar') {
            return $daysAr[$dayNumber] ?? '';
        }
        
        return $daysEn[$dayNumber] ?? '';
    }

    /**
     * Check if coverage is available at current time
     * 
     * @param array $coverage Coverage array with from/to times
     * @param string $currentTime Current time (HH:MM format)
     * @return bool
     */
    public static function isCoverageActive($coverage, $currentTime = null)
    {
        if (!isset($coverage['from']) || !isset($coverage['to'])) {
            return false;
        }

        if (!isset($coverage['is_active']) || !$coverage['is_active']) {
            return false;
        }

        $currentTime = $currentTime ?? date('H:i');
        
        $from = $coverage['from'];
        $to = $coverage['to'];

        return $currentTime >= $from && $currentTime <= $to;
    }

    /**
     * Group products by proximity
     * 
     * @param Collection $products
     * @param float $userLat
     * @param float $userLon
     * @param float $groupRadius Radius in km to consider products "nearby"
     * @return array
     */
    public static function groupByProximity(
        Collection $products,
        $userLat,
        $userLon,
        $groupRadius = 5.0
    ) {
        $groups = [];
        
        foreach ($products as $product) {
            if (!isset($product->branch_latitude) || !isset($product->branch_longitude)) {
                continue;
            }

            $distance = self::calculateDistance(
                $userLat,
                $userLon,
                $product->branch_latitude,
                $product->branch_longitude
            );

            $rangeKey = floor($distance / $groupRadius) * $groupRadius;
            $rangeLabel = $rangeKey . '-' . ($rangeKey + $groupRadius) . ' km';

            if (!isset($groups[$rangeLabel])) {
                $groups[$rangeLabel] = [
                    'range' => $rangeLabel,
                    'min_distance' => $rangeKey,
                    'max_distance' => $rangeKey + $groupRadius,
                    'products' => []
                ];
            }

            $product->distance_km = $distance;
            $groups[$rangeLabel]['products'][] = $product;
        }

        return array_values($groups);
    }
}