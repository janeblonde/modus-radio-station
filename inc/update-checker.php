<?php

/**
 * Automatic updates from the plugin's public GitHub repository.
 *
 * Each site sees new versions on its normal Plugins screen. A version is
 * released by publishing a GitHub release whose tag is the version number
 * (see README.md). No per-site setup is needed.
 *
 * Optional: a site can define MODUS_RADIO_STATION_GITHUB_TOKEN in wp-config.php
 * to authenticate its requests, which only matters if the repository is ever
 * made private again or a host hits GitHub's anonymous rate limit.
 */

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

if (!defined('ABSPATH')) {
    exit;
}

require_once RADIO_STATION_PLUGIN_DIR . 'plugin-update-checker/plugin-update-checker.php';

$radio_station_update_checker = PucFactory::buildUpdateChecker(
    'https://github.com/janeblonde/modus-radio-station/',
    RADIO_STATION_PLUGIN_FILE,
    RADIO_STATION_PLUGIN_NAME
);
$radio_station_update_checker->setBranch('main');

if (defined('MODUS_RADIO_STATION_GITHUB_TOKEN') && MODUS_RADIO_STATION_GITHUB_TOKEN) {
    $radio_station_update_checker->setAuthentication(MODUS_RADIO_STATION_GITHUB_TOKEN);
}
