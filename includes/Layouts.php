<?php
/**
 * The layouts: the shape a waiting page takes on a screen. Each has its folder, layouts/<key>/:
 *
 *   layout.php   its name, its group, what it is for, its quick styles
 *   <key>.css    its rules, written on .tsl-here: the page on the screen where this layout is chosen
 *
 * A waiting page has one layout for each screen, so the rules of each layout are made for the three screens here.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Layouts {

	/** The screens, as the panel shows them: computer 1280 px, tablet 820 px, phone 390 px. */
	public const SCREENS = array(
		'computer' => '(min-width:1025px)',
		'tablet'   => '(min-width:601px) and (max-width:1024px)',
		'phone'    => '(max-width:600px)',
	);

	/** In the order of the list, by group. */
	private const KEYS = array( 'poster', 'bigtype', 'split', 'mosaic', 'slideshow', 'marquee', 'magazine', 'keyhole', 'polaroid', 'window', 'frame', 'film', 'story', 'riso', 'bag', 'curtain', 'globe', 'wanted', 'news', 'folk', 'patch', 'paper', 'stamp', 'record', 'aero', 'glass', 'spotlight', 'fold', 'tilt', 'aurora', 'prism', 'layers', 'focus', 'minimal', 'brutal', 'zine', 'bento', 'bigdate', 'countdown', 'calendar', 'typewriter', 'terminal', 'bauhaus', 'deco', 'crest', 'arcade', 'book', 'mailbox', 'hourglass', 'queue', 'label', 'chat', 'ribbon', 'invite', 'coupon', 'scratch', 'lights', 'rocket', 'balloons', 'bunting', 'chalkboard', 'menu', 'oven', 'brewing', 'wine', 'reserved', 'letterboard', 'loyalty', 'vanity', 'barber', 'breathe', 'bouquet', 'building', 'pegboard', 'desktop', 'grow', 'checklist', 'blueprint', 'puzzle', 'paint', 'door', 'shutter', 'mascot', 'neon', 'departures', 'hoarding', 'moved', 'awning', 'postcard', 'note', 'backat', 'luggage', 'festive', 'hours', 'season', 'fishing', 'sleep', 'autoreply', 'beach', 'library' );

	/** @return array<string, array{label: string, family: string, text: string, css: string|array<string, string>}> */
	public static function all(): array {
		static $all = null;
		if ( null === $all ) {
			$all = array();
			foreach ( self::KEYS as $key ) {
				$all[ $key ] = (array) require __DIR__ . '/../layouts/' . $key . '/layout.php';
				$all[ $key ]['css'] ??= __DIR__ . '/../layouts/' . $key . '/' . $key . '.css';
			}
			/** Another plugin brings its own. */
			$all = (array) apply_filters( 'taselo_soon_layouts', $all );
		}
		return $all;
	}

	/** @return array<string, string> */
	public static function labels(): array {
		return array_map( static fn( array $l ): string => (string) $l['label'], self::all() );
	}

	/**
	 * The rules of the layouts on the screens.
	 *
	 * @param array<string, string>|null $used For each screen, the layout of the page; null: all of them (the panel's preview).
	 */
	public static function css( ?array $used = null ): string {
		$out = '';
		foreach ( self::all() as $key => $layout ) {
			$files = (array) $layout['css'];
			$rules = array();
			foreach ( self::SCREENS as $screen => $query ) {
				if ( null !== $used && ( $used[ $screen ] ?? '' ) !== $key ) {
					continue;
				}
				$file = (string) ( $files[ $screen ] ?? $files[''] ?? $files[0] ?? '' );
				$css  = $rules[ $file ] ??= self::own( self::read( $file ), $key );
				$out .= '' !== $css ? '@media ' . $query . '{' . str_replace( '.tsl-here', '.tsl-soon[data-' . $screen . '="' . $key . '"]', $css ) . '}' : '';
			}
		}
		return $out;
	}

	/** Animation names are shared by the whole page: each layout's own get its key, so two layouts never clash. */
	private static function own( string $css, string $key ): string {
		if ( ! preg_match_all( '~@keyframes\s+([\w-]+)~', $css, $found ) ) {
			return $css;
		}
		foreach ( array_unique( $found[1] ) as $name ) {
			$css = (string) preg_replace( '~(?<![\w-])' . preg_quote( $name, '~' ) . '(?![\w-])~', $name . '--' . $key, $css );
		}
		return $css;
	}

	private static function read( string $file ): string {
		$css = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a file of the plugin.
		$css = str_replace( '<', '', wp_strip_all_tags( $css ) ); // it goes in the page: a file another plugin gives, too
		return trim( (string) preg_replace( array( '~/\*.*?\*/~s', '~\s+~' ), array( '', ' ' ), $css ) );
	}
}
