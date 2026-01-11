<?php
/**
 * Plugin Name: WP Content Intelligence & Revision Tracker
 * Description: Tracks meaningful WordPress content revisions and provides editorial insights.
 * Version: 1.0.0
 * Author: Anchita
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WPCI_PATH', plugin_dir_path( __FILE__ ) );

// Load required files
require_once WPCI_PATH . 'includes/class-db.php';
require_once WPCI_PATH . 'includes/class-tracker.php';

// Initialize revision tracker
WPCI_Tracker::init();

/**
 * Plugin activation hook
 */
function wpci_activate_plugin() {
    WPCI_DB::create_tables();
}

register_activation_hook( __FILE__, 'wpci_activate_plugin' );
