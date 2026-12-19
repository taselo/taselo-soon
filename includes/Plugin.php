<?php
/**
 * taselo.soon: one beautiful page for visitors while the site is being built or the shop is closed.
 *
 * A waiting page is its words (a logo, a heading, a few lines, a countdown, how far the work is, a sign-up, the
 * contacts), a layout for each screen (see Layouts) and how it looks. The site shows one of them instead of every
 * page when Soon is on, or on the days of a closure (see Site). Who looks after the site keeps seeing the real one.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Plugin extends Framework\Plugin {

	private ?Page_Store $pages = null;

	/** Who makes the waiting pages: chosen in the Settings of the panel. Administrators always can. */
	public function capability(): string {
		return Settings::who();
	}

	public function store(): Page_Store {
		return $this->pages ??= new Page_Store( $this );
	}

	public function config(): array {
		return array(
			'slug'           => 'taselo-soon',
			'name'           => 'Taselo Soon',
			'short'          => 'soon',
			'short_name'     => 'Soon',
			'description'    => fn() => __( 'Coming soon and maintenance page: even your closed sign looks good.', 'taselo-soon' ),
			'version'        => TASELO_SOON_VERSION,
			'file'           => TASELO_SOON_FILE,
			'color'          => '#84CC16',
			'color_text'     => '#4D7C0F',
			'schema'         => 'taselo/soon@1',
			'collections'    => fn() => array(
				'singular' => __( 'waiting page', 'taselo-soon' ),
				'plural'   => __( 'Waiting pages', 'taselo-soon' ),
				'new'      => __( 'New waiting page', 'taselo-soon' ),
				'name'     => __( 'Name of this waiting page', 'taselo-soon' ),
			),
			'hub'            => fn() => ( new Editor( $this ) )->summary(),
			'editor'         => true,
			'strict'         => true,
			'rest'           => false, // Its own routes: see Editor.
			'block'          => false, // A waiting page takes the whole site: it is never placed in a page.
			'inline_options' => false,
			'capability'     => 'edit_pages',
			'defaults'       => array(
				'pictures' => array(), // the pictures of Slideshow, after the first: [ { url, alt } ]
			),
			'options'        => fn() => self::all_options(),
		);
	}

	/**
	 * Every option, in its tab (panel): Design, Words, Use it. The options of Design follow the standard order of
	 * Taselo: the scene, the photos, movement, texts and buttons, on the page.
	 */
	private static function all_options(): array {
		$layouts = Layouts::labels();
		$layout  = __( 'Layout', 'taselo-soon' );
		$scene   = __( 'The scene', 'taselo-soon' );
		$photos  = __( 'Photos', 'taselo-soon' );
		$moving  = __( 'Movement', 'taselo-soon' );
		$texts   = __( 'Texts and buttons', 'taselo-soon' );
		$page    = __( 'On the page', 'taselo-soon' );
		$words   = __( 'Words', 'taselo-soon' );
		$use     = __( 'Use it', 'taselo-soon' );
		$with    = static fn( string ...$keys ): array => array( 'any', array_map( static fn( string $screen ): array => array( $screen, $keys ), array( 'layout', 'layout_tablet', 'layout_phone' ) ) );
		return (array) apply_filters(
			'taselo_soon_options',
			array(
				array( 'key' => 'layout', 'type' => 'select', 'label' => __( 'On a computer', 'taselo-soon' ), 'panel' => $layout, 'choices' => $layouts, 'default' => 'poster' ),
				array( 'key' => 'layout_tablet', 'type' => 'select', 'label' => __( 'On a tablet', 'taselo-soon' ), 'panel' => $layout, 'choices' => $layouts, 'default' => 'poster' ),
				array( 'key' => 'layout_phone', 'type' => 'select', 'label' => __( 'On a phone', 'taselo-soon' ), 'panel' => $layout, 'choices' => $layouts, 'default' => 'poster' ),
				array( 'key' => 'side', 'type' => 'segmented', 'label' => __( 'Picture side', 'taselo-soon' ), 'panel' => $layout, 'choices' => array( 'start' => __( 'Left', 'taselo-soon' ), 'end' => __( 'Right', 'taselo-soon' ) ), 'default' => 'start', 'show_if' => $with( 'split' ) ),

				array( 'key' => 'bg', 'type' => 'color', 'label' => __( 'Background', 'taselo-soon' ), 'panel' => $scene, 'default' => '#14170f' ),
				array( 'key' => 'ink', 'type' => 'color', 'label' => __( 'Text', 'taselo-soon' ), 'panel' => $scene, 'default' => '', 'help' => __( 'Automatic: white or black, whichever reads better on the background.', 'taselo-soon' ) ),
				array( 'key' => 'accent', 'type' => 'color', 'label' => __( 'Buttons and details', 'taselo-soon' ), 'panel' => $scene, 'default' => '#a3e635' ),
				array( 'key' => 'font', 'type' => 'segmented', 'label' => __( 'Letters', 'taselo-soon' ), 'panel' => $scene, 'choices' => array( 'modern' => __( 'Modern', 'taselo-soon' ), 'classic' => __( 'Classic', 'taselo-soon' ), 'round' => __( 'Round', 'taselo-soon' ), 'type' => __( 'Typewriter', 'taselo-soon' ) ), 'default' => 'modern', 'help' => __( 'The letters of the visitor\'s own device: nothing is asked of other sites, and the page opens at once.', 'taselo-soon' ) ),

				array( 'key' => 'picture', 'type' => 'media', 'label' => __( 'Picture', 'taselo-soon' ), 'panel' => $photos, 'default' => '', 'media_types' => array( 'image' ), 'help' => __( 'Your shop, your work, your street. Minimal and Chalkboard do not show it.', 'taselo-soon' ) ),
				array( 'key' => 'picture_alt', 'type' => 'text', 'label' => __( 'What the picture shows', 'taselo-soon' ), 'panel' => $photos, 'default' => '', 'show_if' => array( 'picture', array( '!' ) ), 'help' => __( 'For who cannot see it. Empty if it is only decoration.', 'taselo-soon' ) ),
				array( 'key' => 'dim', 'type' => 'range', 'label' => __( 'Darker picture', 'taselo-soon' ), 'panel' => $photos, 'min' => 0, 'max' => 80, 'step' => 5, 'unit' => '%', 'default' => 35, 'show_if' => array( 'picture', array( '!' ) ), 'help' => __( 'So the words on it read well.', 'taselo-soon' ) ),

				array( 'key' => 'motion', 'type' => 'toggle', 'label' => __( 'Gentle movement', 'taselo-soon' ), 'panel' => $moving, 'default' => true, 'help' => __( 'A sign swings, a shutter rises, then all stands still; never for visitors who asked for less movement.', 'taselo-soon' ) ),
				array( 'key' => 'speed', 'type' => 'range', 'label' => __( 'Each picture for', 'taselo-soon' ), 'panel' => $moving, 'min' => 3, 'max' => 12, 'unit' => 's', 'default' => 6, 'show_if' => $with( 'slideshow' ) ),

				array( 'key' => 'scale', 'type' => 'segmented', 'label' => __( 'Size of the heading', 'taselo-soon' ), 'panel' => $texts, 'choices' => array( 's' => __( 'Small', 'taselo-soon' ), 'm' => __( 'Medium', 'taselo-soon' ), 'l' => __( 'Large', 'taselo-soon' ) ), 'default' => 'm' ),
				array( 'key' => 'buttons', 'type' => 'segmented', 'label' => __( 'Shape of the buttons', 'taselo-soon' ), 'panel' => $texts, 'choices' => array( 'round' => __( 'Round', 'taselo-soon' ), 'soft' => __( 'Soft', 'taselo-soon' ), 'square' => __( 'Square', 'taselo-soon' ) ), 'default' => 'round' ),

				array( 'key' => 'align', 'type' => 'segmented', 'label' => __( 'Words', 'taselo-soon' ), 'panel' => $page, 'choices' => array( 'start' => __( 'On the left', 'taselo-soon' ), 'center' => __( 'In the middle', 'taselo-soon' ) ), 'default' => 'center', 'help' => __( 'Signs and the postcard keep their own.', 'taselo-soon' ) ),
				array( 'key' => 'radius', 'type' => 'range', 'label' => __( 'Round corners', 'taselo-soon' ), 'panel' => $page, 'min' => 0, 'max' => 32, 'unit' => 'px', 'default' => 14 ),
				array( 'key' => 'width_fit', 'type' => 'segmented', 'label' => __( 'Width', 'taselo-soon' ), 'panel' => $page, 'choices' => array( 'auto' => __( 'Automatic', 'taselo-soon' ), 'own' => __( 'Custom', 'taselo-soon' ) ), 'default' => 'auto', 'help' => __( 'Automatic: each layout keeps the words as wide as they read best.', 'taselo-soon' ) ),
				array( 'key' => 'max_width', 'type' => 'range', 'label' => __( 'Largest width of the words', 'taselo-soon' ), 'panel' => $page, 'min' => 320, 'max' => 1100, 'step' => 10, 'unit' => 'px', 'default' => 620, 'show_if' => array( 'width_fit', array( 'own' ) ) ),
				array( 'key' => 'height_fit', 'type' => 'segmented', 'label' => __( 'Height', 'taselo-soon' ), 'panel' => $page, 'choices' => array( 'auto' => __( 'Automatic', 'taselo-soon' ), 'own' => __( 'Custom', 'taselo-soon' ) ), 'default' => 'auto', 'help' => __( 'Automatic: as tall as the screen, longer when the words need it.', 'taselo-soon' ) ),
				array( 'key' => 'min_height', 'type' => 'range', 'label' => __( 'Smallest height', 'taselo-soon' ), 'panel' => $page, 'min' => 50, 'max' => 100, 'step' => 5, 'unit' => '%', 'default' => 100, 'show_if' => array( 'height_fit', array( 'own' ) ), 'help' => __( 'Of the height of the screen.', 'taselo-soon' ) ),

				array( 'key' => 'logo', 'type' => 'media', 'label' => __( 'Logo', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'media_types' => array( 'image' ), 'help' => __( 'Empty: the name of your site, in letters.', 'taselo-soon' ) ),
				array( 'key' => 'kicker', 'type' => 'text', 'label' => __( 'Small line on top', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => __( 'Coming soon', 'taselo-soon' ) ),
				array( 'key' => 'title', 'type' => 'text', 'label' => __( 'Heading', 'taselo-soon' ), 'panel' => $words, 'default' => '' ),
				array( 'key' => 'text', 'type' => 'text', 'ui' => 'area', 'label' => __( 'A few lines', 'taselo-soon' ), 'panel' => $words, 'default' => '' ),
				array( 'key' => 'button', 'type' => 'text', 'label' => __( 'Button', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => __( 'Visit our old shop', 'taselo-soon' ) ),
				array( 'key' => 'link', 'type' => 'url', 'label' => __( 'Where it goes', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'show_if' => array( 'button', array( '!' ) ) ),
				array( 'key' => 'until', 'type' => 'date', 'label' => __( 'Opening day', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'help' => __( 'With a day, the page counts down to it; and Google is told when to come back.', 'taselo-soon' ) ),
				array( 'key' => 'until_time', 'type' => 'text', 'ui' => 'time', 'label' => __( 'At', 'taselo-soon' ), 'panel' => $words, 'default' => '09:00', 'show_if' => array( 'until', array( '!' ) ) ),
				array( 'key' => 'clock', 'type' => 'toggle', 'label' => __( 'Show the countdown', 'taselo-soon' ), 'panel' => $words, 'default' => true, 'show_if' => array( 'until', array( '!' ) ), 'help' => __( 'Countdown and Postcard always show the day.', 'taselo-soon' ) ),
				array( 'key' => 'progress', 'type' => 'range', 'label' => __( 'How far the work is', 'taselo-soon' ), 'panel' => $words, 'min' => 0, 'max' => 100, 'step' => 5, 'unit' => '%', 'default' => null, 'nullable' => true, 'help' => __( 'Automatic: not shown. Building always shows it.', 'taselo-soon' ) ),
				array( 'key' => 'signup', 'type' => 'toggle', 'label' => __( 'Tell me when you open', 'taselo-soon' ), 'panel' => $words, 'default' => true, 'help' => __( 'Visitors leave their email address. It stays on your site: see it in Sign-ups.', 'taselo-soon' ) ),
				array( 'key' => 'signup_words', 'type' => 'text', 'label' => __( 'Words before the form', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => __( 'Empty: none, the lines above say it', 'taselo-soon' ), 'show_if' => array( 'signup', array( 'true' ) ) ),
				array( 'key' => 'signup_name', 'type' => 'toggle', 'label' => __( 'Ask for the name too', 'taselo-soon' ), 'panel' => $words, 'default' => false, 'show_if' => array( 'signup', array( 'true' ) ) ),
				array( 'key' => 'signup_button', 'type' => 'text', 'label' => __( 'Its button', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => __( 'Notify me', 'taselo-soon' ), 'show_if' => array( 'signup', array( 'true' ) ) ),
				array( 'key' => 'signup_consent', 'type' => 'text', 'label' => __( 'What they agree to', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => __( 'Email me when the site opens.', 'taselo-soon' ), 'show_if' => array( 'signup', array( 'true' ) ), 'help' => __( 'Beside a box to tick, with your privacy policy linked: nobody is signed up without ticking it.', 'taselo-soon' ) ),
				array( 'key' => 'signup_thanks', 'type' => 'text', 'label' => __( 'Once signed up', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => __( 'Thank you: we will write when we open.', 'taselo-soon' ), 'show_if' => array( 'signup', array( 'true' ) ) ),
				array( 'key' => 'phone', 'type' => 'text', 'label' => __( 'Phone', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => '+44 20 7946 0000' ),
				array( 'key' => 'email', 'type' => 'text', 'label' => __( 'Email', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => 'hello@example.com' ),
				array( 'key' => 'address', 'type' => 'text', 'label' => __( 'Address', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'help' => __( 'It opens on the map of the visitor\'s phone.', 'taselo-soon' ) ),
				array( 'key' => 'hours', 'type' => 'text', 'label' => __( 'Opening hours', 'taselo-soon' ), 'panel' => $words, 'default' => '', 'placeholder' => __( 'Tue–Sat 9–18', 'taselo-soon' ) ),
				array( 'key' => 'instagram', 'type' => 'url', 'label' => 'Instagram', 'panel' => $words, 'default' => '', 'placeholder' => 'https://instagram.com/…' ),
				array( 'key' => 'facebook', 'type' => 'url', 'label' => 'Facebook', 'panel' => $words, 'default' => '', 'placeholder' => 'https://facebook.com/…' ),
				array( 'key' => 'tiktok', 'type' => 'url', 'label' => 'TikTok', 'panel' => $words, 'default' => '', 'placeholder' => 'https://tiktok.com/@…' ),
				array( 'key' => 'youtube', 'type' => 'url', 'label' => 'YouTube', 'panel' => $words, 'default' => '', 'placeholder' => 'https://youtube.com/@…' ),
				array( 'key' => 'whatsapp', 'type' => 'text', 'label' => 'WhatsApp', 'panel' => $words, 'default' => '', 'placeholder' => '+44 7700 900000', 'help' => __( 'The number: a tap opens a chat with you.', 'taselo-soon' ) ),

				array( 'key' => 'mode', 'type' => 'segmented', 'label' => __( 'What the site is', 'taselo-soon' ), 'panel' => $use, 'choices' => array( 'soon' => __( 'Coming soon', 'taselo-soon' ), 'closed' => __( 'Closed for now', 'taselo-soon' ) ), 'default' => 'soon', 'help' => __( 'Coming soon: Google waits to list a new site. Closed for now: Google comes back later and the site keeps its place.', 'taselo-soon' ) ),
				array( 'key' => 'open_mail', 'type' => 'toggle', 'label' => __( 'Email the sign-ups when you open', 'taselo-soon' ), 'panel' => $use, 'default' => true, 'help' => __( 'When this page goes away, WordPress sends one email to each address given on it, once.', 'taselo-soon' ) ),
				array( 'key' => 'open_subject', 'type' => 'text', 'label' => __( 'Its subject', 'taselo-soon' ), 'panel' => $use, 'default' => '', 'placeholder' => __( 'We are open!', 'taselo-soon' ), 'show_if' => array( 'open_mail', array( 'true' ) ) ),
				array( 'key' => 'open_text', 'type' => 'text', 'ui' => 'area', 'label' => __( 'Its words', 'taselo-soon' ), 'panel' => $use, 'default' => '', 'placeholder' => __( 'Thank you for waiting: the doors are open. Come and see us.', 'taselo-soon' ), 'show_if' => array( 'open_mail', array( 'true' ) ), 'help' => __( 'The address of your site follows them, as a link.', 'taselo-soon' ) ),
			),
			array(
				'layout' => $layout,
				'scene'  => $scene,
				'photos' => $photos,
				'moving' => $moving,
				'texts'  => $texts,
				'page'   => $page,
				'words'  => $words,
				'use'    => $use,
			)
		);
	}

	/** The options that are a design: what a style keeps. @return string[] */
	public static function style_keys(): array {
		return array( 'bg', 'ink', 'accent', 'font', 'scale', 'buttons', 'radius', 'dim' );
	}

	/**
	 * Quick styles: looks made of options that exist, three for each layout (layout.php: looks). A look is for the
	 * whole page, on every screen; the panel offers those of the layout of the screen shown.
	 *
	 * @return array<string, array{label: string, values: array<string, mixed>}>
	 */
	public static function looks(): array {
		return (array) apply_filters(
			'taselo_soon_looks',
			array(
				'night'  => array( 'label' => __( 'Night', 'taselo-soon' ), 'values' => array( 'bg' => '#14170f', 'accent' => '#a3e635', 'font' => 'modern', 'radius' => 14 ) ),
				'paper'  => array( 'label' => __( 'Paper', 'taselo-soon' ), 'values' => array( 'bg' => '#faf8f3', 'ink' => '#1c1917', 'accent' => '#1c1917', 'font' => 'classic', 'radius' => 4, 'buttons' => 'square' ) ),
				'lime'   => array( 'label' => __( 'Lime', 'taselo-soon' ), 'values' => array( 'bg' => '#d9f99d', 'ink' => '#1a2e05', 'accent' => '#1a2e05', 'font' => 'modern', 'radius' => 20 ) ),
				'cafe'   => array( 'label' => __( 'Café', 'taselo-soon' ), 'values' => array( 'bg' => '#f6efe4', 'ink' => '#3f2d1d', 'accent' => '#9a3412', 'font' => 'classic', 'radius' => 10, 'buttons' => 'soft' ) ),
				'kraft'  => array( 'label' => __( 'Kraft', 'taselo-soon' ), 'values' => array( 'bg' => '#d6b98c', 'ink' => '#3f2d16', 'accent' => '#3f2d16', 'font' => 'type', 'radius' => 6, 'buttons' => 'soft' ) ),
				'chalk'  => array( 'label' => __( 'Chalk', 'taselo-soon' ), 'values' => array( 'bg' => '#23302a', 'ink' => '#f4f1ea', 'accent' => '#fde68a', 'font' => 'round', 'radius' => 0, 'buttons' => 'square' ) ),
				'neon'   => array( 'label' => __( 'Neon', 'taselo-soon' ), 'values' => array( 'bg' => '#0b0a14', 'ink' => '#fdf4ff', 'accent' => '#f472b6', 'font' => 'round', 'radius' => 18 ) ),
				'ocean'  => array( 'label' => __( 'Ocean', 'taselo-soon' ), 'values' => array( 'bg' => '#0c2a43', 'accent' => '#fbbf24', 'font' => 'modern', 'radius' => 12 ) ),
				'blush'  => array( 'label' => __( 'Blush', 'taselo-soon' ), 'values' => array( 'bg' => '#fdf2f4', 'ink' => '#4c0519', 'accent' => '#be123c', 'font' => 'classic', 'radius' => 24 ) ),
				'steel'  => array( 'label' => __( 'Steel', 'taselo-soon' ), 'values' => array( 'bg' => '#e7e5e4', 'ink' => '#1c1917', 'accent' => '#ea580c', 'font' => 'modern', 'radius' => 2, 'buttons' => 'square' ) ),
				'gold'   => array( 'label' => __( 'Gold', 'taselo-soon' ), 'values' => array( 'bg' => '#111111', 'ink' => '#f5f0e6', 'accent' => '#d4a94e', 'font' => 'classic', 'radius' => 0, 'buttons' => 'square' ) ),
				'sea'    => array( 'label' => __( 'Seaside', 'taselo-soon' ), 'values' => array( 'bg' => '#f0f7f7', 'ink' => '#134e4a', 'accent' => '#0f766e', 'font' => 'round', 'radius' => 18, 'buttons' => 'soft' ) ),
			)
		);
	}

	/** The quick styles of a layout, as the panel offers them. @return array<int, array{key: string, label: string, values: object}> */
	public static function looks_of( array $layout ): array {
		$all  = self::looks();
		$keys = self::style_keys();
		$out  = array();
		foreach ( (array) ( $layout['looks'] ?? array() ) as $key ) {
			if ( is_string( $key ) && isset( $all[ $key ]['values'] ) ) {
				$out[] = array(
					'key'    => $key,
					'label'  => (string) $all[ $key ]['label'],
					'values' => (object) array_intersect_key( (array) $all[ $key ]['values'], array_flip( $keys ) ),
				);
			}
		}
		return $out;
	}

	public function sanitize( array $data, array $before = array() ): array {
		return $this->clean( $data );
	}

	/** The data of a waiting page, cleaned. Saves nothing. */
	public function clean( array $data ): array {
		$out = Framework\Options::resolve( $this->options(), array(), $data );
		// The lines keep their breaks, and a few marks: bold, italic, links.
		$out['text']      = mb_substr( trim( wp_kses( str_replace( "\r", '', (string) ( $data['text'] ?? '' ) ), self::marks() ) ), 0, 2000 );
		$out['open_text'] = mb_substr( trim( sanitize_textarea_field( (string) ( $data['open_text'] ?? '' ) ) ), 0, 2000 );
		foreach ( array( 'kicker' => 60, 'title' => 120, 'button' => 60, 'picture_alt' => 200, 'signup_words' => 200, 'signup_button' => 40, 'signup_consent' => 300, 'signup_thanks' => 160, 'phone' => 40, 'email' => 120, 'address' => 200, 'hours' => 120, 'whatsapp' => 40, 'open_subject' => 120 ) as $key => $most ) {
			$out[ $key ] = mb_substr( (string) $out[ $key ], 0, $most );
		}
		$out['email']      = is_email( trim( $out['email'] ) ) ? trim( $out['email'] ) : '';
		$out['until_time'] = preg_match( '~^([01]\d|2[0-3]):[0-5]\d$~', (string) $out['until_time'] ) ? $out['until_time'] : '09:00';
		$pictures          = array();
		foreach ( array_slice( (array) ( $data['pictures'] ?? array() ), 0, 12 ) as $pic ) {
			$url = is_array( $pic ) ? esc_url_raw( (string) ( $pic['url'] ?? '' ) ) : '';
			if ( '' !== $url ) {
				$pictures[] = array( 'url' => $url, 'alt' => mb_substr( sanitize_text_field( (string) ( $pic['alt'] ?? '' ) ), 0, 200 ) );
			}
		}
		$out['pictures'] = $pictures;
		return $out;
	}

	/** The marks the lines may have. */
	private static function marks(): array {
		return array(
			'a'      => array( 'href' => true ),
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
		);
	}

	protected function register(): void {
		add_action( 'init', array( Page_Store::class, 'types' ), 1 );
		add_filter( 'map_meta_cap', array( Page_Store::class, 'caps' ), 10, 4 );
		( new Editor( $this ) )->register();
		( new Site( $this ) )->register();
		( new Visitors( $this ) )->register();
		People::register();
		Logo::register();
		Cover::register();
		Bar::register();
		Mail::register();
	}

	/**
	 * The layout a waiting page has on each screen.
	 *
	 * @return array{computer: string, tablet: string, phone: string}
	 */
	public static function screens( array $o ): array {
		$all = Layouts::all();
		$one = static fn( string $key, string $usual ): string => isset( $all[ $key ] ) ? $key : $usual;
		return array(
			'computer' => $one( (string) ( $o['layout'] ?? 'poster' ), 'poster' ),
			'tablet'   => $one( (string) ( $o['layout_tablet'] ?? 'poster' ), 'poster' ),
			'phone'    => $one( (string) ( $o['layout_phone'] ?? 'poster' ), 'poster' ),
		);
	}

	/** White or ink, whichever reads better on a colour. */
	public static function ink_on( string $hex ): string {
		[ $r, $g, $b ] = array_map(
			static function ( string $two ): float {
				$c = hexdec( $two ) / 255;
				return $c <= 0.03928 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4;
			},
			str_split( substr( $hex, 1 ), 2 )
		);
		$light = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
		return 1.05 / ( $light + 0.05 ) >= 4.5 ? '#ffffff' : '#0a0a0a';
	}

	public static function hex( string $value ): string {
		$hex = (string) sanitize_hex_color( $value );
		return 4 === strlen( $hex ) ? '#' . $hex[1] . $hex[1] . $hex[2] . $hex[2] . $hex[3] . $hex[3] : $hex;
	}

	/** The letters of each choice: those of the visitor's device, nothing downloaded. */
	public const FONTS = array(
		'modern'  => 'ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
		'classic' => '"Iowan Old Style", "Palatino Linotype", Palatino, "Book Antiqua", Georgia, "Times New Roman", serif',
		'round'   => 'ui-rounded, "SF Pro Rounded", "Arial Rounded MT Bold", "Nunito", "Varela Round", system-ui, sans-serif',
		'type'    => '"Courier Prime", "American Typewriter", "Courier New", ui-monospace, monospace',
	);

	/** The marks of the social sites, drawn with lines. */
	private const SOCIAL = array(
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
		'facebook'  => '<path d="M14 21v-8h3l.5-3.5H14V7.6c0-1 .3-1.7 1.8-1.7H18V2.8C17.6 2.7 16.5 2.6 15.3 2.6 12.7 2.6 11 4.2 11 7v2.5H8V13h3v8"/>',
		'tiktok'    => '<path d="M14 3v12.5a3.5 3.5 0 1 1-3.5-3.5M14 3c.4 2.6 2.2 4.4 5 4.6"/>',
		'youtube'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9.2v5.6l4.8-2.8z" fill="currentColor"/>',
		'whatsapp'  => '<path d="M4 20l1.2-4A8 8 0 1 1 8 19z"/><path d="M9 8.6c.3 2.6 2.6 5.1 5.4 5.6l1.1-1.2-1.6-.9-.8.8c-1-.4-1.9-1.3-2.4-2.4l.8-.8-.9-1.6z" fill="currentColor" stroke="none"/>',
	);

	/** Contact lines: how each is drawn. */
	private const ICONS = array(
		'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'email'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'address' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'hours'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
	);

	/**
	 * A waiting page in HTML: the whole of what visitors see.
	 *
	 * @param string $id    Its id: for the sign-up and the numbers.
	 * @param bool   $here  In the panel's preview: nothing is counted.
	 */
	public function page_html( array $data, string $id, bool $here = false ): string {
		$o      = array_replace( Framework\Options::resolve( $this->options(), array(), array() ), $data );
		$bg     = self::hex( (string) $o['bg'] ) ?: '#14170f';
		$ink    = self::hex( (string) $o['ink'] ) ?: self::ink_on( $bg );
		$accent = self::hex( (string) $o['accent'] ) ?: '#a3e635';
		$style  = '--s-bg:' . $bg . ';--s-ink:' . $ink . ';--s-accent:' . $accent . ';--s-on:' . self::ink_on( $accent );
		$style .= ';--s-radius:' . (int) $o['radius'] . 'px;--s-btn:' . ( array( 'soft' => '10px', 'square' => '0px' )[ $o['buttons'] ] ?? '999px' );
		$style .= ';--s-font:' . ( self::FONTS[ $o['font'] ] ?? self::FONTS['modern'] );
		$style .= ';--s-dim:' . ( (int) $o['dim'] / 100 );
		$style .= ';--s-speed:' . max( 3, (int) $o['speed'] ) . 's';
		$style .= 'own' === $o['width_fit'] ? ';--s-width:' . (int) $o['max_width'] . 'px' : '';
		$style .= 'own' === $o['height_fit'] ? ';--s-high:' . (int) $o['min_height'] . 'vh' : '';
		$safe   = static fn( string $say ): string => str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), esc_html( $say ) ); // never a shortcode
		$site   = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		$title  = '' !== trim( (string) $o['title'] ) ? (string) $o['title'] : '';

		// The scene: the pictures and the parts that only decorate.
		$pics = array();
		if ( '' !== (string) $o['picture'] ) {
			$pics[] = array( 'url' => (string) $o['picture'], 'alt' => (string) $o['picture_alt'] );
		}
		foreach ( (array) $o['pictures'] as $pic ) {
			$pics[] = (array) $pic;
		}
		$scene = '';
		$all   = (bool) array_intersect( array( 'polaroid', 'mosaic', 'film' ), self::screens( $o ) ); // Instant photos, Photo mosaic and Film strip show every picture at once
		foreach ( $pics as $n => $pic ) {
			$scene .= '<img class="tsl-soon__pic' . ( 0 === $n ? ' is-on' : '' ) . '" src="' . esc_url( (string) $pic['url'] ) . '" alt="' . esc_attr( 0 === $n ? (string) $pic['alt'] : '' ) . '"' . ( 0 === $n ? ' fetchpriority="high"' : ( $all ? '' : ' loading="lazy"' ) ) . ' decoding="async">';
		}
		$band = '';
		if ( in_array( 'marquee', self::screens( $o ), true ) ) { // Marquee: two bands of words that slide across the picture, then stop
			$say  = trim( (string) $o['kicker'] ) . ( '' !== (string) $o['until'] ? ' ✦ ' . wp_date( 'j F', (int) get_gmt_from_date( $o['until'] . ' 12:00:00', 'U' ) ) : '' );
			$say  = '' !== trim( $say, ' ✦' ) ? $say : $site;
			$line = str_repeat( '<b>' . $safe( $say ) . '</b><b>✦</b>', 8 );
			$band = '<span class="tsl-soon__band" aria-hidden="true"><span>' . $line . '</span><span>' . $line . '</span></span>';
		}
		if ( $pics ) { // Bigtype and Bento draw the first picture inside a shape
			$style .= ';--s-pic:url("' . esc_url( (string) $pics[0]['url'] ) . '")';
		}
		$scene = '<div class="tsl-soon__scene"><div class="tsl-soon__pics">' . $scene . '</div><span class="tsl-soon__deco" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span>' . $band . '</div>';

		// The words.
		$logo  = '' !== (string) $o['logo']
			? '<img class="tsl-soon__logo" src="' . esc_url( (string) $o['logo'] ) . '" alt="' . esc_attr( $site ) . '">'
			: '<span class="tsl-soon__name">' . $safe( $site ) . '</span>';
		$brand = '<div class="tsl-soon__brand">' . $logo . '</div>'; // twice: in the bar on top, or in the card (the layout shows one)
		$words = $brand;
		$used    = self::screens( $o );
		$scratch = in_array( 'scratch', $used, true ) ? ' data-scratch="' . esc_attr__( 'Scratch here', 'taselo-soon' ) . '" data-show="' . esc_attr__( 'Show it', 'taselo-soon' ) . '"' : ''; // Scratch: the page's script covers the line in silver
		$words .= '' !== (string) $o['kicker'] ? '<p class="tsl-soon__kicker"' . $scratch . '>' . $safe( (string) $o['kicker'] ) . '</p>' : '';
		$words .= '' !== $title ? '<h1 class="tsl-soon__title">' . $safe( $title ) . '</h1>' : '<h1 class="tsl-soon__title tsl-soon__hide">' . $safe( $site ) . '</h1>';
		if ( '' !== trim( (string) $o['text'] ) ) {
			$words .= '<div class="tsl-soon__text">' . str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), wp_kses( wpautop( (string) $o['text'] ), self::marks() + array( 'p' => array() ) ) ) . '</div>';
			if ( in_array( 'checklist', $used, true ) ) { // Checklist: each line of the text is a job done, ticked
				$items = array_filter( array_map( 'trim', preg_split( '~\R~u', (string) $o['text'] ) ) );
				$words .= '<ul class="tsl-soon__list">';
				foreach ( $items as $item ) {
					$words .= '<li>' . str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), force_balance_tags( wp_kses( $item, self::marks() ) ) ) . '</li>'; // a mark opened on one line is closed on it
				}
				$words .= '</ul>';
			}
		}
		if ( '' !== (string) $o['until'] ) {
			$words .= $this->clock( $o );
		}
		$words .= $this->place( $o, $safe ); // the address and the hours, large: only the layouts that need them show it
		if ( null !== $o['progress'] ) {
			$p      = max( 0, min( 100, (int) $o['progress'] ) );
			$words .= '<div class="tsl-soon__work" style="--p:' . $p . '"><div class="tsl-soon__bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . $p . '" aria-label="' . esc_attr__( 'How far the work is', 'taselo-soon' ) . '"><span style="width:' . $p . '%"></span></div>'
				/* translators: %d: how far the work is, in percent. */
				. '<p class="tsl-soon__done">' . esc_html( sprintf( __( '%d%% done', 'taselo-soon' ), $p ) ) . '</p></div>';
		} else {
			$words .= '<div class="tsl-soon__work tsl-soon__work--none" aria-hidden="true" style="--p:62"><div class="tsl-soon__bar"><span style="width:62%"></span></div></div>'; // Building draws its bar even without a number
		}
		if ( in_array( 'keyhole', $used, true ) ) { // Keyhole: who knows the password of a preview link comes in
			$words .= $this->key_form();
		}
		if ( $o['signup'] ) {
			$words .= in_array( 'queue', $used, true ) ? $this->queue() : ''; // how many wait: only the layout that shows it
			$words .= $this->join_form( $o, $id, $safe );
		}
		if ( '' !== (string) $o['whatsapp'] && in_array( 'chat', self::screens( $o ), true ) ) { // Chat: the conversation goes on in WhatsApp
			$words .= '<p class="tsl-soon__wa"><a class="tsl-soon__btn" href="' . esc_url( 'https://wa.me/' . preg_replace( '~\D~', '', (string) $o['whatsapp'] ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Write to us on WhatsApp', 'taselo-soon' ) . '</a></p>';
		}
		if ( '' !== (string) $o['button'] ) {
			$words .= '<p class="tsl-soon__go"><a class="tsl-soon__btn is-second" href="' . esc_url( '' !== (string) $o['link'] ? (string) $o['link'] : '#' ) . '">' . $safe( (string) $o['button'] ) . '</a></p>';
		}
		$foot   = $this->contacts( $o, $safe );
		if ( Settings::login() ) {
			// For who runs the site and opens it from a phone: a small button, after the contacts.
			$foot .= '<p class="tsl-soon__login"><a class="tsl-soon__btn is-second" href="' . esc_url( wp_login_url( home_url( '/' ) ) ) . '" rel="nofollow">' . esc_html__( 'Log in', 'taselo-soon' ) . '</a></p>';
		}
		/* translators: 1: the year, 2: the name of the site. */
		$foot  .= '<p class="tsl-soon__copy">' . $safe( sprintf( __( '© %1$s %2$s', 'taselo-soon' ), wp_date( 'Y' ), $site ) ) . '</p>';

		$shown = self::screens( $o );
		$attrs = ' data-computer="' . esc_attr( $shown['computer'] ) . '" data-tablet="' . esc_attr( $shown['tablet'] ) . '" data-phone="' . esc_attr( $shown['phone'] ) . '"'
			. ' data-side="' . esc_attr( (string) $o['side'] ) . '" data-align="' . esc_attr( (string) $o['align'] ) . '" data-scale="' . esc_attr( (string) $o['scale'] ) . '"'
			. ' data-pics="' . count( $pics ) . '" data-page="' . esc_attr( $id ) . '"' . ( $o['motion'] ? ' data-motion=""' : '' ) . ( $here ? ' data-here=""' : '' );
		return '<div class="tsl-soon" style="' . esc_attr( $style ) . '"' . $attrs . '>' . $scene
			. '<header class="tsl-soon__top">' . $brand . '</header>'
			. '<main class="tsl-soon__card"><div class="tsl-soon__in">' . $words . '</div></main>'
			. '<footer class="tsl-soon__foot">' . $foot . '</footer>'
			. '<span class="tsl-soon__sign" aria-hidden="true"><i></i><i></i></span></div>';
	}

	/** Keyhole: a password opens the real site, as a preview link does. It goes to the site, which lets in or says no. */
	private function key_form(): string {
		$wrong = Site::$wrong;
		return '<form class="tsl-soon__key" method="get" action="' . esc_url( home_url( '/' ) ) . '">'
			. '<label class="tsl-soon__label" for="tsl-soon-key">' . esc_html__( 'Have the password? Come in', 'taselo-soon' ) . '</label>'
			. '<span class="tsl-soon__fields"><span class="tsl-soon__field"><input id="tsl-soon-key" name="' . esc_attr( Site::PASS ) . '" type="password" autocomplete="off" required placeholder="' . esc_attr__( 'Password', 'taselo-soon' ) . '"' . ( $wrong ? ' aria-invalid="true" aria-describedby="tsl-soon-key-no"' : '' ) . '></span>'
			. '<button class="tsl-soon__btn" type="submit">' . esc_html__( 'Come in', 'taselo-soon' ) . '</button></span>'
			. ( $wrong ? '<p class="tsl-soon__no" id="tsl-soon-key-no" role="alert">' . esc_html__( 'That password does not open the site. Try again.', 'taselo-soon' ) . '</p>' : '' )
			. '</form>';
	}

	/** The countdown to the opening day, written as it is now; the script keeps it going. */
	private function clock( array $o ): string {
		$at   = get_gmt_from_date( $o['until'] . ' ' . $o['until_time'] . ':00', 'U' ); // the time of the site, as everyone's
		$left = max( 0, (int) $at - time() );
		$day  = (string) wp_date( (string) get_option( 'date_format' ), (int) $at );
		$hour = (int) wp_date( 'G', (int) $at ) % 12;
		$min  = (int) wp_date( 'i', (int) $at );
		$cell = static fn( string $part, int $value, string $label ): string => '<span class="tsl-soon__unit" data-part="' . $part . '"><b>' . str_pad( (string) $value, 2, '0', STR_PAD_LEFT ) . '</b><small>' . esc_html( $label ) . '</small></span>';
		return '<div class="tsl-soon__when' . ( $o['clock'] ? '' : ' is-quiet' ) . '" data-until="' . esc_attr( gmdate( 'c', (int) $at ) ) . '">'
			/* translators: %s: a day, such as 7 January 2027. */
			. '<p class="tsl-soon__day">' . esc_html( sprintf( __( 'We open on %s', 'taselo-soon' ), $day ) ) . '</p>'
			/* translators: %s: a time, such as 3:00 pm. */
			. '<p class="tsl-soon__at">' . esc_html( sprintf( __( 'Back at %s', 'taselo-soon' ), wp_date( (string) get_option( 'time_format' ), (int) $at ) ) ) . '</p>'
			. '<p class="tsl-soon__open">' . esc_html__( 'We are open', 'taselo-soon' ) . '</p>'
			. '<span class="tsl-soon__dial" aria-hidden="true" style="--h:' . ( $hour * 30 + $min / 2 ) . 'deg;--m:' . ( $min * 6 ) . 'deg"><i></i><i></i></span>'
			. ( in_array( 'calendar', self::screens( $o ), true ) ? $this->calendar( (int) $at ) : '' )
			. ( in_array( 'departures', self::screens( $o ), true ) ? $this->flaps( (int) $at ) : '' )
			. ( in_array( 'season', self::screens( $o ), true ) ? $this->months( (int) $at ) : '' )
			. ( in_array( 'bigdate', self::screens( $o ), true ) ? '<span class="tsl-soon__big" aria-hidden="true"><b>' . esc_html( wp_date( 'j', (int) $at ) ) . '</b><span>' . esc_html( wp_date( 'F', (int) $at ) ) . '</span><span>' . esc_html( wp_date( 'Y', (int) $at ) ) . '</span></span>' : '' ) // The big date: the day, huge, only for the eye
			. '<p class="tsl-soon__clock" role="timer" aria-label="' . esc_attr__( 'Time left until we open', 'taselo-soon' ) . '">'
			. $cell( 'd', intdiv( $left, DAY_IN_SECONDS ), __( 'days', 'taselo-soon' ) )
			. $cell( 'h', intdiv( $left % DAY_IN_SECONDS, HOUR_IN_SECONDS ), __( 'hours', 'taselo-soon' ) )
			. $cell( 'm', intdiv( $left % HOUR_IN_SECONDS, MINUTE_IN_SECONDS ), __( 'minutes', 'taselo-soon' ) )
			. $cell( 's', $left % MINUTE_IN_SECONDS, __( 'seconds', 'taselo-soon' ) )
			. '</p></div>';
	}

	/** Calendar: the month of the opening, drawn; the page's script crosses out the days gone. Only words for the eye. */
	private function calendar( int $at ): string {
		global $wp_locale;
		$first = (int) get_option( 'start_of_week', 1 );
		$year  = (int) wp_date( 'Y', $at );
		$month = (int) wp_date( 'n', $at );
		$days  = (int) wp_date( 't', $at );
		$on    = (int) wp_date( 'j', $at );
		$lead  = ( (int) ( new \DateTimeImmutable( sprintf( '%04d-%02d-01 12:00', $year, $month ), wp_timezone() ) )->format( 'w' ) - $first + 7 ) % 7;
		$out   = '<span class="tsl-soon__cal" aria-hidden="true"><b>' . esc_html( wp_date( 'F Y', $at ) ) . '</b>';
		for ( $i = 0; $i < 7; $i++ ) {
			$out .= '<small>' . esc_html( $wp_locale->get_weekday_initial( $wp_locale->get_weekday( ( $first + $i ) % 7 ) ) ) . '</small>';
		}
		$out .= str_repeat( '<i></i>', $lead );
		for ( $d = 1; $d <= $days; $d++ ) {
			$out .= '<i data-d="' . sprintf( '%04d-%02d-%02d', $year, $month, $d ) . '"' . ( $d === $on ? ' class="is-day"' : '' ) . '>' . $d . '</i>';
		}
		return $out . '</span>';
	}

	/** Season: the twelve months in a ring, the months closed shaded and the month we are back in the accent. */
	private function months( int $at ): string {
		$now  = (int) wp_date( 'n' );
		$back = (int) wp_date( 'n', $at );
		$gap  = max( 0, ( (int) wp_date( 'Y', $at ) - (int) wp_date( 'Y' ) ) * 12 + $back - $now ); // months from now to the month we are back
		$gap  = min( 11, $gap );
		$out  = '<span class="tsl-soon__year" aria-hidden="true" style="--from:' . ( ( $now - 1 ) * 30 ) . 'deg;--span:' . ( $gap * 30 ) . 'deg"><b>' . esc_html( wp_date( 'F', $at ) ) . '</b>';
		for ( $m = 1; $m <= 12; $m++ ) {
			$far   = ( $m - $now + 12 ) % 12;
			$class = $m === $back ? 'is-back' : ( $far < $gap ? 'is-off' : '' );
			$out  .= '<i style="--n:' . ( $m - 1 ) . '"' . ( '' !== $class ? ' class="' . $class . '"' : '' ) . '>' . esc_html( mb_substr( wp_date( 'M', gmmktime( 12, 0, 0, $m, 15, 2026 ) ), 0, 1 ) ) . '</i>';
		}
		return $out . '</span>';
	}

	/** Departures: the day and the time of the opening on flaps, one letter each. Only for the eye: the day is in words above. */
	private function flaps( int $at ): string {
		$cells = static function ( string $line ): string {
			$out = '';
			foreach ( preg_split( '//u', mb_strtoupper( $line ), -1, PREG_SPLIT_NO_EMPTY ) as $n => $char ) {
				$out .= '<i style="--n:' . $n . '">' . ( ' ' === $char ? '&nbsp;' : esc_html( $char ) ) . '</i>';
			}
			return $out;
		};
		return '<span class="tsl-soon__flaps" aria-hidden="true"><span>' . $cells( (string) wp_date( 'j M', $at ) ) . '</span><span>' . $cells( (string) wp_date( 'H:i', $at ) ) . '</span></span>';
	}

	/** The ticket of Queue: the number the next one to sign up gets, and how many already wait. Real numbers only. */
	private function queue(): string {
		$waiting = People::count();
		$out     = '<div class="tsl-soon__queue"><p class="tsl-soon__number"><small>' . esc_html__( 'Your number', 'taselo-soon' ) . '</small><b>' . esc_html( number_format_i18n( $waiting + 1 ) ) . '</b></p>';
		if ( $waiting > 0 ) {
			/* translators: %s: how many people have already left their email. */
			$out .= '<p class="tsl-soon__waiting">' . esc_html( sprintf( _n( '%s person is already waiting', '%s people are already waiting', $waiting, 'taselo-soon' ), number_format_i18n( $waiting ) ) ) . '</p>';
		}
		return $out . '</div>';
	}

	/** The address, with a way there, and the hours: drawn big by Hours and We have moved, hidden by the others. */
	private function place( array $o, callable $safe ): string {
		if ( '' === (string) $o['address'] && '' === (string) $o['hours'] ) {
			return '';
		}
		$out = '';
		if ( '' !== (string) $o['hours'] ) {
			$out .= '<p class="tsl-soon__hours"><span class="tsl-soon__label">' . esc_html__( 'Opening hours', 'taselo-soon' ) . '</span> <span>' . $safe( (string) $o['hours'] ) . '</span></p>';
		}
		if ( '' !== (string) $o['address'] ) {
			$out .= '<p class="tsl-soon__address">' . $safe( (string) $o['address'] ) . '</p>'
				. '<p class="tsl-soon__route"><a class="tsl-soon__btn is-second" href="' . esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( (string) $o['address'] ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Directions', 'taselo-soon' ) . '</a></p>';
		}
		return '<div class="tsl-soon__place">' . $out . '</div>';
	}

	/** Phone, email, address, hours and the social sites: each a link that does something on a phone. */
	private function contacts( array $o, callable $safe ): string {
		$svg   = static fn( string $paths ): string => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths . '</svg>';
		$lines = '';
		if ( '' !== (string) $o['phone'] ) {
			$lines .= '<li class="is-phone"><a href="tel:' . esc_attr( (string) preg_replace( '~[^\d+]~', '', (string) $o['phone'] ) ) . '">' . $svg( self::ICONS['phone'] ) . '<span>' . $safe( (string) $o['phone'] ) . '</span></a></li>';
		}
		if ( '' !== (string) $o['email'] ) {
			$lines .= '<li class="is-email"><a href="mailto:' . esc_attr( antispambot( (string) $o['email'] ) ) . '">' . $svg( self::ICONS['email'] ) . '<span>' . esc_html( antispambot( (string) $o['email'] ) ) . '</span></a></li>';
		}
		if ( '' !== (string) $o['address'] ) {
			$lines .= '<li class="is-address"><a href="' . esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( (string) $o['address'] ) ) . '" target="_blank" rel="noopener">' . $svg( self::ICONS['address'] ) . '<span>' . $safe( (string) $o['address'] ) . '</span></a></li>';
		}
		if ( '' !== (string) $o['hours'] ) {
			$lines .= '<li class="is-hours"><span>' . $svg( self::ICONS['hours'] ) . '<span>' . $safe( (string) $o['hours'] ) . '</span></span></li>';
		}
		$social = '';
		foreach ( self::SOCIAL as $key => $paths ) {
			$url = (string) $o[ $key ];
			if ( 'whatsapp' === $key && '' !== $url ) {
				$url = 'https://wa.me/' . preg_replace( '~\D~', '', $url );
			}
			if ( '' !== $url ) {
				$social .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( 'whatsapp' === $key ? 'WhatsApp' : ucfirst( $key ) ) . '">' . $svg( $paths ) . '</a></li>';
			}
		}
		return ( '' !== $lines ? '<ul class="tsl-soon__contacts">' . $lines . '</ul>' : '' ) . ( '' !== $social ? '<ul class="tsl-soon__social">' . $social . '</ul>' : '' );
	}

	/**
	 * The form that asks for an email address: the address, the name if asked, and the box to tick. It is sent to the
	 * site (Visitors::join), and the address is kept there, in Sign-ups.
	 *
	 * @param callable $safe Words as text, never a shortcode.
	 */
	private function join_form( array $o, string $id, callable $safe ): string {
		$consent = '' !== (string) $o['signup_consent'] ? (string) $o['signup_consent'] : __( 'Email me when the site opens.', 'taselo-soon' );
		$button  = '' !== (string) $o['signup_button'] ? (string) $o['signup_button'] : __( 'Notify me', 'taselo-soon' );
		$thanks  = '' !== (string) $o['signup_thanks'] ? (string) $o['signup_thanks'] : __( 'Thank you: we will write when we open.', 'taselo-soon' );
		$before  = (string) $o['signup_words']; // the lines above usually say it already
		$policy  = get_privacy_policy_url();
		$field   = static fn( string $name, string $type, string $label, string $auto, int $most, bool $needed ): string => '<label class="tsl-soon__field"><span class="tsl-soon__hide">' . esc_html( $label ) . '</span><input type="' . $type . '" name="' . $name . '" placeholder="' . esc_attr( $label ) . '" autocomplete="' . $auto . '" maxlength="' . $most . '"' . ( $needed ? ' required aria-required="true"' : '' ) . '></label>';
		return '<form class="tsl-soon__join" method="post" data-join="' . esc_attr( '' !== $id ? $id : 'preview' ) . '" novalidate>'
			. ( '' !== trim( $before ) ? '<p class="tsl-soon__ask">' . $safe( $before ) . '</p>' : '' )
			. '<div class="tsl-soon__fields' . ( $o['signup_name'] ? ' is-two' : '' ) . '">'
			. ( $o['signup_name'] ? $field( 'name', 'text', __( 'Your name', 'taselo-soon' ), 'given-name', 80, false ) : '' )
			. $field( 'email', 'email', __( 'Your email address', 'taselo-soon' ), 'email', 190, true )
			. '<button type="submit" class="tsl-soon__btn">' . $safe( $button ) . '</button>'
			. '</div>'
			. '<label class="tsl-soon__agree"><input type="checkbox" name="agree" value="1" required aria-required="true"><span>' . $safe( $consent ) . ( $policy ? ' <a href="' . esc_url( $policy ) . '" target="_blank" rel="noopener">' . esc_html__( 'Privacy policy', 'taselo-soon' ) . '</a>' : '' ) . '</span></label>'
			. '<label class="tsl-soon__trap" aria-hidden="true">' . esc_html__( 'Leave this empty', 'taselo-soon' ) . '<input type="text" name="website" tabindex="-1" autocomplete="off"></label>' // only machines fill it
			. '<p class="tsl-soon__said" role="status"></p>'
			. '<p class="tsl-soon__thanks" hidden>' . $safe( $thanks ) . '</p>'
			. '</form>';
	}

	public function editor_data( string $collection ): array {
		return ( new Editor( $this ) )->data( $collection );
	}
}
