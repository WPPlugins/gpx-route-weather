<?php
/**
 * Plugin Name: GPX Route Weather
 * Plugin URI: https://stavelys.com/gpx-route-weather/
 * Description: Prévisions météo le long d'un parcours GPX
 * Version: 0.3.42
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: STAVELYS
 * Author URI: https://stavelys.com
 * License: GPL-2.0-or-later
 */

namespace Stavelys\GPXRouteWeather;

defined('ABSPATH') || exit;

const VERSION = '0.3.42';
const MAIN_FILE = __FILE__;

require __DIR__ . '/includes/messages.php';
require __DIR__ . '/includes/ride.php';
require __DIR__ . '/includes/weather.php';
require __DIR__ . '/includes/plugin.php';

add_shortcode('gpxweather', [Plugin::class, 'shortcode']);
add_action('wp_enqueue_scripts', [Plugin::class, 'register_assets']);
add_action('admin_menu', [Plugin::class, 'menu']);
add_action('admin_init', [Plugin::class, 'register_settings']);
add_action('admin_post_gpxrw_clear', [Plugin::class, 'admin_clear']);
add_action('admin_post_gpxrw_reset_settings', [Plugin::class, 'admin_reset_settings']);
add_action('admin_post_gpxrw_reset_messages', [Plugin::class, 'admin_reset_messages']);
add_action('admin_post_gpxrw_export_settings', [Plugin::class, 'admin_export_settings']);
add_action('admin_post_gpxrw_import_settings', [Plugin::class, 'admin_import_settings']);
add_action('wp_ajax_gpxrw_preview', [Plugin::class, 'ajax_preview']);
add_action('wp_ajax_gpxrw_generator_defaults', [Plugin::class, 'ajax_generator_defaults']);
add_filter('plugin_action_links_' . plugin_basename(__FILE__), [Plugin::class, 'action_links']);
add_filter('plugin_row_meta', [Plugin::class, 'row_meta'], 10, 2);
add_action(Weather::HISTORY_EVENT, [Weather::class, 'archive_job'], 10, 4);
add_action('wpgpxw_archive', [Weather::class, 'archive_job'], 10, 4);
register_deactivation_hook(__FILE__, static function (): void {
    wp_clear_scheduled_hook(Weather::HISTORY_EVENT);
    wp_clear_scheduled_hook('wpgpxw_archive');
});
