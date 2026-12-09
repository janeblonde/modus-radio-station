<?php

/**
 * Automatic updates from the plugin's GitHub repository.
 *
 * Each site sees new versions on its normal Plugins screen. A version is
 * "released" by publishing a GitHub release whose tag is the version number
 * (see README.md).
 *
 * The repository is private, so every site needs a read-only GitHub token in
 * wp-config.php:
 *
 *     define('MODUS_RADIO_STATION_GITHUB_TOKEN', 'github_pat_...');
 *
 * Without the token the plugin works normally but never finds updates.
 */

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('MODUS_RADIO_STATION_GITHUB_TOKEN') || !MODUS_RADIO_STATION_GITHUB_TOKEN) {
    return;
}

require_once RADIO_STATION_PLUGIN_DIR . 'plugin-update-checker/plugin-update-checker.php';

$radio_station_update_checker = PucFactory::buildUpdateChecker(
    'https://github.com/janeblonde/modus-radio-station/',
    RADIO_STATION_PLUGIN_FILE,
    RADIO_STATION_PLUGIN_NAME
);
$radio_station_update_checker->setBranch('main');
$radio_station_update_checker->setAuthentication(MODUS_RADIO_STATION_GITHUB_TOKEN);
