<?php
/**
 * "We are open!": when a waiting page goes away (Soon turned off, or the last day of a closure gone), WordPress
 * sends one email to each address given on it, once, in small groups so the site and its mail server keep up.
 * They wait an hour first: Soon turned off for a moment sends nothing, and the panel can stop them.
 *
 * The emails go from the site itself, with wp_mail(): nothing passes through other services, unless the site
 * sends its mail through one.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Mail {

	private const HOOK = 'taselo_soon_mail';
	private const EACH = 30; // emails in each group, one group a minute
	private const WAIT = HOUR_IN_SECONDS; // from the page gone to the first email
	public const NIGHT = 'taselo_soon_midnight';

	public static function register(): void {
		add_action( self::HOOK, array( self::class, 'send' ) );
		// Closures start and end at midnight: a look then, so caches are emptied and sign-ups told without a visit.
		add_action( self::NIGHT, static fn() => State::now( true ) );
		add_action(
			'init',
			static function (): void {
				if ( ! wp_next_scheduled( self::NIGHT ) ) {
					$midnight = ( new \DateTimeImmutable( 'tomorrow', wp_timezone() ) )->getTimestamp() + MINUTE_IN_SECONDS;
					wp_schedule_event( $midnight, 'daily', self::NIGHT );
				}
			}
		);
	}

	/** Nothing left behind when the plugin is turned off. */
	public static function forget(): void {
		wp_unschedule_hook( self::HOOK );
		wp_clear_scheduled_hook( self::NIGHT );
	}

	/**
	 * The emails about to go, for the panel: the page, when, to how many. Null: none.
	 *
	 * @return array{page: string, at: int, people: int}|null
	 */
	public static function pending(): ?array {
		foreach ( (array) _get_cron_array() as $at => $hooks ) {
			foreach ( (array) ( $hooks[ self::HOOK ] ?? array() ) as $event ) {
				$page = (string) ( $event['args'][0] ?? '' );
				if ( '' !== $page ) {
					return array( 'page' => $page, 'at' => (int) $at, 'when' => (string) wp_date( (string) get_option( 'time_format' ), (int) $at ), 'people' => self::waiting( $page ) ); // the site's time, as the sign-ups list
				}
			}
		}
		return null;
	}

	/** Not sent: the addresses stay, to be told the next time the page goes. */
	public static function stop(): void {
		wp_unschedule_hook( self::HOOK );
	}

	/** A waiting page has gone: its sign-ups are told, if the page asks for it. */
	public static function start( string $page ): void {
		$data = Plugin::instance()->store()->live( $page );
		if ( null === $data || empty( $data['open_mail'] ) || ! People::to_tell( $page, 1 ) ) {
			return;
		}
		if ( ! wp_next_scheduled( self::HOOK, array( $page ) ) ) {
			wp_schedule_single_event( time() + self::WAIT, self::HOOK, array( $page ) );
		}
	}

	/** One group; the next one a minute later, until everybody is told. Stops if the page is shown again. */
	public static function send( string $page ): void {
		$shown = State::now( true );
		$data  = Plugin::instance()->store()->live( $page );
		if ( null === $data || ( null !== $shown && $shown['id'] === $page ) ) {
			return;
		}
		$data    = Plugin::instance()->clean( $data );
		$site    = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		$subject = '' !== (string) $data['open_subject'] ? (string) $data['open_subject'] : __( 'We are open!', 'taselo-soon' );
		$words   = '' !== (string) $data['open_text'] ? (string) $data['open_text'] : __( 'Thank you for waiting: the doors are open. Come and see us.', 'taselo-soon' );
		$people  = People::to_tell( $page, self::EACH );
		$shop    = '' !== Settings::tell() ? Settings::tell() : (string) get_option( 'admin_email' );
		$reply   = is_email( $shop ) ? array( 'Reply-To: "' . str_replace( array( '"', '<', '>', "\r", "\n" ), '', $site ) . '" <' . $shop . '>' ) : array(); // "write back" reaches the shop, not the site's no-reply address
		foreach ( $people as $p ) {
			/* translators: %s: the name of the person, as they gave it. */
			$hello = '' !== $p['name'] ? sprintf( __( 'Hello %s,', 'taselo-soon' ), $p['name'] ) : __( 'Hello,', 'taselo-soon' );
			$body  = $hello . "\n\n" . $words . "\n\n" . home_url( '/' ) . "\n\n— " . $site . "\n\n"
				/* translators: %s: the name of the site. */
				. sprintf( __( 'You get this email once, because you asked %s to tell you when it opens. Write back if you want your address deleted.', 'taselo-soon' ), $site );
			wp_mail( $p['email'], $subject, $body, $reply );
			People::told( $p['id'] ); // once only, even if the mail server said no
		}
		if ( count( $people ) === self::EACH ) {
			wp_schedule_single_event( time() + MINUTE_IN_SECONDS, self::HOOK, array( $page ) );
		}
	}

	/** How many are still to be told, for the panel. */
	public static function waiting( string $page ): int {
		return count( People::to_tell( $page, 500 ) );
	}
}
