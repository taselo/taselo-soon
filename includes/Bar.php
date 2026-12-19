<?php
/**
 * A reminder for who looks after the site, who keeps seeing the real one: a lime pill in the WordPress bar while
 * visitors see a waiting page, so Soon is never left on by mistake.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Bar {

	public static function register(): void {
		add_action( 'admin_bar_menu', array( self::class, 'pill' ), 100 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'style' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'style' ) );
	}

	private static function shown(): bool {
		return is_admin_bar_showing() && current_user_can( Settings::who() ) && null !== State::now();
	}

	public static function pill( \WP_Admin_Bar $bar ): void {
		if ( ! self::shown() ) {
			return;
		}
		$now = (array) State::now();
		$bar->add_node(
			array(
				'id'     => 'taselo-soon',
				'parent' => 'top-secondary',
				'title'  => '<span class="tsl-soon-pill__dot" aria-hidden="true"></span>' . esc_html( null !== $now['closure'] ? __( 'Closed today: Soon is on', 'taselo-soon' ) : __( 'Soon is on', 'taselo-soon' ) ),
				'href'   => admin_url( 'admin.php?page=taselo-soon' ),
				'meta'   => array(
					'class' => 'tsl-soon-pill',
					'title' => __( 'Visitors see the waiting page. You see the real site.', 'taselo-soon' ),
				),
			)
		);
	}

	public static function style(): void {
		if ( ! self::shown() ) {
			return;
		}
		wp_add_inline_style( 'admin-bar', '#wpadminbar .tsl-soon-pill>.ab-item{background:#84cc16!important;color:#1a2e05!important;font-weight:600;border-radius:999px;margin:4px 8px 0 0!important;height:24px!important;line-height:24px!important;padding:0 12px!important}#wpadminbar .tsl-soon-pill>.ab-item:hover{background:#a3e635!important;color:#1a2e05!important}.tsl-soon-pill__dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#1a2e05;margin-right:7px;vertical-align:1px;animation:tsl-soon-blink 2s ease-in-out infinite}@keyframes tsl-soon-blink{50%{opacity:.25}}@media (prefers-reduced-motion:reduce){.tsl-soon-pill__dot{animation:none}}@media screen and (max-width:782px){#wpadminbar .tsl-soon-pill{display:block!important}#wpadminbar .tsl-soon-pill>.ab-item{margin:11px 6px 0 0!important;font-size:12px}}' ); // fixed rules, written here
	}
}
