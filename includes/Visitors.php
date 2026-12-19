<?php
/**
 * What visitors send back, on this site only: how many saw the waiting page, and the email addresses of who asks
 * to be told when the site opens.
 *
 * - The number is a total for each waiting page, kept with it: nobody is recognised, nothing is kept about the
 *   person. Visits of who has logged in do not count.
 * - An address is kept only with the box ticked, with what was agreed to, the page and the day (People).
 * - Nothing goes to another site. The shop may ask for an email at each sign-up (Settings): it goes from this site.
 *
 * Both routes are open to visitors, as a form is: each checks that the page asked for is the one shown now, and for
 * a sign-up that it asks for an email address.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

use WP_REST_Request;
use WP_REST_Response;

defined( 'ABSPATH' ) || exit;

final class Visitors {

	/** What is counted, and the key it is kept under in the waiting page. */
	public const COUNTS = array(
		'seen'   => '_taselo_soon_seen',
		'joined' => '_taselo_soon_joined',
	);
	private const SINCE = '_taselo_soon_since';

	public function __construct( private Plugin $plugin ) {}

	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	public function routes(): void {
		register_rest_route(
			'taselo/v1',
			'/soon-visit/tell',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'tell' ),
				'permission_callback' => array( $this, 'is_on_site' ),
			)
		);
		register_rest_route(
			'taselo/v1',
			'/soon-visit/join',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'join' ),
				'permission_callback' => array( $this, 'asks_for_email' ),
			)
		);
	}

	/** The waiting page asked for, when it is the one shown now; its data, as visitors see it. */
	private function live( WP_REST_Request $request ): ?array {
		$id  = sanitize_key( (string) $request->get_param( 'page' ) );
		$now = '' !== $id ? State::now() : null;
		return null !== $now && $now['id'] === $id ? array( 'id' => $id ) + $now['data'] : null;
	}

	/** Only the waiting page that visitors can see is counted. */
	public function is_on_site( WP_REST_Request $request ): bool {
		return null !== $this->live( $request );
	}

	/** Only the waiting page shown, when it asks for an email address, takes one. */
	public function asks_for_email( WP_REST_Request $request ): bool {
		$notice = $this->live( $request );
		return null !== $notice && ! empty( $notice['signup'] );
	}

	/** Seen: one more. */
	public function tell( WP_REST_Request $request ): WP_REST_Response {
		$what = (string) $request->get_param( 'what' );
		if ( isset( self::COUNTS[ $what ] ) && 'joined' !== $what && ! is_user_logged_in() ) {
			self::add( (string) $this->live( $request )['id'], $what );
		}
		return new WP_REST_Response( null, 204 );
	}

	/** An email address, with the box ticked. */
	public function join( WP_REST_Request $request ): WP_REST_Response {
		$notice = (array) $this->live( $request );
		if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
			return new WP_REST_Response( array( 'ok' => true ), 200 ); // filled by a machine: thanked, not kept
		}
		if ( (int) $request->get_param( 'took' ) < 2500 ) {
			return new WP_REST_Response( array( 'ok' => true ), 200 ); // sent less than 2.5 s after the page opened: a machine, thanked, not kept
		}
		$email = sanitize_email( (string) $request->get_param( 'email' ) );
		if ( ! is_email( $email ) ) {
			return new WP_REST_Response( array( 'code' => 'taselo_email', 'message' => __( 'This email address does not look right.', 'taselo-soon' ) ), 400 );
		}
		if ( ! $request->get_param( 'agree' ) ) {
			return new WP_REST_Response( array( 'code' => 'taselo_agree', 'message' => __( 'Tick the box to agree first.', 'taselo-soon' ) ), 400 );
		}
		if ( ! self::slow_enough() ) {
			return new WP_REST_Response( array( 'code' => 'taselo_busy', 'message' => __( 'Too many tries. Try again in a few minutes.', 'taselo-soon' ) ), 429 );
		}
		$consent = '' !== (string) $notice['signup_consent'] ? (string) $notice['signup_consent'] : __( 'Email me when the site opens.', 'taselo-soon' );
		$page    = esc_url_raw( (string) $request->get_param( 'at' ) );
		$new     = People::add( $email, sanitize_text_field( mb_substr( (string) $request->get_param( 'name' ), 0, 80 ) ), (string) $notice['id'], $consent, wp_validate_redirect( $page, '' ) );
		if ( $new && ! is_user_logged_in() ) {
			self::add( (string) $notice['id'], 'joined' );
		}
		if ( $new && '' !== Settings::tell() ) {
			self::tell_shop( $email, (string) $notice['id'] );
		}
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	/** The shop hears of each new sign-up, at the address chosen in Settings. */
	private static function tell_shop( string $email, string $id ): void {
		$site = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		/* translators: %s: the name of the site. */
		$subject = sprintf( __( 'A new sign-up on %s', 'taselo-soon' ), $site );
		/* translators: 1: an email address, 2: the address of the Sign-ups list in WordPress. */
		$body = sprintf( __( "%1\$s asked to be told when the site opens.\n\nAll the sign-ups: %2\$s", 'taselo-soon' ), $email, admin_url( 'admin.php?page=taselo-soon' ) );
		wp_mail( Settings::tell(), $subject, $body, array( 'Reply-To: ' . $email ) ); // a reply goes to the person who signed up
	}

	/**
	 * No more than 10 sign-ups in 10 minutes from the same address on the internet. The address is kept only as a
	 * short hash, for those 10 minutes.
	 */
	private static function slow_enough(): bool {
		$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key  = 'taselo_soon_join_' . substr( wp_hash( $ip ), 0, 16 );
		$many = (int) get_transient( $key );
		if ( $many >= 10 ) {
			return false;
		}
		set_transient( $key, $many + 1, 10 * MINUTE_IN_SECONDS );
		return true;
	}

	/** One more, in one step of the database, so two visitors at once both count. */
	private static function add( string $id, string $what ): void {
		global $wpdb;
		$entry = Plugin::instance()->store()->entry( $id );
		if ( ! $entry ) {
			return;
		}
		$key = self::COUNTS[ $what ];
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- an atomic +1; the cache is cleared below.
		$done = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = %s", $entry, $key ) );
		if ( ! $done ) {
			add_post_meta( $entry, $key, 1, true ) || $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = %s", $entry, $key ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- as above.
			if ( ! get_post_meta( $entry, self::SINCE, true ) ) {
				add_post_meta( $entry, self::SINCE, time(), true );
			}
		}
		wp_cache_delete( $entry, 'post_meta' );
	}

	/**
	 * The numbers of a waiting page, for the panel.
	 *
	 * @return array{seen: int, joined: int, since: int}
	 */
	public static function numbers( string $id ): array {
		$entry = Plugin::instance()->store()->entry( $id );
		$out   = array();
		foreach ( self::COUNTS as $what => $key ) {
			$out[ $what ] = $entry ? (int) get_post_meta( $entry, $key, true ) : 0;
		}
		$out['since'] = $entry ? (int) get_post_meta( $entry, self::SINCE, true ) : 0;
		return $out;
	}

	/** The numbers of a waiting page back to zero. */
	public static function reset( string $id ): void {
		$entry = Plugin::instance()->store()->entry( $id );
		if ( $entry ) {
			foreach ( array_merge( array_values( self::COUNTS ), array( self::SINCE ) ) as $key ) {
				delete_post_meta( $entry, $key );
			}
		}
	}
}
