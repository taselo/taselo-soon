<?php
/**
 * What the site does now, for the whole site: whether Soon is on and with which waiting page, who keeps seeing the
 * real site, the pages left open, the preview links, and the closures that turn it on and off by themselves.
 *
 * Kept in one option, read on every page of the site, so it is small.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class State {

	private const KEY  = 'taselo_soon_state';
	private const LAST = 'taselo_soon_last'; // the waiting page shown last: when it goes, the sign-ups are told

	/** @var array<string, mixed>|null */
	private static ?array $now = null;

	/** @return array{on: bool, page: string, since: int, roles: string[], open: array<int, array{id: int, label: string}>, links: array<int, array<string, mixed>>, closures: array<int, array<string, mixed>>} */
	public static function get(): array {
		if ( null !== self::$now ) {
			return self::$now;
		}
		$kept = get_option( self::KEY, array() );
		$kept = is_array( $kept ) ? $kept : array();
		return self::$now = array(
			'on'       => ! empty( $kept['on'] ),
			'page'     => (string) ( $kept['page'] ?? '' ),
			'since'    => (int) ( $kept['since'] ?? 0 ),
			'roles'    => array_values( array_filter( (array) ( $kept['roles'] ?? array( 'administrator', 'editor' ) ), 'is_string' ) ),
			'open'     => array_values( (array) ( $kept['open'] ?? array() ) ),
			'links'    => array_values( (array) ( $kept['links'] ?? array() ) ),
			'closures' => array_values( (array) ( $kept['closures'] ?? array() ) ),
		);
	}

	/** Changes what is given, cleaned; the rest stays. */
	public static function put( array $body ): array {
		$now = self::get();
		if ( array_key_exists( 'on', $body ) ) {
			$on = (bool) $body['on'];
			if ( $on && ! $now['on'] ) {
				$now['since'] = time();
			}
			$now['on'] = $on;
		}
		if ( isset( $body['page'] ) ) {
			$page        = sanitize_key( (string) $body['page'] );
			$now['page'] = isset( Plugin::instance()->store()->collections()[ $page ] ) ? $page : $now['page'];
		}
		if ( isset( $body['roles'] ) && is_array( $body['roles'] ) ) {
			$roles        = array_keys( wp_roles()->roles );
			$now['roles'] = array_values( array_intersect( array_map( 'strval', $body['roles'] ), $roles ) );
		}
		if ( isset( $body['open'] ) && is_array( $body['open'] ) ) {
			$open = array();
			foreach ( array_slice( $body['open'], 0, 50 ) as $place ) {
				$id = is_array( $place ) ? absint( $place['id'] ?? 0 ) : 0;
				// Only a published page or post that this person can read: the name comes from the site, not from the request.
				if ( $id && 'publish' === get_post_status( $id ) && current_user_can( 'read_post', $id ) ) {
					$open[ $id ] = array( 'id' => $id, 'label' => mb_substr( wp_strip_all_tags( get_the_title( $id ) ), 0, 120 ) ?: '#' . $id );
				}
			}
			$now['open'] = array_values( $open );
		}
		if ( isset( $body['closures'] ) && is_array( $body['closures'] ) ) {
			$now['closures'] = array_values( array_filter( array_map( array( self::class, 'closure' ), array_slice( $body['closures'], 0, 30 ) ) ) );
		}
		if ( isset( $body['links'] ) && is_array( $body['links'] ) ) {
			$now['links'] = self::links( $body['links'], $now['links'] );
		}
		if ( '' === $now['page'] || ! isset( Plugin::instance()->store()->collections()[ $now['page'] ] ) ) {
			$now['page'] = Plugin::instance()->store()->default_id();
		}
		$before = self::get();
		update_option( self::KEY, $now, true );
		self::$now = null;
		if ( $before['on'] !== $now['on'] || $before['page'] !== $now['page'] || $before['closures'] !== $now['closures'] ) {
			Cache::empty_all(); // a page kept by a cache would show the old state
		}
		return self::get();
	}

	/** A closure, cleaned; null when it has no days. */
	private static function closure( mixed $c ): ?array {
		if ( ! is_array( $c ) ) {
			return null;
		}
		$day  = static fn( $d ): string => is_string( $d ) && preg_match( '~^\d{4}-\d{2}-\d{2}$~', $d ) ? $d : '';
		$from = $day( $c['from'] ?? '' );
		$to   = $day( $c['to'] ?? '' );
		$week = array_unique( str_split( (string) preg_replace( '~[^1-7]~', '', (string) ( $c['week'] ?? '' ) ) ) );
		sort( $week );
		$week = implode( '', $week );
		if ( '' === $from && '' === $week ) {
			return null;
		}
		return array(
			'id'     => sanitize_key( (string) ( $c['id'] ?? '' ) ) ?: 'c' . wp_generate_password( 6, false, false ),
			'name'   => mb_substr( sanitize_text_field( (string) ( $c['name'] ?? '' ) ), 0, 60 ),
			'page'   => sanitize_key( (string) ( $c['page'] ?? '' ) ),
			'from'   => $from,
			'to'     => '' !== $to && $to >= $from ? $to : $from,
			'yearly' => ! empty( $c['yearly'] ) && '' !== $from,
			'week'   => '' !== $from ? '' : $week, // every week, on these days; or the days from … to …
		);
	}

	/**
	 * Preview links: each a secret key or a password, with a name and, if wanted, a last day. New keys are made here.
	 *
	 * @param array<int, mixed>                $asked What the panel sends: those kept (by key), and new ones (no key).
	 * @param array<int, array<string, mixed>> $was   Those there were.
	 */
	private static function links( array $asked, array $was ): array {
		$keys = array_column( $was, null, 'key' );
		$out  = array();
		foreach ( array_slice( $asked, 0, 30 ) as $l ) {
			if ( ! is_array( $l ) ) {
				continue;
			}
			$key  = (string) ( $l['key'] ?? '' );
			$name = mb_substr( sanitize_text_field( (string) ( $l['name'] ?? '' ) ), 0, 60 );
			$last = is_string( $l['until'] ?? null ) && preg_match( '~^\d{4}-\d{2}-\d{2}$~', $l['until'] ) ? $l['until'] : '';
			if ( '' === $key ) {
				// A password, if one is asked: letters, numbers and dashes, six at least, one link each. Else a secret key.
				$word = strtolower( mb_substr( (string) preg_replace( '~[^A-Za-z0-9-]~', '', (string) ( $l['word'] ?? '' ) ), 0, 40 ) );
				$good = strlen( $word ) >= 8 && ! isset( $keys[ $word ] ) && ! in_array( $word, array_column( $out, 'key' ), true );
				$out[] = array( 'key' => $good ? $word : wp_generate_password( 20, false, false ), 'word' => $good, 'name' => '' !== $name ? $name : __( 'Preview link', 'taselo-soon' ), 'until' => $last, 'made' => time() );
			} elseif ( isset( $keys[ $key ] ) ) {
				$out[] = array( 'name' => '' !== $name ? $name : $keys[ $key ]['name'] ) + array( 'until' => $last ) + $keys[ $key ];
			}
		}
		return $out;
	}

	/** A preview link that still works: its name; empty when there is none. */
	public static function pass( string $key ): string {
		if ( '' === $key ) {
			return '';
		}
		$today = current_datetime()->format( 'Y-m-d' );
		$low   = strtolower( $key ); // a password is the same in capitals
		foreach ( self::get()['links'] as $l ) {
			if ( ( hash_equals( (string) $l['key'], $key ) || ( ! empty( $l['word'] ) && hash_equals( (string) $l['key'], $low ) ) ) && ( '' === (string) $l['until'] || (string) $l['until'] >= $today ) ) {
				return (string) $l['name'];
			}
		}
		return '';
	}

	/**
	 * The waiting page visitors see now, and why: Soon is on, or a closure has today. Null: the real site.
	 *
	 * @return array{id: string, data: array<string, mixed>, closure: array<string, mixed>|null, back: int}|null
	 */
	public static function now( bool $fresh = false ): ?array {
		static $found = false;
		static $out   = null;
		if ( false !== $found && ! $fresh ) {
			return $out;
		}
		$found = true;
		$state = self::get();
		$store = Plugin::instance()->store();
		$pick  = null;
		if ( $state['on'] ) {
			$pick = array( $state['page'], null );
		} else {
			foreach ( $state['closures'] as $c ) {
				if ( self::today( $c ) ) {
					$pick = array( '' !== (string) $c['page'] ? (string) $c['page'] : $state['page'], $c );
					break;
				}
			}
		}
		$data = null !== $pick ? $store->live( (string) $pick[0] ) : null;
		if ( null === $data ) { // never published: nothing to show yet
			$pick = null !== $pick ? array( $store->default_id(), $pick[1] ) : null;
			$data = null !== $pick && '' !== $pick[0] ? $store->live( $pick[0] ) : null;
		}
		$out = null !== $data ? array( 'id' => (string) $pick[0], 'data' => Plugin::instance()->clean( $data ), 'closure' => $pick[1], 'back' => self::back( $pick[1], Plugin::instance()->clean( $data ) ) ) : null;
		self::remember( null !== $out ? $out['id'] : '', null !== $out ? $out['closure'] : null );
		return $out;
	}

	/** Whether a closure has today, at the time of the site. */
	public static function today( array $c ): bool {
		$now = current_datetime();
		if ( '' !== (string) ( $c['week'] ?? '' ) ) {
			return str_contains( (string) $c['week'], $now->format( 'N' ) );
		}
		$from = (string) ( $c['from'] ?? '' );
		$to   = (string) ( $c['to'] ?? $from );
		if ( '' === $from ) {
			return false;
		}
		if ( empty( $c['yearly'] ) ) {
			$today = $now->format( 'Y-m-d' );
			return $today >= $from && $today <= $to;
		}
		// Every year: the months and days only, and across the new year too (24 December to 6 January).
		$today = $now->format( 'm-d' );
		$a     = substr( $from, 5 );
		$b     = substr( $to, 5 );
		return $a <= $b ? ( $today >= $a && $today <= $b ) : ( $today >= $a || $today <= $b );
	}

	/** When the site opens again, as a moment (for Google's "come back after"): 0 when nobody knows. */
	private static function back( ?array $closure, array $data ): int {
		if ( null !== $closure && '' === (string) ( $closure['week'] ?? '' ) && '' !== (string) ( $closure['to'] ?? '' ) ) {
			$to = (string) $closure['to'];
			if ( ! empty( $closure['yearly'] ) ) {
				$year = (int) current_datetime()->format( 'Y' );
				$to   = $year . substr( $to, 4 );
				if ( $to < current_datetime()->format( 'Y-m-d' ) ) {
					$to = ( $year + 1 ) . substr( $to, 4 );
				}
			}
			return (int) get_gmt_from_date( $to . ' 23:59:59', 'U' ) + 1;
		}
		if ( '' !== (string) $data['until'] ) {
			return (int) get_gmt_from_date( $data['until'] . ' ' . $data['until_time'] . ':00', 'U' );
		}
		return 0;
	}

	/**
	 * The waiting page shown, kept when it changes. When one goes, its sign-ups are told the site is open, unless it
	 * came with a closure that comes back (every week, every year): the shop opens again only until the next one.
	 * A change by itself (a closure starting or ending) empties the caches, which would keep the old page.
	 */
	private static function remember( string $id, ?array $closure = null ): void {
		$was    = get_option( self::LAST, '' );
		$last   = is_array( $was ) ? (string) ( $was['id'] ?? '' ) : (string) $was;
		$again  = is_array( $was ) && ! empty( $was['again'] );
		$coming = null !== $closure && ( '' !== (string) ( $closure['week'] ?? '' ) || ! empty( $closure['yearly'] ) );
		if ( $last === $id && $again === $coming ) {
			return;
		}
		update_option( self::LAST, array( 'id' => $id, 'again' => $coming ), true );
		if ( '' !== $last && '' === $id && ! $again ) {
			Mail::start( $last );
		}
		if ( $last !== $id ) {
			Cache::empty_all();
		}
	}

	public static function erase(): void {
		delete_option( self::KEY );
		delete_option( self::LAST );
	}
}
