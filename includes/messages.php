<?php

namespace Stavelys\GPXRouteWeather;

final class Messages {
    public const OPTION = 'gpxrw_error_messages';

    private const DEFINITIONS = [
        'unauthorized' => ['Accès refusé', 'Action non autorisée.'],
        'date_invalid' => ['Date invalide', 'Date invalide. Format attendu AAAA-MM-JJ.'],
        'start_invalid' => ['Heure invalide', 'Heure de départ invalide. Format attendu HH:MM.'],
        'days_invalid' => ['Nombre de jours invalide', 'Le nombre de jours doit être compris entre 1 et 7.'],
        'speed_invalid' => ['Vitesse hors limites', 'Vitesse hors limites.'],
        'duration_out_of_range' => ['Durée hors limites', 'Durée hors limites.'],
        'too_many_pauses' => ['Trop de pauses', 'Au maximum vingt pauses.'],
        'pauses_invalid' => ['Pauses invalides', 'Pauses invalides. Exemple : 25:10,72.5:15.'],
        'distance_invalid' => ['Kilomètre hors limites', 'Kilomètre hors limites.'],
        'pause_invalid' => ['Pause hors limites', 'Pause hors limites.'],
        'latitude_invalid' => ['Latitude hors limites', 'Latitude hors limites.'],
        'longitude_invalid' => ['Longitude hors limites', 'Longitude hors limites.'],
        'boolean_invalid' => ['Paramètre booléen invalide', 'Paramètre booléen invalide : {name}.'],
        'php_extensions_missing' => ['Extensions PHP manquantes', 'Les extensions PHP DOM et libxml sont nécessaires.'],
        'gpx_invalid' => ['Fichier GPX invalide', 'GPX vide, trop volumineux ou non autorisé.'],
        'gpx_document_invalid' => ['Document GPX invalide', 'Le document reçu n’est pas un GPX valide.'],
        'gpx_no_track' => ['Trace absente', 'Le GPX ne contient pas de trace.'],
        'gpx_too_many_points' => ['Trop de points GPX', 'Le GPX contient trop de points.'],
        'gpx_no_route' => ['Trajet inexploitable', 'Le GPX ne contient pas de trajet exploitable.'],
        'dst_invalid' => ['Heure locale indisponible', 'Cette heure locale est indisponible après le changement d’heure.'],
        'pause_outside' => ['Pause hors parcours', 'Une pause est en dehors du parcours.'],
        'ride_duration_invalid' => ['Durée de sortie invalide', 'La durée doit dépasser celle des pauses et la sortie doit tenir en 72 heures.'],
        'gpx_fetch_failed' => ['Lecture du GPX impossible', 'Impossible de lire le fichier GPX.'],
        'gpx_source_invalid' => ['Adresse GPX non autorisée', 'Le GPX doit utiliser une URL HTTPS sur un domaine autorisé.'],
        'gpx_public_required' => ['Adresse GPX non publique', 'Le GPX doit utiliser une URL HTTPS publique.'],
        'quota_reached' => ['Quota local atteint', 'Quota météo local atteint.'],
        'provider_unavailable' => ['Service météo indisponible', 'Les données Open-Meteo sont indisponibles.'],
        'provider_incomplete' => ['Réponse météo incomplète', 'Réponse météo incomplète.'],
        'hourly_unavailable' => ['Série horaire absente', 'Série horaire indisponible.'],
        'forecast_future' => ['Date future sans prévisions', 'Les prévisions météorologiques sont encore indisponibles pour cette date.'],
        'forecast_past' => ['Date passée', 'Cette date est passée : les prévisions météorologiques ne sont plus disponibles.'],
        'forecast_stale' => ['Prévision ancienne', 'Dernière prévision disponible, actualisation momentanément indisponible.'],
        'archive_unavailable' => ['Archives indisponibles', 'Archives indisponibles.'],
        'history_insufficient' => ['Historique insuffisant', 'Données insuffisantes'],
        'preview_unavailable' => ['Aperçu impossible', 'Aperçu indisponible. Réessayez.'],
        'preview_failed' => ['Échec de l’aperçu', 'Aperçu indisponible. Vérifiez le GPX et réessayez.'],
        'shortcode_invalid' => ['Paramètre du shortcode invalide', 'Retirer les guillemets et crochets des paramètres.'],
        'preview_input_invalid' => ['Paramètres de l’aperçu invalides', 'Corrigez les paramètres pour afficher le rendu.'],
        'copy_failed' => ['Copie impossible', 'Copiez le texte sélectionné.'],
    ];

    public static function definitions(): array {
        return self::DEFINITIONS;
    }

    public static function all(): array {
        $saved = get_option(self::OPTION, null);
        if ($saved === null) {
            $legacy = get_option('wpgpxw_error_messages', null);
            if (is_array($legacy)) {
                add_option(self::OPTION, $legacy, '', false);
                $saved = $legacy;
            }
        }
        $saved = (array) $saved;
        $messages = [];
        foreach (self::DEFINITIONS as $key => [, $default]) {
            $messages[$key] = isset($saved[$key]) && is_string($saved[$key]) && trim($saved[$key]) !== ''
                ? $saved[$key] : $default;
        }
        return $messages;
    }

    public static function text(string $key, array $values = []): string {
        $messages = self::all();
        if (!isset($messages[$key])) return '';
        $replacements = [];
        foreach ($values as $name => $value) {
            $replacements['{' . $name . '}'] = (string) $value;
        }
        return strtr($messages[$key], $replacements);
    }

    public static function sanitize($raw): array {
        $raw = is_array($raw) ? $raw : [];
        $messages = [];
        foreach (self::DEFINITIONS as $key => [, $default]) {
            $value = isset($raw[$key]) && is_string($raw[$key]) ? sanitize_text_field($raw[$key]) : '';
            $messages[$key] = trim(substr($value, 0, 400)) ?: $default;
        }
        return $messages;
    }
}
