<?php
/**
 * Plugin Name:       Taselo Soon
 * Plugin URI:        https://taselo.com/soon
 * Description:       Coming soon and maintenance page: one beautiful page for visitors while you build the site or the shop is closed. You keep seeing your real site.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Taselo
 * Author URI:        https://taselo.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       taselo-soon
 * Domain Path:       /languages
 *
 * @package Taselo\Soon
 */

defined( 'ABSPATH' ) || exit;

const TASELO_SOON_VERSION = '0.1.0';
const TASELO_SOON_FILE    = __FILE__;

spl_autoload_register(
	static function ( string $class ): void {
		$map = array(
			'Taselo\\Soon\\Framework\\' => __DIR__ . '/framework/',
			'Taselo\\Soon\\'            => __DIR__ . '/includes/',
		);
		foreach ( $map as $prefix => $dir ) {
			if ( str_starts_with( $class, $prefix ) ) {
				$file = $dir . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
				if ( is_readable( $file ) ) {
					require $file;
				}
				return;
			}
		}
	}
);

add_action( 'plugins_loaded', static fn() => \Taselo\Soon\Plugin::instance()->boot() );
register_deactivation_hook( __FILE__, array( \Taselo\Soon\Mail::class, 'forget' ) );
