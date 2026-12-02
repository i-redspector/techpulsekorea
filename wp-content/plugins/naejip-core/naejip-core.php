<?php
/**
 * Plugin Name:       Naejip Core (내집장만 핵심 기능)
 * Description:       Newspaper issues (내집장만 소식지), agents, contact inquiries and one-click demo import for The Schneider Team website. Keep this plugin active — your content lives here even if you change the theme.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            The Schneider Team
 * License:           GPL-2.0-or-later
 * Text Domain:       naejip-core
 */

defined( 'ABSPATH' ) || exit;

define( 'NJ_CORE_VERSION', '1.0.0' );
define( 'NJ_CORE_FILE', __FILE__ );
define( 'NJ_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'NJ_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once NJ_CORE_DIR . 'includes/post-types.php';
require_once NJ_CORE_DIR . 'includes/meta-boxes.php';
require_once NJ_CORE_DIR . 'includes/contact.php';
require_once NJ_CORE_DIR . 'includes/importer.php';

register_activation_hook(
	__FILE__,
	function () {
		nj_register_post_types();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/**
 * Helper used by the theme: the site's contact settings with sensible fallbacks.
 *
 * @param string $key Setting key.
 * @return string
 */
function nj_setting( $key ) {
	$defaults = array(
		'phone'    => '703-928-5990',
		'email'    => 'k@dwellwashington.com',
		'address'  => "7925 Jones Branch Dr #4275\nMcLean, VA 22102",
		'facebook' => 'https://www.facebook.com/Dwell-Washington-1812718638962932/',
		'notify'   => '',
	);
	$value = get_theme_mod( 'nj_' . $key, $defaults[ $key ] ?? '' );
	return is_string( $value ) ? $value : '';
}
