<?php

namespace Stavelys\GPXRouteWeather;

final class Plugin {
    public const OPTION = 'gpxrw_settings';
    private const COLORS = ['background', 'surface', 'surface_alt', 'ink', 'marker_color', 'chart', 'chart_alt',
        'chart_temperature_background', 'chart_rain_background', 'chart_wind_background',
        'day_border', 'day_bg', 'day_ink',
        'day_hover_bg', 'day_hover_ink', 'day_active_bg', 'day_active_ink',
        'title_color', 'subtitle_color', 'chart_title_color'];
    private const HEADING_SIZES = ['h1' => '2.5rem', 'h2' => '2rem', 'h3' => '1.5rem', 'h4' => '1.25rem', 'h5' => '1rem'];
    private const DARK_COLORS = ['background' => '#10232b', 'surface' => '#1b323d', 'surface_alt' => '#27414a',
        'ink' => '#f1f7f5', 'marker_color' => '#92dec4', 'chart' => '#78dbbd',
        'chart_alt' => '#f1f7f5', 'chart_temperature_background' => '#1b323d',
        'chart_rain_background' => '#1b323d', 'chart_wind_background' => '#1b323d',
        'day_border' => '#92dec4',
        'day_bg' => '#1b323d', 'day_ink' => '#f1f7f5',
        'day_hover_bg' => '#27414a', 'day_hover_ink' => '#f1f7f5',
        'day_active_bg' => '#92dec4', 'day_active_ink' => '#10232b',
        'title_color' => '#f1f7f5', 'subtitle_color' => '#f1f7f5', 'chart_title_color' => '#f1f7f5'];
    private const SHORTCODE_ONLY = ['gpx', 'date', 'duration', 'pauses'];
    private const FIXED_FIELDS = ['date' => 'hide_date', 'start' => 'hide_start', 'speed' => 'hide_speed'];
    private const DEFAULTS = [
        'gpx' => '', 'date' => '', 'start' => '08:00', 'days' => 5, 'speed' => '22', 'duration' => '',
        'pauses' => 'none', 'sunrise' => 'true', 'sunset' => 'true',
        'hide_date' => 'false', 'hide_start' => 'false', 'hide_speed' => 'false',
        'title' => 'Météo du parcours', 'show_title' => 'true', 'title_size' => 'h2', 'title_color' => '#152b35',
        'subtitle_size' => 'h3', 'subtitle_color' => '#152b35',
        'chart_title_size' => 'h4', 'chart_title_color' => '#152b35', 'chart_title_align' => 'right',
        'show_brand' => 'false', 'show_next_days' => 'true', 'show_detail' => 'true',
        'days_notice' => 'Ces créneaux sont des suggestions fondées sur les prévisions disponibles. Les conditions peuvent changer ; le cycliste reste responsable du choix de son départ et de sa sécurité.',
        'show_charts' => 'true', 'chart_temperature' => 'true', 'chart_rain' => 'true',
        'chart_wind' => 'true', 'chart_axis' => 'false', 'corners' => 'square', 'day_corners' => 'square',
        'before_hours' => 2, 'after_hours' => 2,
        'col_phase' => 'true', 'col_altitude' => 'true',
        'col_temperature' => 'true', 'col_feels' => 'true', 'col_rain' => 'true',
        'col_probability' => 'true', 'col_wind' => 'true', 'col_gust' => 'true',
        'col_effect' => 'true',
        'hosts' => '', 'theme' => 'auto', 'background' => '#f0f3f5', 'surface' => '#ffffff',
        'surface_alt' => '#f4f8f7', 'ink' => '#152b35', 'marker_color' => '#176864',
        'chart' => '#126967', 'chart_alt' => '#152b35',
        'chart_temperature_background' => '#ffffff', 'chart_rain_background' => '#ffffff',
        'chart_wind_background' => '#ffffff',
        'day_border' => '#176864',
        'day_bg' => '#ffffff', 'day_ink' => '#152b35',
        'day_hover_bg' => '#e9f3f1', 'day_hover_ink' => '#152b35',
        'day_active_bg' => '#176864', 'day_active_ink' => '#ffffff',
        'forecast_minutes' => 30, 'stale_minutes' => 180, 'daily_budget' => 8000,
        'min_coverage' => 85, 'gpx_days' => 30, 'archive_cache' => 180,
        'archive_years' => 2, 'archive_window' => 7, 'archive_model' => 'era5', 'rain_threshold' => '0.1',
    ];
    private const FIELDS = [
        'gpx' => ['URL du GPX', 'url'], 'date' => ['Date', 'date'],
        'start' => ['Heure de départ', 'time'], 'days' => ['Nombre de jours (1 à 7)', 'number'],
        'speed' => ['Vitesse moyenne (km/h)', 'number'], 'duration' => ['Durée totale (h)', 'number'],
        'hide_date' => ['Masquer la date', 'boolean'], 'hide_start' => ['Masquer l’heure de départ', 'boolean'],
        'hide_speed' => ['Masquer la vitesse', 'boolean'],
        'pauses' => ['Pauses (km:minutes)', 'text'], 'sunrise' => ['Lever du soleil', 'boolean'],
        'sunset' => ['Coucher du soleil', 'boolean'],
        'title' => ['Titre du bloc', 'text'], 'show_title' => ['Afficher le titre du bloc', 'boolean'],
        'title_size' => ['Taille du titre', 'heading'],
        'title_color' => ['Couleur du titre', 'color'],
        'subtitle_size' => ['Taille des sous-titres', 'heading'],
        'subtitle_color' => ['Couleur des sous-titres', 'color'],
        'show_brand' => ['Afficher le nom GPX Route Weather', 'boolean'],
        'show_next_days' => ['Meilleurs autres créneaux possibles', 'boolean'],
        'days_notice' => ['Texte sous les autres créneaux', 'textarea'],
        'show_detail' => ['Afficher les mesures horaires', 'boolean'],
        'show_charts' => ['Afficher les graphiques', 'boolean'],
        'chart_temperature' => ['Graphique des températures', 'boolean'],
        'chart_rain' => ['Graphique de la pluie', 'boolean'],
        'chart_wind' => ['Graphique du vent', 'boolean'],
        'chart_axis' => ['Axe vertical des graphiques', 'boolean'],
        'corners' => ['Coins du bloc', 'corners'],
        'day_corners' => ['Coins des autres créneaux', 'corners'],
        'before_hours' => ['Heures avant le départ (0 à 6)', 'number'],
        'after_hours' => ['Heures après l’arrivée (0 à 6)', 'number'],
        'col_phase' => ['Ligne distance', 'boolean'],
        'col_altitude' => ['Ligne altitude', 'boolean'],
        'col_temperature' => ['Ligne température', 'boolean'],
        'col_feels' => ['Ligne ressenti', 'boolean'],
        'col_rain' => ['Pluie dans la ligne pluie / risque', 'boolean'],
        'col_probability' => ['Risque dans la ligne pluie / risque', 'boolean'],
        'col_wind' => ['Vent dans la ligne vent / rafales', 'boolean'],
        'col_gust' => ['Rafales dans la ligne vent / rafales', 'boolean'],
        'col_effect' => ['Ligne direction du vent', 'boolean'],
        'hosts' => ['Domaines GPX supplémentaires', 'text'], 'theme' => ['Thème', 'theme'],
        'background' => ['Fond', 'color'], 'surface' => ['Fond des colonnes horaires 1', 'color'],
        'surface_alt' => ['Fond des colonnes horaires 2', 'color'],
        'ink' => ['Texte', 'color'], 'marker_color' => ['Repères des graphiques et de la frise', 'color'],
        'chart' => ['Première courbe', 'color'],
        'chart_temperature_background' => ['Fond du graphique température', 'color'],
        'chart_rain_background' => ['Fond du graphique pluie', 'color'],
        'chart_wind_background' => ['Fond du graphique vent', 'color'],
        'chart_alt' => ['Deuxième courbe', 'color'],
        'day_border' => ['Bordure des jours comparés', 'color'],
        'day_bg' => ['Fond des autres créneaux', 'color'],
        'day_ink' => ['Texte des autres créneaux', 'color'],
        'day_hover_bg' => ['Fond des autres créneaux au survol', 'color'],
        'day_hover_ink' => ['Texte des autres créneaux au survol', 'color'],
        'day_active_bg' => ['Fond des autres créneaux pendant l’appui', 'color'],
        'day_active_ink' => ['Texte des autres créneaux pendant l’appui', 'color'],
        'forecast_minutes' => ['Fraîcheur des prévisions (min)', 'number'],
        'stale_minutes' => ['Utilisation du dernier résultat en cas de panne (min)', 'number'],
        'daily_budget' => ['Budget d’appels météo estimés par jour (max 10 000)', 'number'],
        'min_coverage' => ['Couverture minimale (%)', 'number'], 'gpx_days' => ['Cache GPX (jours)', 'number'],
        'archive_cache' => ['Cache historique (jours)', 'number'], 'archive_years' => ['Années historiques', 'number'],
        'archive_window' => ['Fenêtre historique (± jours)', 'number'], 'archive_model' => ['Modèle historique', 'model'],
        'rain_threshold' => ['Seuil historique de pluie (mm)', 'number'],
        'chart_title_size' => ['Taille des titres des graphiques', 'heading'],
        'chart_title_color' => ['Couleur des titres des graphiques', 'color'],
        'chart_title_align' => ['Alignement des titres des graphiques', 'align'],
    ];
    private const GROUPS = [
        'Sortie par défaut' => ['start', 'days', 'speed', 'hide_date', 'hide_start', 'hide_speed', 'before_hours', 'after_hours'],
        'Affichage' => ['title', 'show_title', 'title_size', 'title_color', 'subtitle_size', 'subtitle_color', 'chart_title_size', 'chart_title_color', 'chart_title_align', 'show_brand', 'show_next_days', 'show_detail',
            'show_charts', 'chart_temperature', 'chart_rain', 'chart_wind', 'chart_axis', 'corners', 'day_corners',
            'sunrise', 'sunset', 'theme', 'background', 'surface', 'surface_alt',
            'ink', 'marker_color', 'chart', 'chart_alt',
            'chart_temperature_background', 'chart_rain_background', 'chart_wind_background',
            'day_border', 'day_bg', 'day_ink',
            'day_hover_bg', 'day_hover_ink', 'day_active_bg', 'day_active_ink'],
        'Lignes des mesures horaires' => ['col_phase', 'col_altitude', 'col_temperature', 'col_feels',
            'col_rain', 'col_probability', 'col_wind', 'col_gust', 'col_effect'],
        'Prévisions' => ['forecast_minutes', 'stale_minutes', 'daily_budget', 'min_coverage'],
        'Conditions habituelles' => ['archive_years', 'archive_window', 'archive_model', 'rain_threshold', 'archive_cache'],
        'GPX et cache' => ['hosts', 'gpx_days'],
        'Textes publics' => ['days_notice'],
    ];
    private const GLOBAL_ONLY = ['hosts', 'show_brand', 'forecast_minutes', 'stale_minutes', 'daily_budget',
        'min_coverage', 'gpx_days', 'archive_cache', 'archive_years', 'archive_window', 'archive_model',
        'rain_threshold', 'days_notice'];

    public static function settings(): array {
        $saved = get_option(self::OPTION, null);
        if ($saved === null) {
            $legacy = get_option('wpgpxw_settings', null);
            if (is_array($legacy)) {
                add_option(self::OPTION, $legacy, '', false);
                $saved = $legacy;
            }
        }
        $saved = (array) $saved;
        if (!isset($saved['marker_color']) && isset($saved['accent'])) $saved['marker_color'] = $saved['accent'];
        $settings = array_replace(self::DEFAULTS, $saved);
        foreach (['accent', 'button_bg', 'button_ink'] as $obsolete) unset($settings[$obsolete]);
        foreach (['detail_layout', 'infos', 'show_date', 'show_recalculate'] as $obsolete) unset($settings[$obsolete]);
        foreach (['title_size', 'subtitle_size', 'chart_title_size'] as $key) {
            if (!isset(self::HEADING_SIZES[(string) $settings[$key]])) $settings[$key] = self::DEFAULTS[$key];
        }
        if (!in_array($settings['chart_title_align'], ['left', 'center', 'right'], true)) $settings['chart_title_align'] = self::DEFAULTS['chart_title_align'];
        if (!in_array($settings['day_corners'], ['square', 'rounded'], true)) $settings['day_corners'] = self::DEFAULTS['day_corners'];
        foreach (self::SHORTCODE_ONLY as $key) $settings[$key] = self::DEFAULTS[$key];
        if (trim((string) $settings['start']) === '') $settings['start'] = self::DEFAULTS['start'];
        if (!in_array($settings['theme'], ['auto', 'light', 'dark', 'custom'], true)) $settings['theme'] = 'auto';
        if ($settings['theme'] !== 'custom') {
            foreach (self::theme_colors($settings['theme']) as $key => $color) $settings[$key] = $color;
        }
        return $settings;
    }

    public static function register_assets(): void {
        $css = dirname(__DIR__) . '/assets/weather.css';
        wp_register_style('gpxrw', plugins_url('assets/weather.css', MAIN_FILE), [],
            VERSION . '-' . substr(hash_file('sha256', $css), 0, 8));
        wp_register_script('gpxrw', plugins_url('assets/weather.js', MAIN_FILE), [], VERSION, true);
    }

    private static function assets(): void {
        self::register_assets();
        wp_enqueue_style('gpxrw');
        wp_enqueue_script('gpxrw');
    }

    public static function menu(): void {
        $page = add_options_page('GPX Route Weather - version ' . VERSION, 'GPX Route Weather', 'manage_options', 'gpx-route-weather', [self::class, 'admin']);
        if ($page) add_action('admin_enqueue_scripts', static function($hook) use ($page): void {
            if ($hook === $page) self::admin_assets();
        });
    }

    public static function admin_assets(): void {
        self::assets();
        wp_enqueue_style('gpxrw-admin', plugins_url('assets/admin.css', MAIN_FILE), [], VERSION);
    }

    public static function ajax_preview(): void {
        if (!current_user_can('manage_options')) wp_send_json_error(Messages::text('unauthorized'), 403);
        check_ajax_referer('gpxrw_preview', 'nonce');
        $allowed = array_diff(array_keys(self::FIELDS), self::GLOBAL_ONLY);
        $attrs = [];
        foreach ($allowed as $key) {
            if (isset($_POST[$key]) && is_string($_POST[$key])) {
                $attrs[$key] = substr(sanitize_text_field(wp_unslash($_POST[$key])), 0, 500);
            }
        }
        $simulation = [];
        foreach (['date', 'start', 'speed'] as $key) {
            $field = 'gpxrw_' . $key;
            if (isset($_POST[$field]) && is_string($_POST[$field])) {
                $simulation[$key] = substr(sanitize_text_field(wp_unslash($_POST[$field])), 0, 250);
            }
        }
        wp_send_json_success(['html' => self::render_shortcode($attrs, $simulation)]);
    }

    public static function ajax_generator_defaults(): void {
        if (!current_user_can('manage_options')) wp_send_json_error(Messages::text('unauthorized'), 403);
        check_ajax_referer('gpxrw_preview', 'nonce');
        wp_send_json_success(['defaults' => self::settings()]);
    }

    public static function action_links(array $actions): array {
        $actions['settings'] = '<a href="' . esc_url(admin_url('options-general.php?page=gpx-route-weather')) .
            '">Réglages</a>';
        return $actions;
    }

    public static function row_meta(array $meta, string $file): array {
        if ($file !== plugin_basename(MAIN_FILE)) return $meta;
        $meta = array_filter($meta, static fn($item) => !str_contains($item, 'https://stavelys.com/gpx-route-weather/'));
        $meta[] = '<a href="https://stavelys.com/gpx-route-weather/">Aller sur le site de l’extension</a>';
        return $meta;
    }

    public static function register_settings(): void {
        register_setting('gpxrw', self::OPTION, ['type' => 'array', 'sanitize_callback' => [self::class, 'sanitize']]);
        register_setting('gpxrw_errors', Messages::OPTION, ['type' => 'array', 'sanitize_callback' => [Messages::class, 'sanitize']]);
    }

    public static function sanitize($raw): array {
        $previous = self::settings();
        $raw = is_array($raw) ? $raw : [];
        $out = $previous;
        foreach (array_keys(self::FIELDS) as $key) {
            if (isset($raw[$key]) && is_scalar($raw[$key])) {
                $out[$key] = sanitize_text_field((string) $raw[$key]);
            }
        }
        foreach (self::SHORTCODE_ONLY as $key) $out[$key] = self::DEFAULTS[$key];
        $out['title'] = trim(substr($out['title'], 0, 120)) ?: self::DEFAULTS['title'];
        $out['days_notice'] = trim(substr($out['days_notice'], 0, 500)) ?: self::DEFAULTS['days_notice'];
        try {
            Ride::settings([], $out, wp_timezone());
        } catch (\RuntimeException $error) {
            add_settings_error(self::OPTION, 'ride', $error->getMessage());
            return $previous;
        }
        foreach ([
            'days' => [1,7], 'forecast_minutes' => [5,180], 'stale_minutes' => [5,720],
            'daily_budget' => [30,10000], 'min_coverage' => [50,100], 'gpx_days' => [1,90],
            'archive_cache' => [7,365], 'archive_years' => [1,20], 'archive_window' => [0,14],
            'before_hours' => [0,6], 'after_hours' => [0,6],
        ] as $key => [$min, $max]) {
            $value = filter_var($out[$key], FILTER_VALIDATE_INT);
            $out[$key] = $value === false ? $previous[$key] : max($min, min($max, $value));
        }
        if (!in_array($out['theme'], ['auto', 'light', 'dark', 'custom'], true)) $out['theme'] = 'auto';
        foreach (['title_size', 'subtitle_size', 'chart_title_size'] as $key) {
            if (!isset(self::HEADING_SIZES[(string) $out[$key]])) $out[$key] = self::DEFAULTS[$key];
        }
        if (!in_array($out['chart_title_align'], ['left', 'center', 'right'], true)) $out['chart_title_align'] = self::DEFAULTS['chart_title_align'];
        if (!in_array($out['corners'], ['square', 'rounded'], true)) $out['corners'] = 'square';
        if (!in_array($out['day_corners'], ['square', 'rounded'], true)) $out['day_corners'] = self::DEFAULTS['day_corners'];
        if (!in_array($out['archive_model'], ['era5', 'era5_seamless'], true)) $out['archive_model'] = 'era5';
        foreach (self::FIELDS as $key => [, $type]) {
            if ($type === 'boolean') $out[$key] = filter_var($out[$key], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
        }
        $out['rain_threshold'] = is_numeric($out['rain_threshold']) ? max(0, min(10, (float) $out['rain_threshold'])) : 0.1;
        foreach (self::COLORS as $key) {
            $out[$key] = sanitize_hex_color($out[$key]) ?: self::DEFAULTS[$key];
        }
        if ($out['theme'] !== 'custom') {
            $palette = self::theme_colors($out['theme']);
            foreach ($palette as $key => $color) $out[$key] = $color;
        }
        $domains = array_map('trim', explode(',', strtolower($out['hosts'])));
        $out['hosts'] = implode(',', array_unique(array_filter($domains,
            static fn($host) => strlen($host) < 254 && preg_match('/^[a-z0-9.-]+$/D', $host))));
        return $out;
    }

    private static function field(string $key, $value, bool $generator = false): void {
        [$label, $type] = self::FIELDS[$key];
        $name = $generator ? $key : self::OPTION . '[' . $key . ']';
        $options = [
            'boolean' => ['true' => 'Oui', 'false' => 'Non'],
            'theme' => ['auto' => 'Automatique', 'light' => 'Clair', 'dark' => 'Foncé', 'custom' => 'Personnalisé'],
            'corners' => ['square' => 'Carrés', 'rounded' => 'Arrondis'],
            'model' => ['era5' => 'ERA5', 'era5_seamless' => 'ERA5 Seamless'],
            'heading' => ['h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5'],
            'align' => ['left' => 'Gauche', 'center' => 'Centré', 'right' => 'Droite'],
        ];
        echo '<label class="gpxrw-field"><span>' . esc_html($label) . '</span>';
        if (isset($options[$type])) {
            echo '<select name="' . esc_attr($name) . '">';
            if ($generator && !in_array($key, self::FIXED_FIELDS, true)) echo '<option value="">Valeur globale</option>';
            foreach ($options[$type] as $choice => $text) {
                echo '<option value="' . esc_attr($choice) . '" ' . selected((string) $value, $choice, false) . '>'
                    . esc_html($text) . '</option>';
            }
            echo '</select>';
        } elseif ($type === 'color') {
            $color = sanitize_hex_color((string) $value) ?: self::DEFAULTS[$key];
            $hex = $color;
            echo '<span class="gpxrw-color-row"><input type="color" value="' . esc_attr($color) . '" data-gpxrw-color-picker aria-label="Sélectionner ' . esc_attr($label) . '">' .
                '<input name="' . esc_attr($name) . '" type="text" inputmode="text" pattern="#[0-9a-fA-F]{6}" value="' . esc_attr($hex) . '"' .
                ' data-gpxrw-color-hex></span>';
        } elseif ($type === 'textarea') {
            echo '<textarea name="' . esc_attr($name) . '" rows="3" maxlength="500">' .
                esc_textarea((string) $value) . '</textarea>';
        } else {
            echo '<input name="' . esc_attr($name) . '" type="' . esc_attr($type) .
                '" value="' . esc_attr((string) $value) . '"' .
                ($key === 'daily_budget' ? ' min="30" max="10000" step="1"' : ($type === 'number' ? ' step="any"' : '')) .
                ($generator && $key === 'gpx' ? ' required' : '') . '>';
        }
        echo '</label>';
    }

    public static function admin(): void {
        if (!current_user_can('manage_options')) wp_die(esc_html(Messages::text('unauthorized')), '', ['response' => 403]);
        $settings = self::settings();
        // Read-only tab selection; administrative changes use checked POST actions.
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Selecting a tab does not modify state.
        $tab = isset($_GET['tab']) && is_string($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'generator';
        if (!in_array($tab, ['generator', 'settings', 'administration', 'help'], true)) $tab = 'generator';
        echo '<div class="wrap gpxrw-admin-page" data-gpxrw-palettes="' .
            esc_attr(wp_json_encode(['auto' => self::theme_colors('auto'), 'light' => self::theme_colors('light'),
                'dark' => self::theme_colors('dark')])) . '"><h1>GPX Route Weather - version ' . esc_html(VERSION) . '</h1>';
        echo '<div class="gpxrw-banner"><img src="' . esc_url(plugins_url('assets/logo.svg', MAIN_FILE)) .
            '" alt="" width="84" height="84"><div><strong>La météo accompagne chaque kilomètre.</strong>' .
            '<p>Prévisions météorologiques pour une trace GPX. Configurez le parcours, copiez le code court et observez le résultat.</p></div>' .
            '<a href="https://stavelys.com/gpx-route-weather/" target="_blank" rel="noopener noreferrer">Découvrir l’extension</a></div>';
        echo '<p class="gpxrw-support-notice">GPX Route Weather est gratuit et open source. ' .
            '<a href="https://ko-fi.com/madebypatrick" target="_blank" rel="noopener noreferrer">Soutenir le développement</a></p>';
        settings_errors();
        // A transfer result is read-only and carries no user supplied text.
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Displaying a status only.
        $transfer = isset($_GET['transfer']) && is_string($_GET['transfer']) ? sanitize_key(wp_unslash($_GET['transfer'])) : '';
        if ($transfer === 'imported') echo '<div class="notice notice-success"><p>Réglages et messages importés.</p></div>';
        if ($transfer === 'invalid') echo '<div class="notice notice-error"><p>Fichier JSON invalide ou incompatible. Aucun réglage n’a été modifié.</p></div>';
        echo '<nav class="nav-tab-wrapper" aria-label="Sections GPX Route Weather">';
        foreach (['generator' => 'Générateur de shortcodes', 'settings' => 'Réglages',
            'administration' => 'Administration', 'help' => 'Aide'] as $slug => $label) {
            $url = add_query_arg(['page' => 'gpx-route-weather', 'tab' => $slug], admin_url('options-general.php'));
            echo '<a class="nav-tab' . ($slug === $tab ? ' nav-tab-active' : '') . '" href="' . esc_url($url) .
                '"' . ($slug === $tab ? ' aria-current="page"' : '') . '>' . esc_html($label) . '</a>';
        }
        echo '</nav>';
        if ($tab === 'generator') self::admin_generator($settings);
        if ($tab === 'settings') self::admin_settings($settings, ['Sortie par défaut', 'Affichage', 'Lignes des mesures horaires']);
        if ($tab === 'administration') {
            self::admin_settings($settings, ['Prévisions', 'Conditions habituelles', 'GPX et cache', 'Textes publics']);
            self::admin_error_messages();
            self::admin_cache();
        }
        if ($tab === 'help') self::admin_help();
        echo '</div>';
    }

    private static function admin_generator(array $settings): void {
        echo '<h2>Générateur de shortcodes</h2><p>Les champs vides conservent les réglages globaux. Saisissez une URL GPX pour afficher le rendu réel du shortcode.</p>';
        echo '<div class="gpxrw-admin"><div class="gpxrw-editor-column"><form data-gpxrw-generator data-gpxrw-defaults="' .
            esc_attr(wp_json_encode($settings)) . '" data-gpxrw-messages="' . esc_attr(wp_json_encode(Messages::all())) .
            '" data-gpxrw-preview-url="' . esc_url(admin_url('admin-ajax.php')) . '" data-gpxrw-preview-nonce="' . esc_attr(wp_create_nonce('gpxrw_preview')) . '">';
        foreach ([
            'Parcours' => ['gpx','date','start','days','speed','duration','pauses',
                'hide_date','hide_start','hide_speed'],
            'Présentation' => ['title','show_title','title_size','title_color','subtitle_size','subtitle_color','chart_title_size','chart_title_color','chart_title_align','show_next_days','show_detail',
                'show_charts','chart_temperature','chart_rain','chart_wind','chart_axis','corners','day_corners',
                'before_hours','after_hours','sunrise','sunset','theme',
                'background','surface','surface_alt','ink','marker_color','chart','chart_alt',
                'chart_temperature_background','chart_rain_background','chart_wind_background',
                'day_border','day_bg','day_ink',
                'day_hover_bg','day_hover_ink','day_active_bg','day_active_ink'],
            'Lignes des mesures horaires' => ['col_phase','col_altitude','col_temperature','col_feels',
                'col_rain','col_probability','col_wind','col_gust','col_effect'],
        ] as $group => $keys) {
            echo '<fieldset class="gpxrw-admin-group"><legend>' . esc_html($group) . '</legend><div class="gpxrw-fields">';
            foreach ($keys as $key) self::field($key, in_array($key, ['gpx', 'date', 'duration', 'pauses'], true) ? '' : $settings[$key], true);
            echo '</div></fieldset>';
        }
        echo '<p><label>Code court <textarea rows="3" readonly data-gpxrw-code></textarea></label></p>' .
            '<button type="button" class="button button-primary" data-gpxrw-copy>Copier le code court</button> ' .
            '<span role="status" data-gpxrw-copy-status></span>' .
            '<p><button type="button" class="button" data-gpxrw-generator-reset>Réinitialiser le générateur</button></p></form></div>' .
            '<div class="gpxrw-preview-column"><p><label>Largeur de l’aperçu <select data-gpxrw-preview-width>' .
            '<option value="wide">Largeur d’article</option><option value="narrow">Colonne étroite</option>' .
            '</select></label></p><p data-gpxrw-preview-status role="status">Saisissez une URL GPX pour afficher le rendu réel du shortcode.</p>' .
            '<div data-gpxrw-preview></div></div></div>';
    }

    private static function admin_settings(array $settings, array $groups): void {
        echo '<h2>Réglages par défaut</h2><form action="options.php" method="post" data-gpxrw-settings data-gpxrw-defaults="' . esc_attr(wp_json_encode($settings)) . '">';
        settings_fields('gpxrw');
        foreach ($groups as $group) {
            $keys = self::GROUPS[$group];
            echo '<fieldset class="gpxrw-admin-group"><legend>' . esc_html($group) . '</legend><div class="gpxrw-fields">';
            foreach ($keys as $key) self::field($key, $settings[$key]);
            if ($group === 'GPX et cache') echo '<p>Le domaine du site est autorisé automatiquement. Séparer les autres domaines par des virgules.</p>';
            if ($group === 'Prévisions') echo '<p>Le budget estime prudemment le coût des requêtes Open-Meteo selon les lieux, les variables et la durée. Il ne couvre pas les appels d’autres applications utilisant la même adresse IP.</p>';
            echo '</div></fieldset>';
        }
        submit_button();
        echo '</form>';
        if (in_array('Sortie par défaut', $groups, true)) {
            self::admin_settings_transfer('settings');
            echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' .
                '<input type="hidden" name="action" value="gpxrw_reset_settings">';
            wp_nonce_field('gpxrw_reset_settings');
            submit_button('Rétablir les valeurs initiales', 'secondary');
            echo '</form>';
        }
    }

    private static function admin_error_messages(): void {
        $messages = Messages::all();
        echo '<h2>Messages d’erreur</h2><p>Modifiez les textes affichés par l’extension. Les champs vides reprennent leur texte initial.</p>' .
            '<form action="options.php" method="post">';
        settings_fields('gpxrw_errors');
        echo '<fieldset class="gpxrw-admin-group"><legend>Messages d’erreur personnalisables</legend><div class="gpxrw-error-fields">';
        foreach (Messages::definitions() as $key => [$label]) {
            echo '<label class="gpxrw-field"><span>' . esc_html($label) . '</span><textarea rows="2" name="' .
                esc_attr(Messages::OPTION . '[' . $key . ']') . '" maxlength="400">' .
                esc_textarea($messages[$key]) . '</textarea></label>';
        }
        echo '</div></fieldset>';
        submit_button('Enregistrer les messages');
        echo '</form>';
        self::admin_settings_transfer('administration');
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' .
            '<input type="hidden" name="action" value="gpxrw_reset_messages">';
        wp_nonce_field('gpxrw_reset_messages');
        submit_button('Rétablir les messages initiaux', 'secondary');
        echo '</form>';
    }

    private static function admin_settings_transfer(string $tab): void {
        echo '<div class="gpxrw-settings-transfer"><form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">' .
            '<input type="hidden" name="action" value="gpxrw_export_settings">';
        wp_nonce_field('gpxrw_export_settings');
        echo '<button type="submit" class="button">Exporter les réglages (JSON)</button></form>' .
            '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" enctype="multipart/form-data">' .
            '<input type="hidden" name="action" value="gpxrw_import_settings">' .
            '<input type="hidden" name="return_tab" value="' . esc_attr($tab) . '">';
        wp_nonce_field('gpxrw_import_settings');
        echo '<label>Fichier JSON <input type="file" name="gpxrw_settings_file" accept=".json,application/json" required></label> ' .
            '<button type="submit" class="button">Importer les réglages</button></form></div>';
    }

    private static function admin_cache(): void {
        echo '<h2>Cache</h2><ul class="gpxrw-cache-list">';
        $found = false;
        foreach (Cache::keys('gpx_') as $key) {
            $entry = Cache::get($key);
            if (!is_array($entry)) continue;
            $found = true;
            echo '<li>' . esc_html($entry['url']) . ' · ' . esc_html(wp_date('d/m/Y H:i', $entry['created'])) . '</li>';
        }
        if (!$found) echo '<li>Aucun GPX en cache.</li>';
        echo '</ul><form method="post" action="' . esc_url(admin_url('admin-post.php')) .
            '"><input type="hidden" name="action" value="gpxrw_clear">';
        wp_nonce_field('gpxrw_clear');
        submit_button('Vider les caches GPX Route Weather', 'secondary');
        echo '</form>';
    }

    private static function admin_help(): void {
        echo '<h2>Utiliser GPX Route Weather</h2><p>Ajoutez un fichier GPX public en HTTPS dans le générateur, choisissez vos paramètres, puis collez le code court dans un bloc « Code court » de l’article. Le parcours et les prévisions sont mis en cache. Open-Meteo reçoit uniquement les coordonnées échantillonnées, jamais le fichier GPX.</p>' .
            '<p>Le générateur affiche le rendu réel du shortcode depuis le GPX saisi. Si la date sort de l’horizon des prévisions, les conditions habituelles sont préparées par des tâches WordPress planifiées. Les URL GPX doivent appartenir au domaine du site ou à un domaine autorisé dans Administration.</p>' .
            '<h2>Paramètres</h2><div class="gpxrw-help-table"><table class="widefat striped"><thead><tr>' .
            '<th>Nom</th><th>Valeur par défaut</th><th>Code court</th><th>Réglages globaux</th></tr></thead><tbody>';
        foreach (self::FIELDS as $key => [$label]) {
            $shortcode = in_array($key, self::GLOBAL_ONLY, true) ? '-' : $key;
            $global = in_array($key, self::SHORTCODE_ONLY, true) ? '-' : $key;
            echo '<tr><th scope="row">' . esc_html($label) . '</th><td>' .
                esc_html((string) (self::DEFAULTS[$key] === '' ? '-' : self::DEFAULTS[$key])) . '</td><td>' . esc_html($shortcode) .
                '</td><td>' . esc_html($global) . '</td></tr>';
        }
        echo '</tbody></table></div><h2>Lire les résultats</h2><p>Le tableau affiche les heures en colonnes et les mesures en lignes. Le lever et le coucher du soleil ont chacun une colonne à leur heure exacte. Faites défiler le tableau horizontalement pour lire la suite du parcours. Le symbole « - » indique une donnée indisponible.</p>' .
            '<p>La direction du vent est relative à la position du cycliste sur le vélo : ↑ de face, ↓ arrière, ← ou → latéral.</p>' .
            '<p>Le thème Automatique utilise les couleurs du thème WordPress lorsque celui-ci expose ses variables de couleur ; sinon, les couleurs de repli du plugin s’appliquent.</p>' .
            '<h2>Utilisation d’Open-Meteo</h2>' .
            '<p>Le serveur WordPress interroge Open-Meteo lorsqu’une prévision manque dans le cache ou doit être actualisée. Il transmet les coordonnées échantillonnées de la trace, les dates et les paramètres météo nécessaires ; il ne transmet ni le fichier GPX original ni les comptes WordPress. Les archives sont également préparées par les tâches planifiées du site. Les résultats sont conservés temporairement dans la base de données du site.</p>' .
            '<p>Les prévisions utilisent <code>api.open-meteo.com</code> et les archives <code>archive-api.open-meteo.com</code>. L’API gratuite d’Open-Meteo est réservée aux usages non commerciaux et soumise à des limites de requêtes. Pour un site commercial, consultez les <a href="https://open-meteo.com/en/terms/" target="_blank" rel="noopener noreferrer">conditions d’utilisation d’Open-Meteo</a> avant d’activer l’extension. En cas de panne météo, le dernier résultat encore utilisable est signalé.</p>';
    }

    public static function admin_clear(): void {
        if (!current_user_can('manage_options')) wp_die(esc_html(Messages::text('unauthorized')), '', ['response' => 403]);
        check_admin_referer('gpxrw_clear');
        Cache::clear();
        wp_safe_redirect(admin_url('options-general.php?page=gpx-route-weather&tab=administration'));
        exit;
    }

    public static function admin_reset_settings(): void {
        if (!current_user_can('manage_options')) wp_die(esc_html(Messages::text('unauthorized')), '', ['response' => 403]);
        check_admin_referer('gpxrw_reset_settings');
        update_option(self::OPTION, self::DEFAULTS);
        wp_safe_redirect(admin_url('options-general.php?page=gpx-route-weather&tab=settings&reset=1'));
        exit;
    }

    public static function admin_reset_messages(): void {
        if (!current_user_can('manage_options')) wp_die(esc_html(Messages::text('unauthorized')), '', ['response' => 403]);
        check_admin_referer('gpxrw_reset_messages');
        update_option(Messages::OPTION, []);
        wp_safe_redirect(admin_url('options-general.php?page=gpx-route-weather&tab=administration&reset_messages=1'));
        exit;
    }

    public static function admin_export_settings(): void {
        if (!current_user_can('manage_options')) wp_die(esc_html(Messages::text('unauthorized')), '', ['response' => 403]);
        check_admin_referer('gpxrw_export_settings');
        $settings = array_intersect_key(self::settings(), array_flip(array_diff(array_keys(self::FIELDS), self::SHORTCODE_ONLY)));
        $json = wp_json_encode([
            'format' => 'gpx-route-weather-settings', 'schema' => 1,
            'settings' => $settings, 'messages' => Messages::all(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!is_string($json)) wp_die('Impossible de préparer le fichier JSON.');
        nocache_headers();
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="gpx-route-weather-settings.json"');
        header('X-Content-Type-Options: nosniff');
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode produces the downloadable JSON document, not HTML.
        echo $json . "\n";
        exit;
    }

    public static function admin_import_settings(): void {
        if (!current_user_can('manage_options')) wp_die(esc_html(Messages::text('unauthorized')), '', ['response' => 403]);
        check_admin_referer('gpxrw_import_settings');
        $return_tab = isset($_POST['return_tab']) && is_string($_POST['return_tab'])
            ? sanitize_key(wp_unslash($_POST['return_tab'])) : 'administration';
        if (!in_array($return_tab, ['settings', 'administration'], true)) $return_tab = 'administration';
        $target = admin_url('options-general.php?page=gpx-route-weather&tab=' . $return_tab);
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validate upload status, size and temporary path before reading.
        $file = isset($_FILES['gpxrw_settings_file']) && is_array($_FILES['gpxrw_settings_file']) ? $_FILES['gpxrw_settings_file'] : [];
        $tmp = isset($file['tmp_name']) && is_string($file['tmp_name']) ? $file['tmp_name'] : '';
        $size = isset($file['size']) ? (int) $file['size'] : 0;
        $valid_file = isset($file['error']) && (int) $file['error'] === UPLOAD_ERR_OK &&
            $size > 0 && $size <= 262144 && $tmp !== '' && is_uploaded_file($tmp);
        $json = $valid_file ? file_get_contents($tmp) : false;
        $data = is_string($json) ? json_decode($json, true) : null;
        $valid_data = is_array($data) && ($data['format'] ?? null) === 'gpx-route-weather-settings' &&
            ($data['schema'] ?? null) === 1 && isset($data['settings'], $data['messages']) &&
            is_array($data['settings']) && is_array($data['messages']);
        if ($valid_data) {
            $allowed = array_diff(array_keys(self::FIELDS), self::SHORTCODE_ONLY);
            $valid_data = !array_diff(array_keys($data['settings']), $allowed) &&
                !array_diff(array_keys($data['messages']), array_keys(Messages::definitions()));
            foreach ($data['settings'] as $value) {
                if (!is_scalar($value)) $valid_data = false;
            }
            foreach ($data['messages'] as $value) {
                if (!is_string($value)) $valid_data = false;
            }
        }
        if (!$valid_data) {
            wp_safe_redirect(add_query_arg('transfer', 'invalid', $target));
            exit;
        }
        $settings = self::sanitize($data['settings']);
        if (get_settings_errors(self::OPTION)) {
            wp_safe_redirect(add_query_arg('transfer', 'invalid', $target));
            exit;
        }
        $messages = Messages::sanitize($data['messages']);
        update_option(self::OPTION, $settings);
        update_option(Messages::OPTION, $messages);
        wp_safe_redirect(add_query_arg('transfer', 'imported', $target));
        exit;
    }

    private static function classes(array $settings): string {
        return 'gpxrw gpxrw-theme-' . $settings['theme'] . ' gpxrw-corners-' . $settings['corners'] .
            ' gpxrw-day-corners-' . $settings['day_corners'] .
            (self::shown($settings, 'show_title') ? '' : ' gpxrw-no-title');
    }

    private static function theme_colors(string $theme): array {
        $colors = [];
        foreach (self::COLORS as $key) $colors[$key] = self::DEFAULTS[$key];
        return $theme === 'dark' ? self::DARK_COLORS : $colors;
    }

    private static function palette(array $settings): string {
        $css = '';
        $colors = $settings['theme'] === 'custom' ? $settings : self::theme_colors($settings['theme']);
        foreach (self::COLORS as $key) {
            if ($settings['theme'] === 'auto') continue;
            $value = sanitize_hex_color($colors[$key]) ?: self::DEFAULTS[$key];
            $css .= '--gpxrw-' . $key . ':' . $value . ';';
        }
        foreach (['title_size', 'subtitle_size', 'chart_title_size'] as $key) {
            $css .= '--gpxrw-' . str_replace('_', '-', $key) . ':' . self::HEADING_SIZES[$settings[$key]] . ';';
        }
        $css .= '--gpxrw-chart-title-align:' . $settings['chart_title_align'] . ';';
        return ' style="' . esc_attr($css) . '"';
    }

    private static function display_settings(array $attrs, array $settings): array {
        // Existing shortcodes may still use the former color key.
        if (isset($attrs['accent']) && !isset($attrs['marker_color'])) $attrs['marker_color'] = $attrs['accent'];
        $overrides = [];
        foreach ($attrs as $key => $value) {
            if (!array_key_exists($key, self::FIELDS) || in_array($key, self::GLOBAL_ONLY, true) || !is_scalar($value)) continue;
            if ((string) $value === '' && !in_array($key, self::SHORTCODE_ONLY, true)) continue;
            $settings[$key] = sanitize_text_field((string) $value);
            $overrides[] = $key;
        }
        $settings['title'] = trim(substr($settings['title'], 0, 120)) ?: self::DEFAULTS['title'];
        foreach (self::FIELDS as $key => [, $type]) {
            if ($type === 'boolean') $settings[$key] = filter_var($settings[$key], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
        }
        foreach (['before_hours', 'after_hours'] as $key) $settings[$key] = max(0, min(6, (int) $settings[$key]));
        foreach (['title_size', 'subtitle_size', 'chart_title_size'] as $key) {
            if (!isset(self::HEADING_SIZES[(string) $settings[$key]])) $settings[$key] = self::DEFAULTS[$key];
        }
        if (!in_array($settings['chart_title_align'], ['left', 'center', 'right'], true)) $settings['chart_title_align'] = self::DEFAULTS['chart_title_align'];
        if (!in_array($settings['corners'], ['square', 'rounded'], true)) $settings['corners'] = 'square';
        if (!in_array($settings['day_corners'], ['square', 'rounded'], true)) $settings['day_corners'] = self::DEFAULTS['day_corners'];
        if (!in_array($settings['theme'], ['auto', 'light', 'dark', 'custom'], true)) $settings['theme'] = 'auto';
        foreach (self::COLORS as $key) {
            $settings[$key] = sanitize_hex_color($settings[$key]) ?: self::DEFAULTS[$key];
        }
        if ($settings['theme'] !== 'custom' && array_intersect(self::COLORS, $overrides)) {
            $settings['theme'] = 'custom';
        }
        return $settings;
    }

    private static function shown(array $settings, string $key): bool {
        return $settings[$key] === 'true';
    }

    private static function format($value, string $unit = '', int $decimals = 0): string {
        return $value === null ? '-' : number_format_i18n((float) $value, $decimals) . $unit;
    }

    private static function when(int $time, \DateTimeZone $zone, string $format = 'H:i'): string {
        return (new \DateTimeImmutable('@' . $time))->setTimezone($zone)->format($format);
    }

    private static function day_label(\DateTimeImmutable $day): string {
        return wp_date('l j F', $day->getTimestamp(), $day->getTimezone());
    }

    private static function overrides(array $attrs, array $settings, string $instance, ?array $simulation = null): array {
        // Public, read-only simulation parameters are validated before use.
        if ($simulation === null) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Visitors can share a simulation URL without a session nonce.
            $token = isset($_GET['gpxrw']) && is_string($_GET['gpxrw']) ? sanitize_key(wp_unslash($_GET['gpxrw'])) : '';
            if ($token !== $instance) return $attrs;
        }
        foreach (['date', 'start', 'speed', 'duration', 'pauses'] as $key) {
            if (isset(self::FIXED_FIELDS[$key]) && self::shown($settings, self::FIXED_FIELDS[$key])) continue;
            if ($simulation !== null) {
                if (isset($simulation[$key])) $attrs[$key] = $simulation[$key];
                continue;
            }
            $field = 'gpxrw_' . $key;
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This GET value only changes the visitor's displayed simulation.
            if (isset($_GET[$field]) && is_string($_GET[$field])) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only input is sanitized and later validated by Ride::settings().
                $attrs[$key] = substr(sanitize_text_field(wp_unslash($_GET[$field])), 0, 250);
            }
        }
        return $attrs;
    }

    public static function shortcode($attrs = []): string {
        $attrs = is_array($attrs) ? $attrs : [];
        return self::render_shortcode($attrs);
    }

    private static function render_shortcode(array $attrs, ?array $simulation = null): string {
        static $index = 0;
        $instance = (string) (++$index);
        self::assets();
        $settings = self::display_settings($attrs, self::settings());
        $zone = wp_timezone();
        $heading = $settings['title_size'];
        $out = '<section class="' . esc_attr(self::classes($settings)) . '" id="gpxrw-' . $instance . '"'
            . self::palette($settings) . ' aria-label="' . esc_attr($settings['title']) . '">';
        if (self::shown($settings, 'show_title')) {
            $out .= '<header><' . $heading . ' class="wp-block-heading gpxrw-title">' .
                esc_html($settings['title']) . '</' . $heading . '></header>';
        }
        try {
            $base = Ride::settings($attrs, $settings, $zone);
            $options = Ride::settings(self::overrides($attrs, $settings, $instance, $simulation), $settings, $zone);
            // Visitor dates are limited to the days published by this shortcode.
            if ($options['date'] < $base['date'] || $options['date'] >= $base['date']->modify('+' . $base['days'] . ' days')) {
                $options['date'] = $base['date'];
            }
            $route = Weather::route($options['gpx'], $settings);
            $plan = Ride::schedule($route, $options, $options['date'], $options['start'] ?: '08:00');
        } catch (\RuntimeException $error) {
            return $out . '<p role="status">' . esc_html($error->getMessage()) .
                '</p></section>';
        }
        $today = new \DateTimeImmutable('today', $zone);
        $horizon = (new \DateTimeImmutable('today', new \DateTimeZone('UTC')))->modify('+' . Weather::HORIZON . ' days');
        $out .= self::simulation($base, $options, $instance, $settings);
        if ($options['date'] >= $today->modify('-1 day') && $options['date'] < $horizon) {
            if ($plan['end'] >= $horizon->getTimestamp()) {
                $out .= self::history($route, $options, $settings, Messages::text('forecast_future'));
            } else {
                $forecast = Weather::forecast($route, $settings);
                if (is_wp_error($forecast)) {
                    $out .= '<p role="status">' . esc_html($forecast->get_error_message()) . '</p>';
                } else {
                    $out .= self::render_forecast($route, $plan, $options, $forecast, $settings, $horizon, $base['date'], $instance);
                }
            }
        } elseif ($options['date'] >= $horizon) {
            $out .= self::history($route, $options, $settings, Messages::text('forecast_future'));
        } else {
            $out .= '<p>' . esc_html(Messages::text('forecast_past')) . '</p>';
        }
        $credit = '<footer>Données météo · <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer">Open-Meteo</a>';
        if (self::shown($settings, 'show_brand')) {
            $credit .= ' · <a href="https://stavelys.com/gpx-route-weather/" target="_blank" rel="noopener noreferrer">GPX Route Weather · (c) Stavelys</a>';
        }
        return $out . $credit . '</footer></section>';
    }

    private static function simulation(array $base, array $options, string $instance, array $settings): string {
        if (self::shown($settings, 'hide_date') && self::shown($settings, 'hide_start') && self::shown($settings, 'hide_speed')) return '';
        $out = '<form class="gpxrw-sim" method="get" action="#gpxrw-' . $instance .'" data-gpxrw-auto-submit>
          <input type="hidden" name="gpxrw" value="' . $instance . '"><div class="gpxrw-fields">';
        // Keep scalar routing parameters used by pretty and plain WordPress permalinks.
        foreach (['p', 'page_id', 'preview', 'preview_id', 'preview_nonce'] as $key) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Preserve read-only permalink parameters in the simulation form.
            if (isset($_GET[$key]) && is_string($_GET[$key])) {
                $out .= '<input type="hidden" name="' . esc_attr($key) . '" value="' .
                    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Escaped read-only permalink value.
                    esc_attr(sanitize_text_field(wp_unslash($_GET[$key]))) . '">';
            }
        }
        if (!self::shown($settings, 'hide_date')) {
            $out .= '<label class="gpxrw-field"><span>Date</span><select name="gpxrw_date">';
            for ($i = 0; $i < $base['days']; ++$i) {
                $day = $base['date']->modify('+' . $i . ' days');
                $out .= '<option value="' . $day->format('Y-m-d') . '" ' .
                    selected($day->format('Y-m-d'), $options['date']->format('Y-m-d'), false) . '>' .
                    esc_html(self::day_label($day)) . '</option>';
            }
            $out .= '</select></label>';
        }
        foreach ([
            'start' => ['Heure de départ', 'time', $options['start']],
            'speed' => ['Vitesse moyenne (km/h)', 'number', $options['speed']],
        ] as $key => [$label, $type, $value]) {
            if (self::shown($settings, self::FIXED_FIELDS[$key])) continue;
            $out .= '<label class="gpxrw-field"><span>' . esc_html($label) . '</span><input name="gpxrw_' .
                $key . '" type="' . $type . '" value="' . esc_attr((string) $value) . '"' .
                ($type === 'number' ? ' step="any"' : '') . '></label>';
        }
        return $out . '</div></form>';
    }

    private static function render_forecast(array $route, array $plan, array $options, array $forecast, array $settings, \DateTimeImmutable $horizon, \DateTimeImmutable $anchor, string $instance): string {
        $zone = $options['date']->getTimezone();
        $series = $forecast['series'];
        $rows = self::hourly_rows($route, $plan, $series, $options, $settings);
        $out = '';
        if (!empty($forecast['stale'])) $out .= '<p role="status">' . esc_html(Messages::text('forecast_stale')) . '</p>';
        if (self::shown($settings, 'show_charts')) $out .= self::charts($rows, $zone, $settings);
        $out .= self::timeline($rows, $series, $options, $zone, $settings);
        if (self::shown($settings, 'show_next_days') && !self::shown($settings, 'hide_date') && !self::shown($settings, 'hide_start')) {
            $out .= self::next_days($route, $options, $series, $settings, $horizon, $anchor, $instance);
        }
        return $out;
    }

    private static function hourly_rows(array $route, array $plan, array $series, array $options, array $settings): array {
        $hour = HOUR_IN_SECONDS;
        $first = $route['points'][0];
        $last = end($route['points']);
        $rows = [];
        if ($options['start'] === '') {
            $begin = $options['date']->getTimestamp();
            $end = $options['date']->modify('+1 day')->getTimestamp() - $hour;
            for ($time = $begin; $time <= $end; $time += $hour) {
                $rows[] = Weather::point($series[0], $first, $time) + ['phase' => 'Point de départ'];
            }
            return $rows;
        }
        $begin = (int) floor($plan['start'] / $hour) * $hour - (int) $settings['before_hours'] * $hour;
        $end = (int) ceil($plan['end'] / $hour) * $hour + (int) $settings['after_hours'] * $hour;
        $points = $plan['points'];
        $last_index = count($points) - 1;
        $index = 0;
        for ($time = $begin; $time <= $end; $time += $hour) {
            if ($time < $plan['start']) {
                $rows[] = Weather::point($series[0], $first, $time) + ['phase' => 'Avant le départ'];
                continue;
            }
            if ($time > $plan['end']) {
                $rows[] = Weather::point($series[$last_index], $last, $time) + ['phase' => 'Après l’arrivée'];
                continue;
            }
            while ($index < $last_index - 1 && $points[$index + 1]['time'] < $time) ++$index;
            $a = $points[$index];
            $b = $points[min($last_index, $index + 1)];
            $fraction = $b['time'] === $a['time'] ? 0 : max(0, min(1, ($time - $a['time']) / ($b['time'] - $a['time'])));
            $point = $a;
            $point['km'] = $a['km'] + ($b['km'] - $a['km']) * $fraction;
            if ($a['alt'] !== null && $b['alt'] !== null) $point['alt'] = $a['alt'] + ($b['alt'] - $a['alt']) * $fraction;
            $nearest = $fraction < 0.5 ? $index : min($last_index, $index + 1);
            $rows[] = Weather::point($series[$nearest], $point, $time) + ['phase' => 'Sortie'];
        }
        return $rows;
    }

    private static function timeline(array $rows, array $series, array $options, \DateTimeZone $zone, array $settings): string {
        if (!$rows) return '';
        $start = $rows[0]['time'];
        $end = end($rows)['time'];
        $columns = [];
        foreach ($rows as $row) $columns[] = ['kind' => 'hour', 'time' => $row['time'], 'row' => $row];
        foreach (['sunrise' => ['Lever du soleil', $series[0]],
            'sunset' => ['Coucher du soleil', end($series)]] as $kind => [$label, $place]) {
            if (!$options[$kind]) continue;
            foreach (($place['daily'][$kind] ?? []) as $time) {
                if (!is_numeric($time) || $time < $start || $time > $end) continue;
                $columns[] = ['kind' => $kind, 'time' => (int) $time, 'label' => $label];
            }
        }
        usort($columns, static fn($a, $b) => $a['time'] <=> $b['time'] ?: strcmp($a['kind'], $b['kind']));
        $specs = [];
        if (self::shown($settings, 'show_detail')) {
            if (self::shown($settings, 'col_temperature')) $specs['temperature'] = 'Température moyenne';
            if (self::shown($settings, 'col_feels')) $specs['feels'] = 'Ressenti';
            if (self::shown($settings, 'col_rain') || self::shown($settings, 'col_probability')) $specs['rain_risk'] = 'Pluie / risque';
            if (self::shown($settings, 'col_wind') || self::shown($settings, 'col_gust')) $specs['wind_gust'] = 'Vent / rafales';
            if (self::shown($settings, 'col_phase')) $specs['phase'] = 'Distance';
            if (self::shown($settings, 'col_altitude')) $specs['altitude'] = 'Altitude';
            if (self::shown($settings, 'col_effect')) $specs['effect'] = 'Direction du vent';
        }
        $out = '<div class="gpxrw-timeline" role="group" aria-label="Conditions météo heure par heure">' .
            '<div class="gpxrw-timeline-scroll" role="region" aria-label="Tableau météo horaire" tabindex="0">' .
            '<table class="gpxrw-hour-table" style="min-width:' . (128 + count($columns) * 112) . 'px">' .
            '<colgroup><col class="gpxrw-label-col">';
        foreach ($columns as $_) $out .= '<col class="gpxrw-data-col">';
        $out .= '</colgroup><thead><tr><th scope="col">Heure</th>';
        foreach ($columns as $column) {
            $out .= '<th scope="col">' . esc_html(self::when($column['time'], $zone)) . '</th>';
        }
        $out .= '</tr></thead><tbody><tr><th scope="row">Conditions</th>';
        foreach ($columns as $column) {
            if ($column['kind'] === 'hour') $icon = self::icon($column['row']);
            else {
                $url = plugins_url('assets/icons/' . $column['kind'] . '.svg', MAIN_FILE);
                $icon = '<img class="gpxrw-icon gpxrw-solar-icon" src="' . esc_url($url) .
                    '" width="40" height="40" alt="' . esc_attr($column['label']) . '" title="' .
                    esc_attr($column['label'] . ' à ' . self::when($column['time'], $zone)) . '">';
            }
            $out .= '<td>' . $icon . '</td>';
        }
        $out .= '</tr>';
        foreach ($specs as $key => $label) {
            $out .= '<tr><th scope="row">' . esc_html($label) . '</th>';
            foreach ($columns as $column) {
                $value = $column['kind'] === 'hour' ? self::hour_value($column['row'], $key, $settings) : '';
                $out .= '<td>' . $value . '</td>';
            }
            $out .= '</tr>';
        }
        return $out . '</tbody></table></div></div>';
    }

    private static function hour_value(array $row, string $key, array $settings): string {
        if ($key === 'temperature') return esc_html(self::format($row['temperature'], ' °C', 1));
        if ($key === 'feels') return esc_html(self::format($row['feels'], ' °C', 1));
        if ($key === 'phase') return $row['phase'] === 'Sortie' ? esc_html(self::format($row['km'], ' km', 1)) : '-';
        if ($key === 'altitude') return esc_html(self::format($row['alt'], ' m'));
        if ($key === 'effect') return self::detail_value($row, 'effect');
        if ($key === 'rain_risk') {
            $parts = [];
            if (self::shown($settings, 'col_probability')) $parts[] = self::format($row['probability'], ' %');
            if (self::shown($settings, 'col_rain')) $parts[] = self::format($row['rain'], ' mm', 1);
            return esc_html(implode(' · ', $parts));
        }
        if ($key === 'wind_gust') {
            $parts = [];
            if (self::shown($settings, 'col_wind')) $parts[] = self::format($row['wind'], ' km/h');
            if (self::shown($settings, 'col_gust')) $parts[] = self::format($row['gust'], ' km/h');
            return esc_html(implode(' / ', $parts));
        }
        return '';
    }

    private static function icon(array $row): string {
        if ($row['code'] === null) return '<span aria-label="Conditions indisponibles">-</span>';
        $name = (string) (int) $row['code'];
        if (!in_array($name, ['0','1','2','3','45','48','51','53','55','56','57','61','63','65','66','67',
            '71','73','75','77','80','81','82','85','86','95','96','97','99'], true)) return '<span>-</span>';
        $labels = [
            '0' => 'Ciel dégagé', '1' => 'Peu nuageux', '2' => 'Partiellement nuageux', '3' => 'Couvert',
            '45' => 'Brouillard', '48' => 'Brouillard givrant',
            '51' => 'Bruine', '53' => 'Bruine', '55' => 'Bruine', '56' => 'Bruine verglaçante',
            '57' => 'Bruine verglaçante', '61' => 'Pluie', '63' => 'Pluie', '65' => 'Pluie forte',
            '66' => 'Pluie verglaçante', '67' => 'Pluie verglaçante', '71' => 'Neige', '73' => 'Neige',
            '75' => 'Neige forte', '77' => 'Grains de neige', '80' => 'Averses', '81' => 'Averses',
            '82' => 'Fortes averses', '85' => 'Averses de neige', '86' => 'Averses de neige',
            '95' => 'Orage', '96' => 'Orage avec grêle', '97' => 'Orage', '99' => 'Orage avec grêle',
        ];
        $label = $labels[$name];
        if (in_array($name, ['0','1','2'], true) && $row['is_day'] === null) return esc_html($label);
        if (in_array($name, ['0','1','2'], true) && $row['is_day'] === 0.0) {
            $name = 'night-' . $name;
            $label .= ' (nuit)';
        }
        $url = plugins_url('assets/icons/' . $name . '.svg', MAIN_FILE);
        return '<img class="gpxrw-icon" src="' . esc_url($url) . '" width="32" height="32" alt="' . esc_attr($label) . '" title="' . esc_attr($label) . '">';
    }

    private static function detail_value(array $row, string $key): string {
        if ($key === 'phase') return esc_html($row['phase'] .
            ($row['phase'] === 'Sortie' ? ' · ' . self::format($row['km'], '', 1) : ''));
        if ($key === 'effect') {
            if ($row['headwind'] === null || $row['crosswind'] === null) return '-';
            $cross = abs($row['crosswind']) > abs($row['headwind']);
            $arrow = $cross ? ($row['crosswind'] < 0 ? '←' : '→') : ($row['headwind'] < 0 ? '↓' : '↑');
            $label = $cross ? 'Vent latéral' : ($row['headwind'] < 0 ? 'Vent arrière' : 'Vent de face');
            $strength = $cross ? abs($row['crosswind']) : abs($row['headwind']);
            return '<span class="gpxrw-wind-arrow" title="' . esc_attr($label) .
                '" aria-label="' . esc_attr($label . ' · ' . self::format($strength, ' km/h', 1)) .
                '">' . $arrow . '</span>';
        }
        $field = $key === 'altitude' ? 'alt' : $key;
        return esc_html(self::format($row[$field], '', $key === 'rain' ? 1 : 0));
    }

    private static function charts(array $rows, \DateTimeZone $zone, array $settings): string {
        $out = '<div class="gpxrw-charts">';
        $start = $rows[0]['time'];
        $span = max(1, end($rows)['time'] - $start);
        foreach ([
            'chart_temperature' => ['Température (°C)', ['temperature' => 'Température', 'feels' => 'Ressenti']],
            'chart_rain' => ['Pluie (mm)', ['rain' => 'Quantité']],
            'chart_wind' => ['Vent (km/h)', ['wind' => 'Vent moyen', 'gust' => 'Rafales']],
        ] as $option => [$title, $fields]) {
            if (!self::shown($settings, $option)) continue;
            $values = [];
            foreach ($fields as $field => $label) {
                $values = array_merge($values, array_filter(array_column($rows, $field), 'is_numeric'));
            }
            if (!$values) continue;
            $min = min($values);
            $max = max($values);
            $left = self::shown($settings, 'chart_axis') ? 52 : 12;
            $width = 308 - $left;
            $points = [];
            foreach ($rows as $row) {
                $point = ['x' => round($left + $width * ($row['time'] - $start) / $span, 1),
                    'time' => self::when($row['time'], $zone), 'values' => []];
                foreach ($fields as $field => $label) {
                    $unit = in_array($field, ['temperature', 'feels'], true) ? ' °C' : ($field === 'rain' ? ' mm' : ' km/h');
                    $point['values'][] = $label . ' : ' . self::format($row[$field], $unit, $field === 'rain' ? 1 : 0);
                }
                $points[] = $point;
            }
            $out .= '<figure class="gpxrw-chart-' . esc_attr(substr($option, 6)) . '" data-gpxrw-chart-points="' . esc_attr(wp_json_encode($points)) .
                '"><figcaption>' . esc_html($title) . '</figcaption><svg viewBox="0 0 320 88" aria-hidden="true">';
            if (self::shown($settings, 'chart_axis')) {
                $out .= '<path class="gpxrw-axis" d="M46,12 V76 H308"/>';
                foreach ([[1, 12], [0.5, 44], [0, 76]] as [$fraction, $y]) {
                    $value = $min + (float) $fraction * ($max - $min);
                    $out .= '<text x="43" y="' . $y . '" text-anchor="end" class="gpxrw-axis-label">' .
                        esc_html(self::format($value, '', 1)) . '</text>';
                }
            }
            $index = 0;
            foreach ($fields as $field => $label) {
                $parts = [];
                $segment = '';
                foreach ($rows as $row) {
                    if ($row[$field] === null) {
                        if ($segment !== '') $parts[] = $segment;
                        $segment = '';
                        continue;
                    }
                    $x = $left + $width * ($row['time'] - $start) / $span;
                    $y = 76 - 64 * ($row[$field] - $min) / max(0.1, $max - $min);
                    $segment .= ($segment === '' ? 'M' : ' L') . round($x, 1) . ',' . round($y, 1);
                }
                if ($segment !== '') $parts[] = $segment;
                foreach ($parts as $d) $out .= '<path class="gpxrw-line-' . $index . '" d="' . esc_attr($d) . '"/>';
                ++$index;
            }
            $out .= '<line class="gpxrw-chart-guide" x1="0" x2="0" y1="12" y2="76" hidden></line>' .
                '</svg><div class="gpxrw-chart-tooltip" role="status" hidden></div><p><span>' . esc_html(self::when($start, $zone)) . '</span><span>' .
                esc_html(implode(' · ', $fields)) . '</span><span>' . esc_html(self::when($start + $span, $zone)) . '</span></p></figure>';
        }
        return $out . '</div>';
    }

    private static function next_days(array $route, array $options, array $series, array $settings, \DateTimeImmutable $horizon, \DateTimeImmutable $anchor, string $instance): string {
        if ($options['days'] < 2) return '';
        $limit = $anchor->modify('+' . $options['days'] . ' days');
        if ($options['date']->modify('+1 day') >= $limit) return '';
        $choices = '';
        for ($day = $options['date']->modify('+1 day'); $day < $limit; $day = $day->modify('+1 day')) {
            if ($day >= $horizon) break;
            $best = null;
            for ($hour = 6; $hour <= 16; ++$hour) {
                $start = sprintf('%02d:00', $hour);
                $plan = Ride::schedule($route, $options, $day, $start);
                if ($plan['end'] >= $horizon->getTimestamp()) continue;
                $score = Weather::score(Weather::ride_rows($plan, $series), $settings['min_coverage']);
                if ($score && (!$best || $score['value'] < $best['value'])) $best = $score + ['start' => $start];
            }
            if ($best) {
                $query = ['gpxrw' => $instance, 'gpxrw_date' => $day->format('Y-m-d'),
                    'gpxrw_start' => $best['start'], 'gpxrw_speed' => (string) $options['speed'],
                    'gpxrw_pauses' => $options['pause_spec']];
                if ($options['duration'] !== null) $query['gpxrw_duration'] = (string) $options['duration'];
                $url = add_query_arg($query, get_permalink(get_queried_object_id()) ?: home_url('/')) . '#gpxrw-' . $instance;
                $choices .= '<li><a class="gpxrw-day-choice" href="' . esc_url($url) . '"><strong>' .
                    esc_html(self::day_label($day)) . '</strong><span>' . esc_html($best['start']) . '</span></a></li>';
            }
        }
        return $choices === '' ? '' : '<h3>Meilleurs autres créneaux possibles</h3><ul class="gpxrw-days">' . $choices .
            '</ul><p class="gpxrw-days-notice">' . esc_html($settings['days_notice']) . '</p>';
    }

    private static function history(array $route, array $options, array $settings, string $intro): string {
        [$available, $pending] = Weather::request_archive($route, $settings, $options['date']);
        $out = '<div class="gpxrw-history"' . ($pending ? ' data-gpxrw-history-pending' : '') .
            '><p role="status">' . esc_html($intro) . '</p><p>Voici les conditions habituelles de cette période pour ce parcours :</p>';
        if (!$available) return $out . '<p>' . ($pending ? 'Les archives sont en cours de préparation (0/' .
            (int) $settings['archive_years'] . ' années).' : esc_html(Messages::text('archive_unavailable'))) . '</p></div>';
        $history = Weather::summarize_history($route, $options, $settings, $available);
        $rain = $history['rain'] === null ? Messages::text('history_insufficient') : self::format(100 * $history['rain'], ' %', 1);
        $temperatures = $history['low'] === null || $history['high'] === null
            ? Messages::text('history_insufficient')
            : self::format($history['low'], ' °C', 1) . ' à ' . self::format($history['high'], ' °C', 1);
        $out .= '<ul class="gpxrw-history-summary"><li><strong>Probabilité de pluie sur la sortie :</strong> ' .
            esc_html($rain) . '</li><li><strong>Températures typiques :</strong> ' .
            esc_html($temperatures) . '</li></ul>';
        return $out . '</div>';
    }
}
