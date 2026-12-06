<?php

namespace Stavelys\GPXRouteWeather;

// Exception messages stay plain text here and are escaped where the plugin renders them.
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped

final class Cache {
    private const INDEX = 'gpxrw_cache_index';
    private const GENERATION = 'gpxrw_cache_generation';
    private const LOCK = 'gpxrw_cache_lock';

    private static function generation(): string {
        $generation = get_option(self::GENERATION, null);
        if ($generation !== null) return (string) $generation;
        // Existing installations can still read their pre-index caches.
        if (get_option('gpxrw_settings', null) !== null || get_option('wpgpxw_settings', null) !== null) return '';
        $generation = bin2hex(random_bytes(6));
        add_option(self::GENERATION, $generation, '', false);
        return (string) get_option(self::GENERATION, $generation);
    }

    private static function name(string $key, string $generation): string {
        return 'gpxrw_' . ($generation === '' ? '' : $generation . '_') . $key;
    }

    private static function with_lock(callable $work): bool {
        for ($attempt = 0; $attempt < 60; ++$attempt) {
            if (add_option(self::LOCK, (string) time(), '', false)) {
                try {
                    $work();
                } finally {
                    delete_option(self::LOCK);
                }
                return true;
            }
            $created = (int) get_option(self::LOCK, 0);
            if ($created > 0 && $created < time() - 15) delete_option(self::LOCK);
            usleep(50000);
        }
        return false;
    }

    private static function remaining_ttl(string $name): int {
        $timeout = (int) get_option('_transient_timeout_' . $name, 0);
        return $timeout > time() ? $timeout - time() : HOUR_IN_SECONDS;
    }

    public static function get(string $key) {
        $generation = self::generation();
        $name = self::name($key, $generation);
        $cached = get_transient($name);
        if ($cached !== false) {
            $index = (array) get_option(self::INDEX, []);
            if (!isset($index[$key])) self::set($key, $cached, self::remaining_ttl($name));
            return $cached;
        }
        if ($generation !== '') return false;
        $legacy = 'wpgpxw_' . $key;
        $cached = get_transient($legacy);
        if ($cached !== false) self::set($key, $cached, self::remaining_ttl($legacy));
        return $cached;
    }

    public static function set(string $key, $value, int $ttl): void {
        self::with_lock(static function () use ($key, $value, $ttl): void {
            $generation = self::generation();
            set_transient(self::name($key, $generation), $value, $ttl);
            $index = (array) get_option(self::INDEX, []);
            $now = time();
            foreach ($index as $stored_key => $entry) {
                if (!is_array($entry) || ($entry['expires'] ?? 0) <= $now ||
                    ($entry['generation'] ?? '') !== $generation) unset($index[$stored_key]);
            }
            $index[$key] = ['generation' => $generation, 'expires' => $now + $ttl];
            update_option(self::INDEX, $index, false);
        });
    }

    public static function delete(string $key): void {
        self::with_lock(static function () use ($key): void {
            $generation = self::generation();
            delete_transient(self::name($key, $generation));
            if ($generation === '') delete_transient('wpgpxw_' . $key);
            $index = (array) get_option(self::INDEX, []);
            unset($index[$key]);
            update_option(self::INDEX, $index, false);
        });
    }

    public static function keys(string $group = ''): array {
        $generation = self::generation();
        $keys = [];
        foreach ((array) get_option(self::INDEX, []) as $key => $entry) {
            if (!is_string($key) || !is_array($entry) || !str_starts_with($key, $group) ||
                ($entry['generation'] ?? '') !== $generation || ($entry['expires'] ?? 0) <= time()) continue;
            if (get_transient(self::name($key, $generation)) !== false) $keys[] = $key;
        }
        sort($keys);
        return $keys;
    }

    public static function clear(): void {
        if (!self::with_lock(static function (): void {
            wp_clear_scheduled_hook('gpxrw_archive');
            wp_clear_scheduled_hook('wpgpxw_archive');
            foreach ((array) get_option(self::INDEX, []) as $key => $entry) {
                if (is_string($key) && is_array($entry)) {
                    delete_transient(self::name($key, (string) ($entry['generation'] ?? '')));
                }
            }
            // Older caches predate the index. Remove database rows where possible;
            // the new generation also invalidates older external-cache entries.
            global $wpdb;
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Legacy transient cleanup must enumerate plugin-owned option names; caching this list would be unsafe.
            foreach ($wpdb->get_col($wpdb->prepare(
                "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
                $wpdb->esc_like('_transient_gpxrw_') . '%',
                $wpdb->esc_like('_transient_wpgpxw_') . '%'
            )) as $name) {
                delete_transient(substr($name, strlen('_transient_')));
                delete_option($name);
            }
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Remove orphaned legacy timeout rows without caching a purge query.
            foreach ($wpdb->get_col($wpdb->prepare(
                "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
                $wpdb->esc_like('_transient_timeout_gpxrw_') . '%',
                $wpdb->esc_like('_transient_timeout_wpgpxw_') . '%'
            )) as $name) {
                delete_option($name);
            }
            update_option(self::GENERATION, bin2hex(random_bytes(6)), false);
            delete_option(self::INDEX);
        })) throw new \RuntimeException('Le cache est occupé. Réessayez la purge.');
    }

    public static function book(int $cost, int $daily_limit): bool {
        $day = gmdate('Ymd');
        $key = 'gpxrw_quota_v2_' . $day;
        // The previous counter stored coordinates; reserve the maximum forecast estimate for today's usage.
        $legacy = max((int) get_option('wpgpxw_quota_' . $day, 0), (int) get_option('gpxrw_quota_' . $day, 0));
        $previous = (int) get_option('wpgpxw_quota_v2_' . $day, 0);
        add_option($key, (string) max($previous, min(10000, $legacy * 4)), '', false);
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- The conditional UPDATE reserves quota atomically across concurrent requests; its option cache is invalidated below.
        $changed = $wpdb->query($wpdb->prepare(
            "UPDATE {$wpdb->options} SET option_value = CAST(option_value AS UNSIGNED) + %d
             WHERE option_name = %s AND CAST(option_value AS UNSIGNED) + %d <= %d",
            $cost, $key, $cost, $daily_limit
        ));
        wp_cache_delete($key, 'options');
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Expired quota options are deleted immediately; a cached list could omit entries.
        foreach ($wpdb->get_col($wpdb->prepare(
            "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name < %s",
            $wpdb->esc_like('gpxrw_quota_') . '%', $key
        )) as $expired) {
            delete_option($expired);
        }
        return $changed === 1;
    }
}

final class Weather {
    public const HORIZON = 16;
    public const HISTORY_EVENT = 'gpxrw_archive';
    private const HOUR = 3600;
    private const CORE = ['temperature_2m', 'precipitation', 'wind_speed_10m', 'wind_direction_10m', 'wind_gusts_10m'];
    private const EXTRA = ['apparent_temperature', 'precipitation_probability', 'weather_code', 'is_day'];

    public static function route(string $url, array $settings): array {
        self::allow_source($url, $settings);
        $key = 'gpx_' . hash('sha256', $url);
        $cached = Cache::get($key);
        if (is_array($cached)) return $cached['route'];
        $response = wp_safe_remote_get($url, ['timeout' => 6, 'redirection' => 0, 'limit_response_size' => 5000001]);
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            throw new \RuntimeException(Messages::text('gpx_fetch_failed'));
        }
        $route = Ride::parse(wp_remote_retrieve_body($response));
        Cache::set($key, ['route' => $route, 'url' => $url, 'created' => time()], DAY_IN_SECONDS * $settings['gpx_days']);
        return $route;
    }

    private static function allow_source(string $url, array $settings): void {
        $parts = wp_parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $allowed = array_filter(array_map('trim', explode(',', strtolower($settings['hosts']))));
        $allowed[] = strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));
        if (strlen($url) > 2048 || !$host || ($parts['scheme'] ?? '') !== 'https' ||
            isset($parts['user']) || isset($parts['pass']) ||
            (isset($parts['port']) && $parts['port'] !== 443) ||
            !in_array($host, $allowed, true) || !wp_http_validate_url($url)) {
            throw new \RuntimeException(Messages::text('gpx_source_invalid'));
        }
        $addresses = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : gethostbynamel($host);
        if (!$addresses || array_filter($addresses, static fn($ip) =>
            !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE))) {
            throw new \RuntimeException(Messages::text('gpx_public_required'));
        }
    }

    public static function forecast(array $route, array $settings) {
        $key = 'forecast_' . hash('sha256', $route['revision'] . '|' . gmdate('Y-m-d'));
        $cached = Cache::get($key);
        if (is_array($cached) && $cached['at'] + $settings['forecast_minutes'] * 60 > time()) {
            return $cached;
        }
        $data = self::fetch($route, $settings);
        if (is_wp_error($data)) {
            if (is_array($cached)) return $cached + ['stale' => true];
            return $data;
        }
        $entry = ['at' => time(), 'series' => $data];
        Cache::set($key, $entry, max($settings['forecast_minutes'], $settings['stale_minutes']) * 60);
        return $entry;
    }

    private static function request_cost(int $locations, int $variables, int $days): int {
        return $locations * intdiv($variables + 9, 10) * intdiv($days + 13, 14);
    }

    private static function fetch(array $route, array $settings, ?array $dates = null) {
        $collected = [];
        $variables = count(self::CORE) + ($dates ? 0 : count(self::EXTRA) + 2);
        $days = $dates
            ? (int) (new \DateTimeImmutable($dates[0]))->diff(new \DateTimeImmutable($dates[1]))->days + 1
            : self::HORIZON + 1;
        foreach (array_chunk($route['points'], 10) as $points) {
            $estimated_calls = self::request_cost(count($points), $variables, $days);
            if (!Cache::book($estimated_calls, $settings['daily_budget'])) {
                return new \WP_Error('budget', Messages::text('quota_reached'));
            }
            $params = [
                'latitude' => implode(',', array_column($points, 'lat')),
                'longitude' => implode(',', array_column($points, 'lon')),
                'hourly' => implode(',', $dates ? self::CORE : array_merge(self::CORE, self::EXTRA)),
                'timeformat' => 'unixtime', 'timezone' => 'GMT'
            ];
            $endpoint = 'https://api.open-meteo.com/v1/forecast';
            if ($dates) {
                $endpoint = 'https://archive-api.open-meteo.com/v1/archive';
                $params += ['models' => $settings['archive_model'], 'start_date' => $dates[0], 'end_date' => $dates[1]];
            } else {
                $params += ['forecast_days' => self::HORIZON, 'past_days' => 1,
                    'daily' => 'sunrise,sunset'];
            }
            $response = wp_safe_remote_get(add_query_arg($params, $endpoint),
                ['timeout' => 8, 'redirection' => 0, 'limit_response_size' => 6000000]);
            if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
                return new \WP_Error('provider', Messages::text('provider_unavailable'));
            }
            $data = json_decode(wp_remote_retrieve_body($response), true);
            $locations = isset($data['hourly']) ? [$data] : $data;
            if (!is_array($locations) || count($locations) !== count($points)) {
                return new \WP_Error('provider', Messages::text('provider_incomplete'));
            }
            foreach ($locations as $location) {
                $times = $location['hourly']['time'] ?? [];
                if (!is_array($times) || !$times) {
                    return new \WP_Error('provider', Messages::text('hourly_unavailable'));
                }
                $location['lookup'] = array_flip($times);
                $collected[] = $location;
            }
        }
        return $collected;
    }

    public static function point(array $series, array $point, int $time): array {
        $nearest = (int) (floor(($time + 1800) / self::HOUR) * self::HOUR);
        $bucket = (int) (ceil($time / self::HOUR) * self::HOUR);
        $lookup = $series['lookup'] ?? [];
        $sample = $lookup[$nearest] ?? null;
        $rain_sample = $lookup[$bucket] ?? null;
        $result = ['time' => $time, 'km' => $point['km'], 'alt' => $point['alt']];
        foreach ([
            'temperature' => 'temperature_2m', 'feels' => 'apparent_temperature',
            'rain' => 'precipitation', 'probability' => 'precipitation_probability',
            'wind' => 'wind_speed_10m', 'direction' => 'wind_direction_10m',
            'gust' => 'wind_gusts_10m', 'code' => 'weather_code', 'is_day' => 'is_day',
        ] as $key => $field) {
            $offset = in_array($key, ['rain', 'probability'], true) ? $rain_sample : $sample;
            $value = $offset === null ? null : ($series['hourly'][$field][$offset] ?? null);
            $result[$key] = is_numeric($value) ? (float) $value : null;
        }
        $angle = $result['direction'] !== null ? deg2rad($result['direction'] - $point['bearing']) : null;
        $result['headwind'] = $angle === null || $result['wind'] === null ? null : round(cos($angle) * $result['wind'], 1);
        $result['crosswind'] = $angle === null || $result['wind'] === null ? null : round(sin($angle) * $result['wind'], 1);
        return $result;
    }

    public static function ride_rows(array $plan, array $series): array {
        $rows = [];
        foreach ($plan['points'] as $index => $point) {
            $rows[] = self::point($series[$index] ?? [], $point, $point['time']) + ['phase' => 'Sortie'];
        }
        return $rows;
    }

    public static function score(array $rows, int $min_coverage): ?array {
        $complete = array_filter($rows, static fn($r) => !in_array(null,
            [$r['rain'], $r['temperature'], $r['headwind'], $r['gust']], true));
        if (!$complete || 100 * count($complete) < $min_coverage * count($rows)) return null;
        $factors = ['pluie' => 0, 'rafales' => 0, 'vent de face' => 0, 'température' => 0];
        foreach ($complete as $row) {
            $factors['pluie'] += 8 * min(10, $row['rain']);
            $factors['rafales'] += max(0, $row['gust'] - 25) * 0.6;
            $factors['vent de face'] += max(0, $row['headwind']) * 0.4;
            $factors['température'] += max(0, 7 - $row['temperature'], $row['temperature'] - 29);
        }
        arsort($factors);
        return ['value' => array_sum($factors) / count($complete), 'factor' => array_key_first($factors),
            'covered' => count($complete), 'version' => 1];
    }

    public static function archive_key(array $route, array $settings, string $season, int $year, string $zone): string {
        return 'history_' . hash('sha256', implode('|', [$route['revision'], $season, $year, $zone,
            $settings['archive_window'], $settings['archive_model']]));
    }

    public static function request_archive(array $route, array $settings, \DateTimeImmutable $day): array {
        $season = $day->format('m-d');
        $zone = $day->getTimezone()->getName();
        $last_year = min((int) $day->format('Y'), (int) wp_date('Y')) - 1;
        $available = [];
        for ($year = $last_year - $settings['archive_years'] + 1; $year <= $last_year; $year++) {
            $data = Cache::get(self::archive_key($route, $settings, $season, $year, $zone));
            if (is_array($data)) $available[$year] = $data;
        }
        $pending = self::schedule_archive($route, $settings, $season, $zone,
            $last_year - $settings['archive_years'] + 1, $last_year);
        return [$available, $pending];
    }

    private static function schedule_archive(array $route, array $settings, string $season, string $zone, int $first, int $last): bool {
        for ($year = $first; $year <= $last; $year++) {
            $key = self::archive_key($route, $settings, $season, $year, $zone);
            $state = Cache::get($key);
            if (is_array($state) || $state === 'unavailable') continue;
            $args = [$key, $year, $season, $zone];
            if (wp_next_scheduled(self::HISTORY_EVENT, $args)) return true;
            Cache::set('job_' . substr($key, 8), ['route' => $route, 'last' => $last], DAY_IN_SECONDS * 2);
            return wp_schedule_single_event(time() + 1, self::HISTORY_EVENT, $args) === true;
        }
        return false;
    }

    public static function center(int $year, string $season, \DateTimeZone $zone): \DateTimeImmutable {
        if ($season === '02-29' && !checkdate(2, 29, $year)) $season = '02-28';
        return new \DateTimeImmutable(sprintf('%04d-%s', $year, $season), $zone);
    }

    public static function archive_job(string $key, int $year, string $season, string $zone): void {
        $job_key = 'job_' . substr($key, 8);
        $job = Cache::get($job_key);
        if (!is_array($job) || Cache::get($key)) return;
        $route = $job['route'];
        $settings = Plugin::settings();
        if ($key !== self::archive_key($route, $settings, $season, $year, $zone)) return;
        $center = self::center($year, $season, new \DateTimeZone($zone));
        $window = $settings['archive_window'];
        $dates = [$center->modify('-' . ($window + 2) . ' days')->format('Y-m-d'),
            $center->modify('+' . ($window + 5) . ' days')->format('Y-m-d')];
        $data = self::fetch($route, $settings, $dates);
        if (!Cache::get($job_key)) return;
        if (is_wp_error($data)) {
            $attempts = 1 + (int) Cache::get('retry_' . $key);
            if ($attempts < 3) {
                Cache::set('retry_' . $key, $attempts, DAY_IN_SECONDS);
                wp_schedule_single_event(time() + HOUR_IN_SECONDS, self::HISTORY_EVENT, [$key, $year, $season, $zone]);
                return;
            }
            Cache::set($key, 'unavailable', HOUR_IN_SECONDS * 6);
        } else {
            Cache::set($key, $data, DAY_IN_SECONDS * $settings['archive_cache']);
        }
        Cache::delete($job_key);
        self::schedule_archive($route, $settings, $season, $zone, $year + 1, $job['last']);
    }

    public static function summarize_history(array $route, array $options, array $settings, array $available): array {
        $rain = $wet = $scenarios = 0;
        $low = $high = [];
        foreach ($available as $year => $series) {
            $center = self::center($year, $options['date']->format('m-d'), $options['date']->getTimezone());
            for ($offset = -$settings['archive_window']; $offset <= $settings['archive_window']; $offset++) {
                $day = $center->modify(sprintf('%+d days', $offset));
                try {
                    $plan = Ride::schedule($route, $options, $day, $options['start'] ?: '08:00');
                } catch (\RuntimeException $error) {
                    continue;
                }
                $rows = self::ride_rows($plan, $series);
                ++$scenarios;
                $water = array_column($rows, 'rain');
                $temperatures = array_column($rows, 'temperature');
                if (!in_array(null, $water, true)) {
                    ++$rain;
                    if (max($water) > $settings['rain_threshold']) ++$wet;
                }
                if (!in_array(null, $temperatures, true)) {
                    $low[] = min($temperatures);
                    $high[] = max($temperatures);
                }
            }
        }
        $minimum = max(1, (int) ceil($scenarios * $settings['min_coverage'] / 100));
        return ['scenarios' => $scenarios, 'rain_n' => $rain,
            'rain' => $rain >= $minimum ? $wet / $rain : null,
            'low' => count($low) >= $minimum ? self::median($low) : null,
            'high' => count($high) >= $minimum ? self::median($high) : null,
            'years' => array_keys($available)];
    }

    private static function median(array $values): float {
        sort($values, SORT_NUMERIC);
        $mid = intdiv(count($values), 2);
        return count($values) % 2 ? $values[$mid] : ($values[$mid-1] + $values[$mid]) / 2;
    }
}
