<?php
/**
 * The panel of taselo.soon: the waiting page as visitors will see it, autosave, undo, draft and publish; and on the
 * first page of the panel, the switch that turns it on for the whole site.
 *
 * Every change is kept in a draft. The site shows the published version until the draft is published.
 * Each save carries the number of the last one it knows, so two people cannot overwrite each other unnoticed.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

use WP_REST_Request;
use WP_REST_Response;

defined( 'ABSPATH' ) || exit;

final class Editor {

	public const PAGE    = 'taselo_soon_frame';
	private const STYLES = 'taselo_soon_styles';

	public function __construct( private Plugin $plugin ) {}

	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
		add_action( 'template_redirect', array( $this, 'page' ), 0 );
		add_action( 'admin_enqueue_scripts', array( $this, 'clothes' ), 5 );
	}

	/** The panel expanded for who left it so, before the page is drawn. */
	public function clothes( string $hook ): void {
		if ( ! str_ends_with( $hook, '_page_taselo-soon' ) || ! current_user_can( $this->plugin->capability() ) ) {
			return;
		}
		wp_register_script( 'taselo-soon-expanded', false, array(), (string) $this->plugin->get( 'version' ), false );
		wp_add_inline_script( 'taselo-soon-expanded', 'try{if(localStorage.getItem(' . wp_json_encode( 'taseloSoonExpanded-' . get_current_user_id() ) . '))document.documentElement.classList.add("tsl-expanded")}catch(e){}' );
		wp_enqueue_script( 'taselo-soon-expanded' );
	}

	public function routes(): void {
		$allowed = fn() => current_user_can( $this->plugin->capability() );
		register_rest_route(
			'taselo/v1',
			'/soon/settings',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'settings' ),
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
			)
		);
		foreach ( array( 'preview', 'draft', 'discard', 'create', 'copy', 'rename', 'trash', 'styles', 'numbers', 'state' ) as $name ) {
			register_rest_route(
				'taselo/v1',
				'/soon/' . $name,
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, $name ),
					'permission_callback' => $allowed,
				)
			);
		}
	}

	/**
	 * What the site does: on or off, which page, who sees the real site, pages left open, preview links, closures.
	 * With nothing to change, only read.
	 */
	public function state( WP_REST_Request $request ): WP_REST_Response {
		$body = (array) $request->get_json_params();
		if ( ! current_user_can( 'manage_options' ) ) {
			unset( $body['roles'], $body['links'], $body['mail_stop'] ); // who sees the real site, and the emails to everybody: administrators choose
		}
		if ( ! empty( $body['mail_stop'] ) ) {
			Mail::stop();
		}
		unset( $body['mail_stop'] );
		if ( $body ) {
			State::put( $body );
		}
		return new WP_REST_Response( $this->state_now() );
	}

	/** The state, as the panel shows it: with the preview links whole, and what visitors see now. */
	private function state_now(): array {
		$state = State::get();
		$now   = State::now( true );
		$state['links'] = ! current_user_can( 'manage_options' ) ? array() : array_map( static fn( array $l ): array => $l + array( 'url' => add_query_arg( Site::PASS, $l['key'], home_url( '/' ) ) ), $state['links'] );
		$state['mail']  = Mail::pending();
		$state['shown'] = null !== $now ? array( 'id' => $now['id'], 'closure' => null !== $now['closure'] ? (string) ( $now['closure']['name'] ?? '' ) : null ) : null;
		return $state;
	}

	/** The numbers of a waiting page; with reset, back to zero first. */
	public function numbers( WP_REST_Request $request ): WP_REST_Response {
		$id = $this->asked( $request->get_param( 'collection' ) );
		if ( null === $id ) {
			return $this->gone();
		}
		if ( $request->get_param( 'reset' ) ) {
			Visitors::reset( $id );
		}
		return new WP_REST_Response( Visitors::numbers( $id ) );
	}

	/** The settings of the whole site, for administrators only. */
	public function settings( WP_REST_Request $request ): WP_REST_Response {
		Settings::save( (array) $request->get_json_params() );
		return new WP_REST_Response( Settings::now( $this->plugin ) );
	}

	/** The waiting page asked for, if it is there. */
	private function asked( mixed $id ): ?string {
		$id = is_string( $id ) ? sanitize_key( $id ) : '';
		return '' !== $id && isset( $this->plugin->store()->collections()[ $id ] ) && current_user_can( 'edit_post', $this->plugin->store()->entry( $id ) ) ? $id : null;
	}

	private function wrong( string $code, string $message, int $status ): WP_REST_Response {
		return new WP_REST_Response( array( 'code' => $code, 'message' => $message ), $status );
	}

	private function gone(): WP_REST_Response {
		return $this->wrong( 'taselo_gone', __( 'This waiting page has been deleted.', 'taselo-soon' ), 404 );
	}

	/** Unsaved data in, HTML out: the waiting page as the site writes it, to be shown at once in the preview. */
	public function preview( WP_REST_Request $request ): WP_REST_Response {
		$clean = $this->plugin->clean( (array) $request->get_param( 'data' ) );
		return new WP_REST_Response( array( 'html' => $this->plugin->page_html( $clean, 'preview', true ) ) );
	}

	public function draft( WP_REST_Request $request ): WP_REST_Response {
		$store = $this->plugin->store();
		$id    = $this->asked( $request->get_param( 'collection' ) );
		if ( null === $id ) {
			return $this->gone();
		}
		if ( (int) $request->get_param( 'rev' ) !== $store->rev( $id ) && ! $request->get_param( 'force' ) ) {
			return $this->wrong( 'taselo_changed', __( 'Someone else has changed this waiting page.', 'taselo-soon' ), 409 );
		}
		if ( is_string( $request->get_param( 'name' ) ) ) {
			$store->rename( $id, $request->get_param( 'name' ) );
		}
		$rev = $store->write( $id, (array) $request->get_param( 'data' ) );
		if ( $request->get_param( 'publish' ) ) {
			$store->publish( $id );
		}
		$info = $store->info( $id );
		return new WP_REST_Response( array( 'rev' => $rev, 'draft' => (bool) ( $info['draft'] ?? false ), 'live' => (bool) ( $info['live'] ?? false ) ) );
	}

	/** Back to the published version. */
	public function discard( WP_REST_Request $request ): WP_REST_Response {
		$id = $this->asked( $request->get_param( 'collection' ) );
		if ( null === $id ) {
			return $this->gone();
		}
		$this->plugin->store()->discard( $id );
		return new WP_REST_Response( array( 'data' => $this->plugin->clean( $this->plugin->store()->draft( $id ) ), 'rev' => $this->plugin->store()->rev( $id ) ) );
	}

	private function made( string $id ): WP_REST_Response {
		return '' === $id ? $this->wrong( 'taselo_not_made', __( 'WordPress could not save the waiting page.', 'taselo-soon' ), 500 ) : new WP_REST_Response( array( 'id' => $id, 'name' => $this->plugin->store()->name( $id ) ) );
	}

	public function create( WP_REST_Request $request ): WP_REST_Response {
		$data = array_replace( Framework\Options::resolve( $this->plugin->options(), array(), array() ), (array) $request->get_param( 'data' ) );
		return $this->made( $this->plugin->store()->add( (string) $request->get_param( 'name' ), $data ) );
	}

	public function copy( WP_REST_Request $request ): WP_REST_Response {
		$id = $this->asked( $request->get_param( 'id' ) );
		if ( null === $id ) {
			return $this->gone();
		}
		return $this->made( $this->plugin->store()->create( $this->plugin->store()->name( $id ), $id ) );
	}

	public function rename( WP_REST_Request $request ): WP_REST_Response {
		$id = $this->asked( $request->get_param( 'id' ) );
		if ( null === $id ) {
			return $this->gone();
		}
		$this->plugin->store()->rename( $id, (string) $request->get_param( 'name' ) );
		return $this->lists();
	}

	private function lists( array $more = array() ): WP_REST_Response {
		return new WP_REST_Response( array( 'pages' => $this->pages(), 'trash' => $this->plugin->store()->buried(), 'state' => $this->state_now() ) + $more );
	}

	public function trash( WP_REST_Request $request ): WP_REST_Response {
		$store = $this->plugin->store();
		$id    = is_string( $request->get_param( 'id' ) ) ? sanitize_key( $request->get_param( 'id' ) ) : '';
		$entry = '' !== $id ? $store->entry( $id ) : 0;
		if ( ! $entry || ! current_user_can( 'delete_post', $entry ) ) {
			return $this->lists();
		}
		match ( $request->get_param( 'action' ) ) {
			'move'    => $store->bury( $id ),
			'restore' => $store->unbury( $id ),
			'delete'  => $store->erase( $id ),
			default   => null,
		};
		return $this->lists();
	}

	/** @return array<int, array<string, mixed>> */
	private function my_styles(): array {
		$saved = get_option( self::STYLES, array() );
		return is_array( $saved ) ? array_values( $saved ) : array();
	}

	public function styles( WP_REST_Request $request ): WP_REST_Response {
		$keys = array_flip( Plugin::style_keys() );
		$out  = array();
		foreach ( array_slice( (array) $request->get_param( 'styles' ), 0, 200 ) as $style ) {
			$name = is_array( $style ) ? mb_substr( sanitize_text_field( (string) ( $style['name'] ?? '' ) ), 0, 40 ) : '';
			if ( '' !== $name ) {
				$out[] = array(
					'id'     => sanitize_key( (string) ( $style['id'] ?? '' ) ) ?: uniqid(),
					'name'   => $name,
					'values' => array_intersect_key( Framework\Options::resolve( $this->plugin->options(), (array) ( $style['values'] ?? array() ), array() ), $keys ),
				);
			}
		}
		update_option( self::STYLES, $out, false );
		return new WP_REST_Response( $out );
	}

	/** @return array<int, array<string, mixed>> */
	private function pages(): array {
		$out = array();
		foreach ( $this->plugin->store()->collections() as $id => $name ) {
			$info  = $this->plugin->store()->info( (string) $id );
			$out[] = array_intersect_key( $info, array_flip( array( 'title', 'words', 'layouts', 'mode', 'until', 'picture', 'look', 'draft', 'live', 'time' ) ) ) + array(
				'id'      => (string) $id,
				'name'    => $name,
				'src'     => Cover::url( (string) $id, (int) ( $info['time'] ?? 0 ) ),
				'numbers' => Visitors::numbers( (string) $id ),
			);
		}
		return $out;
	}

	/** What Taselo Hub shows. */
	public function summary(): array {
		$pages = $this->pages();
		$count = count( $pages );
		$now   = State::now();
		$at    = static fn( string $more ): string => admin_url( 'admin.php?page=taselo-soon' . $more );
		usort( $pages, static fn( array $a, array $b ): int => (int) ( $b['time'] ?? 0 ) <=> (int) ( $a['time'] ?? 0 ) );
		$tell = array(
			'facts'    => $count ? array(
				array( number_format_i18n( $count ), _n( 'waiting page made', 'waiting pages made', $count, 'taselo-soon' ) ),
				array( null !== $now ? __( 'On', 'taselo-soon' ) : __( 'Off', 'taselo-soon' ), null !== $now ? __( 'visitors see a waiting page', 'taselo-soon' ) : __( 'visitors see your site', 'taselo-soon' ) ),
			) : array(),
			'open'     => $count ? __( 'Open Soon', 'taselo-soon' ) : __( 'Make your waiting page', 'taselo-soon' ),
			'new'      => $count ? array( __( 'New waiting page', 'taselo-soon' ), $at( '&new=1' ) ) : array(),
			'settings' => current_user_can( 'manage_options' ) ? $at( '&settings=1' ) : '',
			'todo'     => null !== $now ? array(
				__( 'Soon is on: visitors see a waiting page instead of your site.', 'taselo-soon' ),
				__( 'Turn it off', 'taselo-soon' ),
				$at( '' ),
			) : array(),
			'recent'   => array_map(
				static fn( array $n ): array => array( 'title' => $n['name'], 'url' => $at( '&collection=' . rawurlencode( $n['id'] ) ), 'src' => Cover::url( $n['id'], (int) ( $n['time'] ?? 0 ) ) ),
				array_slice( $pages, 0, 4 )
			),
			'levels'   => array(
				array(
					'name'  => __( 'What it does', 'taselo-soon' ),
					'state' => 'on',
					'items' => array(
						__( 'All of it free: no Pro, no ads in your dashboard, no plugin installed by itself', 'taselo-soon' ),
						__( '50 layouts, one for each screen: with a picture, words first, shop signs, closed for a while', 'taselo-soon' ),
						__( 'Coming soon, or Closed for now: what Google is told, so the site keeps its place', 'taselo-soon' ),
						__( 'You keep seeing your real site; so do the roles you choose, and whoever has a preview link or its password', 'taselo-soon' ),
						__( 'Closures planned ahead: holidays every year, a day of the week, a day of stocktaking', 'taselo-soon' ),
						__( 'Tell me when you open: email sign-ups kept on your site, and one email to all of them when you open', 'taselo-soon' ),
						__( 'A countdown to the opening day, how far the work is, your contacts and social pages', 'taselo-soon' ),
						__( 'Several waiting pages saved: one for the holidays, one for works', 'taselo-soon' ),
						__( 'A light page: not your theme, no files from other sites, nothing for Google to hold against you', 'taselo-soon' ),
					),
				),
			),
		);
		/** Another plugin adds what it brings. */
		return (array) apply_filters( 'taselo_soon_hub', $tell );
	}

	/** Everything the panel needs, sent with the page. */
	public function data( string $collection ): array {
		$home    = '' === $collection || ! isset( $_GET['collection'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- navigation only.
		$store   = $this->plugin->store();
		$info    = '' !== $collection ? $store->info( $collection ) : array();
		$layouts = array();
		foreach ( Layouts::all() as $key => $layout ) {
			$layouts[] = array( 'key' => $key, 'label' => $layout['label'], 'text' => $layout['text'], 'family' => (string) ( $layout['family'] ?? '' ), 'art' => (string) ( $layout['art'] ?? '' ), 'looks' => Plugin::looks_of( $layout ) );
		}
		$roles = array();
		foreach ( wp_roles()->roles as $key => $role ) {
			$roles[] = array( 'key' => (string) $key, 'label' => translate_user_role( (string) $role['name'] ) );
		}
		$data = array(
			'collection' => $collection,
			'name'       => '' !== $collection ? $store->name( $collection ) : '',
			'home'       => $home,
			'data'       => $this->plugin->clean( '' !== $collection ? $store->draft( $collection ) : array() ),
			'rev'        => '' !== $collection ? $store->rev( $collection ) : 0,
			'draft'      => (bool) ( $info['draft'] ?? false ),
			'live'       => (bool) ( $info['live'] ?? false ),
			'pages'      => $this->pages(),
			'trash'      => $store->buried(),
			'state'      => $this->state_now(),
			'roles'      => $roles,
			'admin'      => current_user_can( 'manage_options' ),
			'options'    => Framework\Options::for_editor( $this->plugin->options(), array() ),
			'defaults'   => Framework\Options::resolve( $this->plugin->options(), array(), array() ),
			'layouts'    => $layouts,
			'styleKeys'  => Plugin::style_keys(),
			'styles'     => $this->my_styles(),
			'yours'      => self::yours(), // the colours of the site, chosen in Settings, as a quick style
			'user'       => get_current_user_id(),
			'settings'   => current_user_can( 'manage_options' ) ? Settings::now( $this->plugin ) : null,
			'signups'    => People::allowed() ? array( 'count' => People::count() ) : null, // the email addresses: administrators only
			'numbers'    => '' !== $collection ? Visitors::numbers( $collection ) : null,
			'waiting'    => '' !== $collection && People::allowed() ? Mail::waiting( $collection ) : 0,
			'frame'      => add_query_arg( self::PAGE, wp_create_nonce( self::PAGE ), home_url( '/' ) ),
			'path'       => '/taselo/v1/soon',
			'site'       => home_url( '/' ),
			'siteName'   => wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES ),
			'today'      => current_datetime()->format( 'Y-m-d' ),
			'text'       => Texts::all(),
		);
		/** Another plugin adds what its panel needs. */
		return (array) apply_filters( 'taselo_soon_panel_data', $data );
	}

	/**
	 * The preview: an empty waiting page, with every layout's rules and the script that takes what the panel sends.
	 * Shown alone, as visitors will see it.
	 */
	public function page(): void {
		if ( ! isset( $_GET[ self::PAGE ] ) ) {
			return;
		}
		if ( ! current_user_can( $this->plugin->capability() ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET[ self::PAGE ] ) ), self::PAGE ) ) {
			wp_die( esc_html__( 'This preview has expired. Reload the panel.', 'taselo-soon' ), '', array( 'response' => 403 ) );
		}
		Cache::not_this();
		header( 'Content-Type: text/html; charset=' . get_option( 'blog_charset' ) );
		$empty = $this->plugin->clean( array() );
		echo ( new Site( $this->plugin ) )->document( $empty, 'preview', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- made in Site::document(): every word and value escaped there.
		exit;
	}

	/** The colours of the site (Settings, for every Taselo plugin) as a quick style, offered before those of the layout; null when there are none. */
	public static function yours(): ?array {
		$c = Framework\Hub::site_colours();
		if ( '' === $c['main'] ) {
			return null;
		}
		$values = array( 'accent' => $c['main'] );
		if ( '' !== $c['ink'] ) {
			$values['ink'] = $c['ink'];
		}
		if ( '' !== $c['bg'] ) {
			$values['bg'] = $c['bg'];
		}
		return array(
			'key'    => 'yours',
			'label'  => __( 'Your colours', 'taselo-soon' ),
			'title'  => __( 'The colours of your site, chosen in Settings', 'taselo-soon' ),
			'values' => (object) $values,
		);
	}
}
