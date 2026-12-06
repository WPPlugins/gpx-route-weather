<?php

defined('WP_UNINSTALL_PLUGIN') || exit;

require_once __DIR__ . '/includes/weather.php';

$gpxrw_delete_settings = static function (): void {
    \Stavelys\GPXRouteWeather\Cache::clear();
    delete_option('gpxrw_cache_index');
    delete_option('gpxrw_cache_generation');
    delete_option('gpxrw_cache_lock');
    delete_option('gpxrw_settings');
    delete_option('gpxrw_error_messages');
    delete_option('wpgpxw_settings');
    delete_option('wpgpxw_error_messages');
    global $wpdb;
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Uninstall must enumerate and delete every plugin-owned daily counter, including legacy names.
    foreach ($wpdb->get_col($wpdb->prepare(
        "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
        $wpdb->esc_like('gpxrw_quota_') . '%',
        $wpdb->esc_like('wpgpxw_quota_') . '%'
    )) as $key) {
        delete_option($key);
    }
};
if (is_multisite()) {
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $gpxrw_site) {
        switch_to_blog((int) $gpxrw_site);
        $gpxrw_delete_settings();
        restore_current_blog();
    }
} else {
    $gpxrw_delete_settings();
}
