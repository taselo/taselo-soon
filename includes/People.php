<?php
/**
 * Sign-ups: the email addresses given on a waiting page that asks for one ("Tell me when you open"), kept on this site.
 *
 * Each is an entry of its own, not public: the address, the name if given, the waiting page, the address it was given at, the day, and the
 * words agreed to. An address given twice is kept once, with its latest day. Administrators see them in the panel
 * (Sign-ups), download them as a CSV file, and delete them; WordPress's own privacy tools find and erase them too.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

use WP_REST_Request;
use WP_REST_Response;

defined( 'ABSPATH' ) || exit;

final class People {

	public const TYPE = 'taselo_soon_signup';
	private const CSV = 'taselo_soon_signups';

	public static function register(): void {
		add_action( 'init', array( self::class, 'type' ), 1 );
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
		add_action( 'admin_post_' . self::CSV, array( self::class, 'csv' ) );
		add_filter( 'wp_privacy_personal_data_exporters', array( self::class, 'exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( self::class, 'eraser' ) );
		add_action( 'admin_init', array( self::class, 'policy' ) );
	}

	public static function type(): void {
		register_post_type(
			self::TYPE,
			array(
				'labels'          => array( 'name' => 'Taselo Soon sign-ups' ),
				'public'          => false,
				'show_ui'         => false,
				'show_in_rest'    => false,
				'can_export'      => false,
				'supports'        => array( 'title' ),
				'rewrite'         => false,
				'query_var'       => false,
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'manage_options' ),
				'map_meta_cap'    => true,
			)
		);
	}

	/** Who sees, downloads and deletes the addresses: administrators. */
	public static function allowed(): bool {
		return current_user_can( 'manage_options' );
	}

	/** The entry of an address, found by a hash of it (its name), so the same address is kept once. */
	private static function find( string $email ): int {
		$found = get_posts(
			array(
				'post_type'      => self::TYPE,
				'post_status'    => 'private',
				'name'           => self::slug( $email ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		return $found ? (int) $found[0] : 0;
	}

	private static function slug( string $email ): string {
		return 'e' . md5( strtolower( trim( $email ) ) );
	}

	/** Kept. @return bool True when the address is new here. */
	public static function add( string $email, string $name, string $notice, string $consent, string $page ): bool {
		$email = strtolower( trim( $email ) );
		$was   = self::find( $email );
		$entry = array(
			'post_type'   => self::TYPE,
			'post_status' => 'private',
			'post_title'  => $email,
			'post_name'   => self::slug( $email ),
			'post_date'   => current_time( 'mysql' ),
			'meta_input'  => array(
				'_taselo_name'    => $name,
				'_taselo_soon_page'  => $notice,
				'_taselo_page'    => $page,
				'_taselo_consent' => $consent,
			),
		);
		if ( $was ) {
			$entry['ID'] = $was;
			if ( '' === $name ) {
				unset( $entry['meta_input']['_taselo_name'] ); // a name given before stays
			}
			wp_update_post( wp_slash( $entry ) );
			delete_post_meta( $was, '_taselo_told' ); // asked again: told again at the next opening, once
			return false;
		}
		return (bool) wp_insert_post( wp_slash( $entry ) );
	}

	/** @return array<int, array{id: int, email: string, name: string, notice: string, page: string, consent: string, date: string}> */
	public static function all( string $search = '', int $most = -1 ): array {
		$found = get_posts(
			array(
				'post_type'      => self::TYPE,
				'post_status'    => 'private',
				'posts_per_page' => $most,
				'orderby'        => 'date',
				'order'          => 'DESC',
				's'              => $search,
				'no_found_rows'  => true,
			)
		);
		$names = Plugin::instance()->store()->collections();
		return array_map(
			static fn( \WP_Post $p ): array => array(
				'id'      => (int) $p->ID,
				'email'   => $p->post_title,
				'name'    => (string) get_post_meta( $p->ID, '_taselo_name', true ),
				'notice'  => (string) ( $names[ (string) get_post_meta( $p->ID, '_taselo_soon_page', true ) ] ?? get_post_meta( $p->ID, '_taselo_soon_page', true ) ),
				'page'    => (string) get_post_meta( $p->ID, '_taselo_page', true ),
				'consent' => (string) get_post_meta( $p->ID, '_taselo_consent', true ),
				'date'    => get_the_date( 'Y-m-d H:i', $p ),
				'told'    => (string) get_post_meta( $p->ID, '_taselo_told', true ),
			),
			$found
		);
	}

	public static function count(): int {
		$counts = wp_count_posts( self::TYPE );
		return (int) ( $counts->private ?? 0 );
	}

	public static function routes(): void {
		register_rest_route(
			'taselo/v1',
			'/soon/signups',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'answer' ),
				'permission_callback' => array( self::class, 'allowed' ),
			)
		);
	}

	/** The list for the panel, searched; with delete: those addresses deleted first. */
	public static function answer( WP_REST_Request $request ): WP_REST_Response {
		foreach ( array_slice( array_map( 'absint', (array) $request->get_param( 'delete' ) ), 0, 500 ) as $id ) {
			if ( $id && self::TYPE === get_post_type( $id ) ) {
				wp_delete_post( $id, true );
			}
		}
		$search = sanitize_text_field( (string) $request->get_param( 'search' ) );
		return new WP_REST_Response(
			array(
				'people' => self::all( $search, 200 ),
				'count'  => self::count(),
				'csv'    => self::csv_url(),
			)
		);
	}

	public static function csv_url(): string {
		return add_query_arg( array( 'action' => self::CSV, '_wpnonce' => wp_create_nonce( self::CSV ) ), admin_url( 'admin-post.php' ) );
	}

	/** Every address, as a CSV file for a spreadsheet or a mailing service. */
	public static function csv(): void {
		if ( ! self::allowed() || ! check_admin_referer( self::CSV ) ) {
			wp_die( esc_html__( 'You cannot download the sign-ups.', 'taselo-soon' ), '', array( 'response' => 403 ) );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=signups-' . gmdate( 'Y-m-d' ) . '.csv' );
		// A cell that a spreadsheet would read as a formula starts with a quote mark instead.
		$cell = static fn( string $value ): string => '"' . str_replace( '"', '""', preg_match( '~^[=+\-@\t\r]~', $value ) ? "'" . $value : $value ) . '"';
		$rows = array( implode( ',', array_map( $cell, array( 'email', 'name', 'date', 'waiting page', 'address', 'agreed to', 'told we opened' ) ) ) );
		foreach ( self::all() as $p ) {
			$rows[] = implode( ',', array_map( $cell, array( $p['email'], $p['name'], $p['date'], $p['notice'], $p['page'], $p['consent'], $p['told'] ) ) );
		}
		echo "\xEF\xBB\xBF" . implode( "\r\n", $rows ) . "\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a CSV file, each cell quoted above.
		exit;
	}

	/* WordPress's privacy tools: Export and Erase Personal Data find these addresses too. */

	public static function exporter( array $all ): array {
		$all['taselo-soon'] = array(
			'exporter_friendly_name' => __( 'Taselo Soon sign-ups', 'taselo-soon' ),
			'callback'               => static function ( string $email ): array {
				$id   = self::find( $email );
				$data = array();
				if ( $id ) {
					$p    = get_post( $id );
					$data = array(
						array(
							'group_id'    => 'taselo-soon',
							'group_label' => __( 'Sign-ups', 'taselo-soon' ),
							'item_id'     => 'signup-' . $id,
							'data'        => array(
								array( 'name' => __( 'Email address', 'taselo-soon' ), 'value' => $p ? $p->post_title : '' ),
								array( 'name' => __( 'Name', 'taselo-soon' ), 'value' => (string) get_post_meta( $id, '_taselo_name', true ) ),
								array( 'name' => __( 'Date', 'taselo-soon' ), 'value' => $p ? $p->post_date : '' ),
								array( 'name' => __( 'Agreed to', 'taselo-soon' ), 'value' => (string) get_post_meta( $id, '_taselo_consent', true ) ),
							),
						),
					);
				}
				return array( 'data' => $data, 'done' => true );
			},
		);
		return $all;
	}

	public static function eraser( array $all ): array {
		$all['taselo-soon'] = array(
			'eraser_friendly_name' => __( 'Taselo Soon sign-ups', 'taselo-soon' ),
			'callback'             => static function ( string $email ): array {
				$id = self::find( $email );
				if ( $id ) {
					wp_delete_post( $id, true );
				}
				return array( 'items_removed' => (bool) $id, 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		);
		return $all;
	}

	/** A paragraph for the site's privacy policy, offered in Settings › Privacy. */
	public static function policy(): void {
		if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
			wp_add_privacy_policy_content(
				'Taselo Soon',
				'<p>' . esc_html__( 'When you give your email address on the waiting page of this site, and tick the box to agree, we keep the address, your name if you give it, the day, and the words you agreed to. We keep them on this site only, to tell you when the site opens and to send you what you agreed to, until you ask us to stop or to delete them.', 'taselo-soon' ) . '</p>'
				. '<p>' . esc_html__( 'We count how many times the waiting page is seen, without knowing who you are. Who has a preview link keeps it in a cookie of the browser, so the real site opens for them.', 'taselo-soon' ) . '</p>'
			);
		}
	}

	/**
	 * The addresses given on a waiting page that have not been told yet that the site is open: the oldest first.
	 *
	 * @return array<int, array{id: int, email: string, name: string}>
	 */
	public static function to_tell( string $page, int $most ): array {
		$found = get_posts(
			array(
				'post_type'      => self::TYPE,
				'post_status'    => 'private',
				'posts_per_page' => $most,
				'orderby'        => 'date',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- a few hundred entries at most, once at the opening.
					array( 'key' => '_taselo_soon_page', 'value' => $page ),
					array( 'key' => '_taselo_told', 'compare' => 'NOT EXISTS' ),
				),
			)
		);
		return array_map( static fn( \WP_Post $p ): array => array( 'id' => (int) $p->ID, 'email' => $p->post_title, 'name' => (string) get_post_meta( $p->ID, '_taselo_name', true ) ), $found );
	}

	/** Told: the day, so nobody gets the same email twice. */
	public static function told( int $id ): void {
		update_post_meta( $id, '_taselo_told', current_time( 'mysql' ) );
	}

	/** Every sign-up, deleted with the plugin when Settings asks for it. */
	public static function erase_all(): void {
		foreach ( get_posts( array( 'post_type' => self::TYPE, 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true ) ) as $id ) {
			wp_delete_post( (int) $id, true );
		}
	}
}
