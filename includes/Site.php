<?php
/**
 * The waiting page, sent instead of every page of the site while Soon is on (or on the days of a closure).
 *
 * Who keeps seeing the real site: people logged in with a role chosen in the panel, and whoever has opened a preview
 * link (remembered in a cookie). The pages left open (and the privacy policy) open for everyone.
 *
 * The page is whole and alone: it does not load the theme or other plugins' files, nor anything from other sites
 * (only the statistics code an administrator may add in Settings).
 * "Coming soon" tells search engines not to list the site yet; "Closed for now" answers 503 with the moment to come
 * back, so a site that is listed keeps its place.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Site {

	public const PASS   = 'soon-pass';      // the address part of a preview link: ?soon-pass=…
	private const COOKIE = 'taselo_soon_pass';

	/** A password was written in the Keyhole layout and it opens nothing: the page says so. */
	public static bool $wrong = false;

	public function __construct( private Plugin $plugin ) {}

	public function register(): void {
		add_action( 'template_redirect', array( $this, 'gate' ), 1 );
		add_filter( 'rest_authentication_errors', array( $this, 'rest_closed' ), 99 );
	}

	/** The real site or the waiting page. */
	public function gate(): void {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_robots() || is_favicon() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || isset( $_GET[ Editor::PAGE ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only says whether this is the panel's preview.
			return;
		}
		$now = State::now();
		if ( null === $now || $this->may_see_site() ) {
			return;
		}
		$this->send( $now );
	}

	/** Logged in with a role chosen; a preview link, now or before; a page left open. */
	private function may_see_site(): bool {
		$state = State::get();
		if ( is_user_logged_in() ) {
			$user = wp_get_current_user();
			if ( array_intersect( (array) $user->roles, $state['roles'] ) || current_user_can( 'manage_options' ) || current_user_can( Settings::who() ) ) {
				return true;
			}
		}
		$asked = isset( $_GET[ self::PASS ] ) ? sanitize_text_field( wp_unslash( $_GET[ self::PASS ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a secret key that opens the real site, as a password would.
		if ( '' !== $asked && self::too_many() ) {
			$asked = '!'; // ten wrong in ten minutes: not even looked at, so passwords cannot be guessed
		}
		if ( '' !== $asked && '' !== State::pass( $asked ) ) {
			setcookie( self::COOKIE, $asked, array( 'expires' => time() + 30 * DAY_IN_SECONDS, 'path' => COOKIEPATH ?: '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
			wp_safe_redirect( remove_query_arg( self::PASS ) );
			exit;
		}
		self::$wrong = '' !== $asked;
		if ( self::$wrong ) {
			self::too_many( true );
		}
		$kept = isset( $_COOKIE[ self::COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE ] ) ) : '';
		if ( '' !== $kept && '' !== State::pass( $kept ) ) {
			return true;
		}
		$open = array_map( static fn( $p ): int => (int) ( $p['id'] ?? 0 ), $state['open'] );
		$open[] = (int) get_option( 'wp_page_for_privacy_policy' );
		return is_singular() && in_array( get_queried_object_id(), array_filter( $open ), true );
	}

	/**
	 * Wrong passwords from one address on the internet: ten in ten minutes are enough. With $add, one more.
	 * The address is kept only as a short hash, for those ten minutes.
	 */
	private static function too_many( bool $add = false ): bool {
		$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key  = 'taselo_soon_pass_' . substr( wp_hash( $ip ), 0, 16 );
		$many = (int) get_transient( $key );
		if ( $add ) {
			set_transient( $key, $many + 1, 10 * MINUTE_IN_SECONDS );
		}
		return $many >= 10;
	}

	/**
	 * While a waiting page is shown, the site's content is not given out through the REST API either: only what the
	 * waiting page itself needs, and everything for who may see the real site.
	 */
	public function rest_closed( mixed $result ): mixed {
		if ( null !== $result || is_user_logged_in() && $this->may_see_site() ) {
			return $result;
		}
		$route = isset( $GLOBALS['wp'] ) && is_object( $GLOBALS['wp'] ) ? (string) ( $GLOBALS['wp']->query_vars['rest_route'] ?? '' ) : '';
		if ( '' === $route || str_starts_with( $route, '/taselo/v1/soon-visit' ) || '/' === $route || null === State::now() ) {
			return $result;
		}
		$kept = isset( $_COOKIE[ self::COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE ] ) ) : '';
		if ( '' !== $kept && '' !== State::pass( $kept ) ) {
			return $result;
		}
		return new \WP_Error( 'taselo_soon_closed', __( 'The site is not open yet.', 'taselo-soon' ), array( 'status' => 503 ) );
	}

	/** The page, whole, and nothing after it. */
	private function send( array $now ): void {
		$data = $now['data'];
		Cache::not_this();
		if ( is_feed() ) {
			// A feed reader cannot show a page: it is told the site is away for now, and comes back later.
			status_header( 503 );
			header( 'Retry-After: 3600' );
			header( 'X-Robots-Tag: noindex, nofollow' );
			exit;
		}
		if ( 'closed' === $data['mode'] ) {
			status_header( 503 );
			header( 'Retry-After: ' . ( $now['back'] > time() ? gmdate( 'D, d M Y H:i:s', $now['back'] ) . ' GMT' : '3600' ) );
		} else {
			status_header( 200 );
			header( 'X-Robots-Tag: noindex, nofollow' );
		}
		header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
		echo $this->document( $data, $now['id'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- made in document(): every word and value escaped there.
		exit;
	}

	/**
	 * The whole HTML document of a waiting page.
	 *
	 * @param bool $preview In the panel: every layout's rules, the script that takes the changes, nothing counted.
	 */
	public function document( array $data, string $id, bool $preview = false ): string {
		$site  = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		$title = '' !== trim( (string) $data['title'] ) ? $data['title'] . ' – ' . $site : $site;
		$about = '' !== trim( (string) $data['text'] ) ? wp_trim_words( wp_strip_all_tags( (string) $data['text'] ), 30 ) : (string) get_bloginfo( 'description' );
		$icon  = get_site_icon_url( 192 );
		$head  = '<meta charset="' . esc_attr( (string) get_option( 'blog_charset' ) ) . '"><meta name="viewport" content="width=device-width, initial-scale=1">'
			. '<title>' . esc_html( $title ) . '</title>'
			. '<meta name="robots" content="noindex, nofollow">'
			. ( '' !== $about ? '<meta name="description" content="' . esc_attr( $about ) . '">' : '' )
			. '<meta property="og:title" content="' . esc_attr( $title ) . '">'
			. ( '' !== $about ? '<meta property="og:description" content="' . esc_attr( $about ) . '">' : '' )
			. ( '' !== (string) $data['picture'] ? '<meta property="og:image" content="' . esc_url( (string) $data['picture'] ) . '">' : '' )
			. ( $icon ? '<link rel="icon" href="' . esc_url( $icon ) . '">' : '' )
			. '<meta name="theme-color" content="' . esc_attr( Plugin::hex( (string) $data['bg'] ) ?: '#14170f' ) . '">';
		if ( ! $preview && '' !== Settings::head() ) {
			// The statistics code an administrator wrote in Settings, as WordPress lets them add scripts. Not in the panel's preview.
			$head .= Settings::head();
		}
		$words = array(
			'email'  => __( 'Write your email address.', 'taselo-soon' ),
			'bad'    => __( 'This email address does not look right.', 'taselo-soon' ),
			'agree'  => __( 'Tick the box to agree first.', 'taselo-soon' ),
			'wrong'  => __( 'It did not work. Try again.', 'taselo-soon' ),
			'pause'  => __( 'Pause the pictures', 'taselo-soon' ),
			'play'   => __( 'Play the pictures', 'taselo-soon' ),
		);
		$here  = array(
			'rest' => esc_url_raw( rest_url( 'taselo/v1/soon-visit/' ) ),
			'page' => $id,
		);
		// Only the files of Soon, through WordPress: not those of the theme or of other plugins.
		$v = (string) $this->plugin->get( 'version' );
		wp_register_style( 'taselo-soon-page', $this->plugin->url( 'assets/css/tsl-soon.css' ), array(), $v );
		wp_add_inline_style( 'taselo-soon-page', Layouts::css( $preview ? null : Plugin::screens( $data ) ) );
		wp_register_script( 'taselo-soon-page', $this->plugin->url( 'assets/js/tsl-soon.js' ), array(), $v, true );
		wp_add_inline_script( 'taselo-soon-page', 'window.taseloSoonWords=' . wp_json_encode( $words ) . ';window.taseloSoonSite=' . wp_json_encode( $here ) . ';', 'before' );
		$scripts = array( 'taselo-soon-page' );
		if ( $preview ) {
			wp_register_script( 'taselo-soon-frame', $this->plugin->url( 'assets/js/tsl-editor-frame.js' ), array( 'taselo-soon-page' ), $v, true );
			$scripts[] = 'taselo-soon-frame';
		}
		ob_start();
		wp_print_styles( array( 'taselo-soon-page' ) );
		$styles = (string) ob_get_clean();
		ob_start();
		wp_print_scripts( $scripts );
		$scripts = (string) ob_get_clean();
		return '<!doctype html><html ' . get_language_attributes() . '><head>' . $head . $styles . '</head><body class="tsl-soon-body">'
			. $this->plugin->page_html( $data, $id, $preview ) . $scripts . '</body></html>';
	}
}
