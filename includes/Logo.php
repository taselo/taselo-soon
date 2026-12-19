<?php
/**
 * The moving logo of Taselo Soon in Taselo Hub: the coloured tile is a shop sign hanging from a nail, and it swings
 * until it stops, as its WordPress.org icon (brand/logo-taselo/animated-soon). The rules that move it are in
 * assets/css/tsl-soon-logo.css; Taselo Hub asks for it with the filter taselo_soon_hub_logo.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Logo {

	private const SVG = '<svg class="tsl-logo" viewBox="0 0 96 96" aria-hidden="true" fill="currentColor"><rect x="10" y="12" width="23" height="23" rx="6"/><rect x="37" y="12" width="23" height="23" rx="6"/><rect x="10" y="39" width="23" height="23" rx="6"/><rect x="37" y="39" width="23" height="23" rx="6"/><rect x="64" y="39" width="23" height="23" rx="6"/><rect x="10" y="66" width="23" height="23" rx="6"/><rect x="37" y="66" width="23" height="23" rx="6"/><rect x="64" y="66" width="23" height="23" rx="6"/>'
		. '<g class="tsl-sn-sign"><g transform="rotate(14 77.5 5.5)"><path d="M77.5 5.5 70 13.4M77.5 5.5 85 13.4" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" fill="none"/><rect x="65.5" y="11" width="24" height="19" rx="5" style="fill:var(--tsl-c)"/><rect x="67.9" y="13.4" width="19.2" height="14.2" rx="2.7" fill="none" stroke="#fff" stroke-width=".55" opacity=".75"/><rect x="71" y="17.3" width="13" height="3.4" rx="1.7" fill="#fff"/><rect x="73.7" y="22.9" width="7.5" height="2.2" rx="1.1" fill="#fff"/></g></g>'
		. '<circle cx="77.5" cy="5.5" r="1.9"/></svg>';

	public static function register(): void {
		add_filter( 'taselo_soon_hub_logo', static fn(): string => self::SVG );
		add_action( 'admin_enqueue_scripts', array( self::class, 'style' ), 20 );
	}

	/** The rules that move it, on the page of Taselo Hub only. */
	public static function style( string $hook ): void {
		if ( 'toplevel_page_taselo' === $hook ) {
			wp_enqueue_style( 'taselo-soon-logo', Plugin::instance()->url( 'assets/css/tsl-soon-logo.css' ), array(), TASELO_SOON_VERSION );
		}
	}
}
