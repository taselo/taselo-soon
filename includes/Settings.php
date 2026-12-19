<?php
/**
 * The settings of the whole site, for administrators: who makes the waiting pages, and what happens to them
 * when the plugin is deleted.
 *
 * Deleting the plugin deletes nothing, unless an administrator has asked for it here. There is no
 * uninstall.php on purpose: WordPress says "and its data" before deleting a plugin that cleans up
 * after itself. The clean-up is registered the first time a site asks for it, and does nothing in a
 * site that does not ask.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Settings {

	private const LEAVE = 'taselo_soon_leave';
	private const WHO   = 'taselo_soon_who';
	private const TELL  = 'taselo_soon_tell';  // an email to the shop at each sign-up: the address, or nothing
	private const LOGIN = 'taselo_soon_login'; // a small Log in button on the waiting page
	private const HEAD  = 'taselo_soon_head';  // the code of a statistics service, in the head of the waiting page

	/** Who makes the waiting pages: what they can do in WordPress. Administrators can always. */
	public const WHO_CAN = array( 'manage_options', 'edit_pages', 'publish_posts' );

	public static function who(): string {
		$who = (string) get_option( self::WHO, 'edit_pages' );
		return in_array( $who, self::WHO_CAN, true ) ? $who : 'edit_pages';
	}

	public static function asked(): bool {
		return '1' === get_option( self::LEAVE );
	}

	/** Where the email for each sign-up goes; empty: none is sent. */
	public static function tell(): string {
		return (string) get_option( self::TELL, '' );
	}

	public static function login(): bool {
		return '1' === get_option( self::LOGIN );
	}

	/** The statistics code, as an administrator who may add scripts wrote it. */
	public static function head(): string {
		return (string) get_option( self::HEAD, '' );
	}

	/** What the panel shows and sends back. */
	public static function now( Plugin $plugin ): array {
		return array(
			'who'    => self::who(),
			'leave'  => self::asked(),
			'pages'   => count( $plugin->store()->collections() ),
			'colours' => Framework\Hub::colours_now(), // the colours of the site, for every Taselo plugin
			'yours'  => Editor::yours(),
			'tell'    => self::tell(),
			'admin_email' => (string) get_option( 'admin_email' ),
			'login'   => self::login(),
			'head'    => current_user_can( 'unfiltered_html' ) ? self::head() : null, // null: this person may not add scripts
		);
	}

	public static function save( array $body ): void {
		if ( isset( $body['colours'] ) && is_array( $body['colours'] ) ) {
			Framework\Hub::set_colours( $body['colours'] );
		}
		if ( isset( $body['who'] ) && in_array( $body['who'], self::WHO_CAN, true ) ) {
			'edit_pages' === $body['who'] ? delete_option( self::WHO ) : update_option( self::WHO, $body['who'], false );
		}
		if ( isset( $body['tell'] ) ) {
			$tell = sanitize_email( (string) $body['tell'] );
			is_email( $tell ) ? update_option( self::TELL, $tell, false ) : delete_option( self::TELL );
		}
		if ( isset( $body['login'] ) ) {
			! empty( $body['login'] ) ? update_option( self::LOGIN, '1', false ) : delete_option( self::LOGIN );
		}
		// Scripts only from who WordPress lets add them (administrators of a single site): as in a Custom HTML block.
		if ( isset( $body['head'] ) && current_user_can( 'unfiltered_html' ) ) {
			$head = trim( mb_substr( (string) $body['head'], 0, 5000 ) );
			'' !== $head ? update_option( self::HEAD, $head, false ) : delete_option( self::HEAD );
		}
		if ( isset( $body['leave'] ) ) {
			! empty( $body['leave'] ) ? update_option( self::LEAVE, '1', false ) : delete_option( self::LEAVE );
			self::tell_wordpress();
		}
	}

	/** WordPress runs the clean-up only while a site asks for it. In a network it looks in the main site. */
	private static function tell_wordpress(): void {
		$any  = array_filter( self::sites(), static fn( int $site ): bool => (bool) self::in( $site, array( self::class, 'asked' ) ) );
		$main = is_multisite() ? get_main_site_id() : 0;
		self::in(
			$main,
			static function () use ( $any ): void {
				// Once registered it stays: clean() does nothing in a site that no longer asks.
				if ( $any ) {
					register_uninstall_hook( TASELO_SOON_FILE, array( self::class, 'clean' ) );
				}
			}
		);
	}

	/** @return int[] 0: the only site. */
	private static function sites(): array {
		return is_multisite() ? array_map( 'intval', get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) ) : array( 0 );
	}

	private static function in( int $site, callable $do ): mixed {
		if ( ! $site ) {
			return $do();
		}
		switch_to_blog( $site );
		$out = $do();
		restore_current_blog();
		return $out;
	}

	/** Called by WordPress when the plugin is deleted, if it has been told to. */
	public static function clean(): void {
		foreach ( self::sites() as $site ) {
			self::in(
				$site,
				static function (): void {
					if ( self::asked() ) {
						self::clean_here();
					}
				}
			);
		}
	}

	/** The waiting pages, in the trash too, the sign-ups, and what the plugin keeps of them. Pictures stay in the media library. */
	private static function clean_here(): void {
		global $wpdb;
		// Straight from the database: when a plugin is deleted its post type and the trash status are not registered,
		// and WordPress would not find those pages by asking for them.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- once, when the plugin is deleted.
		$all = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", Page_Store::TYPE ) );
		foreach ( array_unique( $all ) as $id ) {
			wp_delete_post( (int) $id, true );
		}
		People::erase_all(); // the email addresses given on the waiting pages
		State::erase();
		foreach ( array( 'info', 'styles', 'leave', 'who', 'tell', 'login', 'head' ) as $name ) {
			delete_option( 'taselo_soon_' . $name );
		}
		Mail::forget(); // the emails waiting to go, and the look at midnight
		// The short counts of sign-ups and wrong passwords, kept ten minutes each.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- once, when the plugin is deleted.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", $wpdb->esc_like( '_transient_taselo_soon_' ) . '%', $wpdb->esc_like( '_transient_timeout_taselo_soon_' ) . '%' ) );
		/** For what an add-on keeps. */
		do_action( 'taselo_soon_cleaned' );
	}
}
