<?php
/**
 * Plugin Name:       Heal Again Blocks
 * Description:       Custom blocks and resources for Heal Again Co
 * Version:           3.0.0
 * Requires at least: 6.1
 * Requires PHP:      7.2
 * Author:            Shelaine Roustio
 * Author URI:		  https://shelaine.net
 * Text Domain:       ha-blocks
 * Domain Path:       /languages
 */


// Exit if accessed directly.
if (!defined('ABSPATH')) {
	exit;
}

// Setup
define('DB_PLUGIN_DIR', plugin_dir_path(__FILE__));

// Includes
include(DB_PLUGIN_DIR . 'includes/block-category.php');
include(DB_PLUGIN_DIR . 'includes/register-blocks.php');
include(DB_PLUGIN_DIR . 'includes/enqueue.php');

// Blocks View
include(DB_PLUGIN_DIR . 'includes/blocks/ha-nav.php');
include(DB_PLUGIN_DIR . 'includes/blocks/ha-search.php');
include(DB_PLUGIN_DIR . 'includes/blocks/ha-products.php');

// Nav Walkers
include(DB_PLUGIN_DIR . 'includes/blocks/ha-nav/ha-nav-walkers.php');
include(DB_PLUGIN_DIR . 'includes/blocks/ha-nav/mobile-explore-walker.php');

// Product Taxonomies
include(DB_PLUGIN_DIR . 'includes/blocks/ha-products/remove-tags.php');
include(DB_PLUGIN_DIR . 'includes/blocks/ha-products/benefits-tax.php');
include(DB_PLUGIN_DIR . 'includes/blocks/ha-products/ingredients-tax.php');

// Hooks
add_action('init', 'db_register_blocks');

