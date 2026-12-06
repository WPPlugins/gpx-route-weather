<?php

namespace Stavelys\GPXRouteWeather;

// Exception messages stay plain text here and are escaped where the plugin renders them.
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped

final class Ride {
    public static function settings(array $attrs, array $defaults, \DateTimeZone $zone): array {
        $values = array_replace($defaults, array_intersect_key($attrs, $defaults));
        $day = trim((string) $values['date']);
        $day = $day === '' ? (new \DateTimeImmutable('today', $zone))->format('Y-m-d') : $day;
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $day, $zone);
        if (!$date || $date->format('Y-m-d') !== $day) {
            throw new \RuntimeException(Messages::text('date_invalid'));
        }
        $start = trim((string) $values['start']);
        if ($start === '') $start = '08:00';
        if ($start !== '' && !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $start)) {
            throw new \RuntimeException(Messages::text('start_invalid'));
        }
        $days = filter_var($values['days'], FILTER_VALIDATE_INT);
        if ($days === false || $days < 1 || $days > 7) {
            throw new \RuntimeException(Messages::text('days_invalid'));
        }
        $speed = self::number($values['speed'], 1, 150, 'Vitesse');
        $duration = trim((string) $values['duration']);
        $duration = $duration === '' ? null : self::number($duration, 0.1, 72, 'Durée');
        $pauses = [];
        $spec = trim((string) $values['pauses']);
        if ($spec !== '' && strtolower($spec) !== 'none') {
            $entries = explode(',', $spec);
            if (count($entries) > 20) {
                throw new \RuntimeException(Messages::text('too_many_pauses'));
            }
            foreach ($entries as $entry) {
                if (!preg_match('/^\s*([0-9]+(?:\.[0-9]+)?)\s*:\s*([0-9]+(?:\.[0-9]+)?)\s*$/D', $entry, $matches)) {
                    throw new \RuntimeException(Messages::text('pauses_invalid'));
                }
                $pauses[] = [self::number($matches[1], 0, 100000, 'Kilomètre'),
                    self::number($matches[2], 0.1, 1440, 'Pause')];
            }
            usort($pauses, static fn($a, $b) => $a[0] <=> $b[0]);
        }
        $result = compact('date', 'start', 'days', 'speed', 'duration', 'pauses');
        $result['pause_spec'] = $spec;
        $result['gpx'] = trim((string) $values['gpx']);
        foreach (['sunrise', 'sunset'] as $name) {
            $result[$name] = filter_var($values[$name], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($result[$name] === null) {
                throw new \RuntimeException(Messages::text('boolean_invalid', ['name' => $name]));
            }
        }
        return $result;
    }

    private static function number($raw, float $min, float $max, string $label): float {
        if (!is_numeric($raw) || !is_finite((float) $raw) || $raw < $min || $raw > $max) {
            $key = match ($label) {
                'Vitesse' => 'speed_invalid', 'Durée' => 'duration_out_of_range',
                'Kilomètre' => 'distance_invalid', 'Pause' => 'pause_invalid',
                'Latitude' => 'latitude_invalid', 'Longitude' => 'longitude_invalid',
            };
            throw new \RuntimeException(Messages::text($key));
        }
        return (float) $raw;
    }

    public static function parse(string $xml): array {
        if (!class_exists(\DOMDocument::class) || !function_exists('libxml_use_internal_errors')) {
            throw new \RuntimeException(Messages::text('php_extensions_missing'));
        }
        if ($xml === '' || strlen($xml) > 5000000 || strpos($xml, "\0") !== false || stripos($xml, '<!DOCTYPE') !== false) {
            throw new \RuntimeException(Messages::text('gpx_invalid'));
        }
        $previous_errors = libxml_use_internal_errors(true);
        try {
            $doc = new \DOMDocument();
            if (!$doc->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT) || $doc->doctype ||
                !$doc->documentElement || $doc->documentElement->localName !== 'gpx') {
                throw new \RuntimeException(Messages::text('gpx_document_invalid'));
            }
            $xpath = new \DOMXPath($doc);
            $segments = $xpath->query('/*/*[local-name()="trk"]/*[local-name()="trkseg"]');
            if (!$segments || !$segments->length) {
                throw new \RuntimeException(Messages::text('gpx_no_track'));
            }
            $distance = 0.0;
            $points = [];
            $legs = [];
            $count = 0;
            foreach ($segments as $segment_id => $segment) {
                $previous = null;
                foreach ($xpath->query('./*[local-name()="trkpt"]', $segment) as $node) {
                    if (++$count > 100000) {
                        throw new \RuntimeException(Messages::text('gpx_too_many_points'));
                    }
                    $lat = self::number($node->getAttribute('lat'), -90, 90, 'Latitude');
                    $lon = self::number($node->getAttribute('lon'), -180, 180, 'Longitude');
                    $raw = $xpath->evaluate('string(./*[local-name()="ele"][1])', $node);
                    $ele = is_numeric($raw) && is_finite((float) $raw) ? (float) $raw : null;
                    if ($previous) {
                        [$delta, $bearing] = self::measure($previous, [$lat, $lon]);
                        if ($delta < 0.000001) {
                            continue;
                        }
                        $distance += $delta;
                    }
                    $point = ['lat' => $lat, 'lon' => $lon, 'alt' => $ele, 'km' => $distance, 'segment' => $segment_id];
                    if ($previous) {
                        $legs[] = [$previous, $point, $bearing];
                    }
                    $previous = $point;
                    $points[] = $point;
                }
            }
            if (!$legs || $distance < 0.001) {
                throw new \RuntimeException(Messages::text('gpx_no_route'));
            }
            $step = max(10, $distance / 24);
            $samples = [];
            $index = 0;
            for ($km = 0.0; $km < $distance; $km += $step) {
                while ($index + 1 < count($legs) && $legs[$index][1]['km'] <= $km) {
                    ++$index;
                }
                [$a, $b, $bearing] = $legs[$index];
                $fraction = ($km - $a['km']) / ($b['km'] - $a['km']);
                $lon_delta = fmod($b['lon'] - $a['lon'] + 540, 360) - 180;
                $samples[] = ['lat' => $a['lat'] + $fraction * ($b['lat'] - $a['lat']),
                    'lon' => fmod($a['lon'] + $fraction * $lon_delta + 540, 360) - 180,
                    'alt' => $a['alt'] !== null && $b['alt'] !== null ?
                        $a['alt'] + $fraction * ($b['alt'] - $a['alt']) : null,
                    'km' => $km, 'bearing' => $bearing];
            }
            [$last_a, $last_b, $bearing] = end($legs);
            $samples[] = $last_b + ['bearing' => $bearing];
            $heights = array_filter($points, static fn($p) => $p['alt'] !== null);
            if ($heights) {
                $extremes = [$heights[array_key_first($heights)], $heights[array_key_first($heights)]];
                foreach ($heights as $point) {
                    if ($point['alt'] < $extremes[0]['alt']) $extremes[0] = $point;
                    if ($point['alt'] > $extremes[1]['alt']) $extremes[1] = $point;
                }
                foreach ($extremes as $peak) {
                    if (min(array_map(static fn($p) => abs($p['km'] - $peak['km']), $samples)) > 1) {
                        foreach ($legs as [$a, $b, $bearing]) {
                            if ($a['segment'] === $peak['segment'] && $a['km'] <= $peak['km'] && $b['km'] >= $peak['km']) {
                                $samples[] = $peak + ['bearing' => $bearing];
                                break;
                            }
                        }
                    }
                }
            }
            usort($samples, static fn($a, $b) => $a['km'] <=> $b['km']);
            return ['points' => $samples, 'distance' => $distance, 'segments' => $segments->length,
                'revision' => hash('sha256', $xml)];
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous_errors);
        }
    }

    private static function measure(array $a, array $b): array {
        $lat1 = deg2rad($a['lat']);
        $lat2 = deg2rad($b[0]);
        $dlon = deg2rad($b[1] - $a['lon']);
        $h = sin(($lat2 - $lat1) / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlon / 2) ** 2;
        $bearing = rad2deg(atan2(sin($dlon) * cos($lat2),
            cos($lat1) * sin($lat2) - sin($lat1) * cos($lat2) * cos($dlon)));
        return [12742.0176 * asin(sqrt(min(1, max(0, $h)))), fmod($bearing + 360, 360)];
    }

    public static function schedule(array $route, array $options, \DateTimeImmutable $day, string $start): array {
        $local = $day->format('Y-m-d') . ' ' . $start;
        $time = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $local, $day->getTimezone());
        if (!$time || $time->format('Y-m-d H:i') !== $local) {
            throw new \RuntimeException(Messages::text('dst_invalid'));
        }
        $pause_seconds = 0.0;
        foreach ($options['pauses'] as [$km, $minutes]) {
            if ($km >= $route['distance']) {
                throw new \RuntimeException(Messages::text('pause_outside'));
            }
            $pause_seconds += 60 * $minutes;
        }
        $ride_seconds = $options['duration'] === null ? 3600 * $route['distance'] / $options['speed']
            : 3600 * $options['duration'] - $pause_seconds;
        if ($ride_seconds <= 0 || $ride_seconds + $pause_seconds > 259200) {
            throw new \RuntimeException(Messages::text('ride_duration_invalid'));
        }
        $departure = $time->getTimestamp();
        $points = [];
        foreach ($route['points'] as $point) {
            $elapsed = $ride_seconds * $point['km'] / $route['distance'];
            foreach ($options['pauses'] as [$km, $minutes]) {
                if ($km < $point['km']) $elapsed += 60 * $minutes;
            }
            $points[] = $point + ['time' => $departure + (int) round($elapsed)];
        }
        return ['points' => $points, 'start' => $departure, 'end' => $departure + (int) round($ride_seconds + $pause_seconds),
            'speed' => $route['distance'] * 3600 / $ride_seconds];
    }
}
