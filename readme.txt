=== GPX Route Weather ===
Contributors: patrickgarnier
Donate link: https://ko-fi.com/madebypatrick
Tags: gpx, weather, forecast, cycling, hiking
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 0.3.42
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Weather forecasts along a GPX route, with hourly measurements and typical conditions beyond the forecast horizon.

== Description ==

GPX Route Weather displays weather along a public GPX route in a WordPress post or page. Add a [gpxweather] shortcode, then let visitors choose a date, departure time and average speed. For an event with a fixed date and time, those controls can be hidden.

The route view can show temperature, rain and wind charts, hourly conditions and measurements, sunrise and sunset markers, and other possible departure times when forecasts are available. Site administrators can choose which elements appear and adjust colors in the global settings or shortcode generator.

When a selected date is beyond the forecast horizon, the plugin can show typical rainfall probability and temperature range calculated from historical weather data. Historical data is prepared by scheduled WordPress tasks and may take time to become available. Forecasts and historical summaries are indicative; conditions can change, and visitors remain responsible for their plans and safety.

The plugin is free and open source. If you find it useful, you can [support development](https://ko-fi.com/madebypatrick).

= External service: Open-Meteo =

The plugin requires Open-Meteo to provide forecasts and historical weather data. The WordPress server sends sampled route coordinates, requested dates and necessary weather parameters to Open-Meteo. The original GPX file, WordPress accounts and visitors' personal information are not sent to Open-Meteo. Requests occur when a forecast is first calculated or its cache is refreshed. Historical data may also be prepared by scheduled WordPress tasks. Results are cached temporarily in the site's database.

The endpoints are https://api.open-meteo.com/v1/forecast and https://archive-api.open-meteo.com/v1/archive. This version uses Open-Meteo's free API, which is limited to non-commercial use and subject to request limits. Operators of commercial sites need an appropriate Open-Meteo license; this version does not yet support the paid endpoint. Terms and privacy information: https://open-meteo.com/en/terms/ .

The administrator supplies a public HTTPS GPX URL on the site's domain or another domain explicitly allowed in the settings. The WordPress server downloads and caches that route. Visitors cannot access the shortcode generator or the list of allowed domains.

== Installation ==

1. Install and activate GPX Route Weather.
2. Open Settings > GPX Route Weather and configure global values and allowed GPX domains.
3. Enter a public HTTPS GPX URL in the shortcode generator, then copy the shortcode into a Shortcode block in a post or page.

Example: [gpxweather gpx="https://example.org/route.gpx"]

PHP needs the DOM and libxml extensions. WP-Cron is needed to prepare historical data; on a low-traffic site a regular system cron job may help.

== Frequently Asked Questions ==

= Why is a forecast unavailable for a distant date? =

Open-Meteo forecasts have a limited horizon. The plugin can show typical conditions calculated from the configured historical years instead. Preparing this data may take time.

= Can visitors change the date and departure time? =

Yes. The date, time and speed controls can be shown for a route description or hidden for a fixed event. Configure this in the shortcode generator.

= Is my GPX file sent to Open-Meteo? =

No. WordPress reads the GPX file and sends only sampled route coordinates, requested dates and necessary weather parameters to Open-Meteo.

= Can I use the free API on a commercial site? =

Open-Meteo reserves its free API for non-commercial use. This version does not offer a paid API configuration.

= Why are historical conditions still being prepared? =

WordPress schedules the preparation in the background. WP-Cron runs when the site receives visits. On a low-traffic site, configure a regular system cron job to trigger WordPress tasks.

= How does the local request budget work? =

Before each weather request, the plugin conservatively estimates call units from the number of locations, variables and days. The default daily budget is 8,000 units and the setting cannot exceed 10,000. This local estimate cannot account for requests from other applications sharing the same IP address.

== Screenshots ==

1. Forecast charts and hourly weather measurements along a GPX route, including conditions, temperature, rain and wind.
2. Suggested alternative departure times based on available forecasts, with a reminder that conditions can change.
