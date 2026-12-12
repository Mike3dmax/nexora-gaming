<?php
/**
 * Nexora Gaming theme bootstrap.
 *
 * Loads the focused modules that make up the theme. Each module owns one
 * concern so the codebase stays navigable: setup, assets, post types, custom
 * fields, helpers, WooCommerce integration and the admin reports screen.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

define( 'NEXORA_VERSION', '1.0.0' );
define( 'NEXORA_DIR', get_template_directory() );
define( 'NEXORA_URI', get_template_directory_uri() );

require_once NEXORA_DIR . '/inc/theme-setup.php';
require_once NEXORA_DIR . '/inc/enqueue-assets.php';
require_once NEXORA_DIR . '/inc/post-types.php';
require_once NEXORA_DIR . '/inc/custom-fields.php';
require_once NEXORA_DIR . '/inc/theme-functions.php';
require_once NEXORA_DIR . '/inc/woocommerce.php';
require_once NEXORA_DIR . '/inc/reports.php';
