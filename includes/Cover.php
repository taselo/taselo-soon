<?php
/**
 * A waiting page drawn small, for Taselo Hub and the list of the panel: its layout on a computer, its colours and its
 * heading. Made here, as SVG: nothing is asked of anyone else.
 *
 * @package Taselo\Soon
 */

namespace Taselo\Soon;

defined( 'ABSPATH' ) || exit;

final class Cover {

	private const W = 240;
	private const H = 180;

	public static function register(): void {
		add_action( 'wp_ajax_taselo_soon_cover', array( self::class, 'send' ) );
	}

	/** Its address: it changes when the page changes. */
	public static function url( string $id, int $time ): string {
		return add_query_arg(
			array(
				'action' => 'taselo_soon_cover',
				'id'     => rawurlencode( $id ),
				'v'      => $time,
			),
			admin_url( 'admin-ajax.php' )
		);
	}

	/** The picture, for who looks after the waiting pages. */
	public static function send(): void {
		$id = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a picture, only read, for who may open the panel.
		$store = Plugin::instance()->store();
		if ( ! current_user_can( Settings::who() ) || '' === $id || ! isset( $store->collections()[ $id ] ) ) {
			status_header( 404 );
			exit;
		}
		header( 'Content-Type: image/svg+xml; charset=utf-8' );
		header( 'Cache-Control: private, max-age=604800' );
		echo self::svg( (array) $store->info( $id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- an SVG file made in svg(), every word and value escaped there; wp_kses() would lowercase viewBox and linearGradient, which an SVG file needs as they are.
		exit;
	}

	private static function x( string $text ): string {
		return htmlspecialchars( $text, ENT_XML1 | ENT_QUOTES, 'UTF-8' );
	}

	/** The page's picture, small and inside the SVG (an SVG shown as an image cannot load other files). Empty if none. */
	private static function photo( string $url ): string {
		$id = '' !== $url ? attachment_url_to_postid( $url ) : 0;
		if ( ! $id ) {
			return '';
		}
		$size = image_get_intermediate_size( $id, 'medium' );
		$size = $size ? $size : image_get_intermediate_size( $id, 'thumbnail' );
		$file = $size ? path_join( dirname( (string) get_attached_file( $id ) ), (string) $size['file'] ) : (string) get_attached_file( $id );
		$type = wp_check_filetype( $file )['type'];
		if ( ! $type || ! str_starts_with( (string) $type, 'image/' ) || ! is_readable( $file ) || filesize( $file ) > 150 * KB_IN_BYTES ) {
			return '';
		}
		global $wp_filesystem;
		if ( ! $wp_filesystem ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			WP_Filesystem();
		}
		$bytes = $wp_filesystem ? (string) $wp_filesystem->get_contents( $file ) : '';
		return '' !== $bytes ? 'data:' . $type . ';base64,' . base64_encode( $bytes ) : ''; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- a picture of the site, put inside the SVG.
	}

	/** A heading cut into two lines at most, at the spaces. @return string[] */
	private static function lines( string $words, int $most ): array {
		$lines = array( '' );
		foreach ( preg_split( '/\s+/u', $words ) as $word ) {
			$last = count( $lines ) - 1;
			if ( '' !== $lines[ $last ] && mb_strlen( $lines[ $last ] . ' ' . $word ) > $most ) {
				if ( 2 === count( $lines ) ) {
					$lines[1] = rtrim( mb_substr( $lines[1] . ' ' . $word, 0, $most - 1 ) ) . '…';
					break;
				}
				$lines[] = $word;
			} else {
				$lines[ $last ] = ltrim( $lines[ $last ] . ' ' . $word );
			}
		}
		return array_map( static fn( string $l ): string => mb_strlen( $l ) > $most ? mb_substr( $l, 0, $most - 1 ) . '…' : $l, $lines );
	}

	private static function colour( $value, string $usual ): string {
		$value = is_string( $value ) ? sanitize_hex_color( $value ) : '';
		return $value ? $value : $usual;
	}

	/** @param array<string, mixed> $info What the list keeps of a waiting page. */
	public static function svg( array $info ): string {
		$look   = (array) ( $info['look'] ?? array() );
		$bg     = self::colour( $look['bg'] ?? '', '#14170f' );
		$accent = self::colour( $look['accent'] ?? '', '#a3e635' );
		$ink    = self::colour( $look['ink'] ?? '', Plugin::ink_on( $bg ) );
		$layout = (string) ( ( (array) ( $info['layouts'] ?? array() ) )[0] ?? 'poster' );
		$words  = trim( (string) ( $info['title'] ?? '' ) );
		$words  = '' !== $words ? $words : wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		$short  = mb_strlen( $words ) > 20 ? rtrim( mb_substr( $words, 0, 19 ) ) . '…' : $words;
		$serif  = in_array( $look['font'] ?? '', array( 'classic', 'type' ), true ) ? 'Georgia,serif' : 'system-ui,-apple-system,Segoe UI,Roboto,sans-serif';
		$text   = static fn( float $x, float $y, int $size, string $line, string $fill, string $anchor = 'middle' ): string => '<text x="' . $x . '" y="' . $y . '" font-family="' . $serif . '" font-size="' . $size . '" font-weight="700" fill="' . $fill . '" text-anchor="' . $anchor . '">' . self::x( $line ) . '</text>';
		$pill   = '<rect x="88" y="128" width="64" height="12" rx="6" fill="' . $accent . '"/>';
		$out    = '<rect width="240" height="180" fill="' . $bg . '"/>';
		$photo  = in_array( $layout, array( 'poster', 'slideshow', 'magazine', 'split' ), true ) ? self::photo( (string) ( $info['picture'] ?? '' ) ) : '';
		if ( '' !== $photo && 'split' !== $layout ) { // the picture the page shows, under its words, as on the page
			$out .= '<image href="' . self::x( $photo ) . '" width="240" height="180" preserveAspectRatio="xMidYMid slice"/><rect width="240" height="180" fill="#000" opacity=".4"/>';
			$ink  = '#ffffff';
		}
		switch ( $layout ) {
			case 'split':
				$out .= '' !== $photo ? '<image href="' . self::x( $photo ) . '" width="110" height="180" preserveAspectRatio="xMidYMid slice"/>' : '<rect width="110" height="180" fill="' . $accent . '" opacity=".35"/>';
				$out .= '' . $text( 175, 84, 14, mb_substr( $short, 0, 12 ), $ink ) . '<rect x="143" y="104" width="64" height="11" rx="5.5" fill="' . $accent . '"/>';
				break;
			case 'countdown':
				$out .= $text( 120, 60, 13, $short, $ink );
				foreach ( array( 0, 1, 2, 3 ) as $n ) {
					$out .= '<rect x="' . ( 50 + $n * 37 ) . '" y="78" width="31" height="34" rx="6" fill="' . $ink . '" opacity=".12"/>' . $text( 65.5 + $n * 37, 101, 15, (string) ( array( 12, '08', 45, 30 )[ $n ] ), $ink );
				}
				break;
			case 'building':
				$out .= $text( 120, 78, 15, $short, $ink ) . '<rect x="50" y="100" width="140" height="10" rx="5" fill="' . $ink . '" opacity=".15"/><rect x="50" y="100" width="88" height="10" rx="5" fill="' . $accent . '"/>';
				break;
			case 'door':
				$out .= '<path d="M120 26 92 56M120 26l28 30" stroke="' . $ink . '" stroke-width="2" fill="none" opacity=".6"/><circle cx="120" cy="26" r="4" fill="' . $ink . '"/>'
					. '<rect x="66" y="56" width="108" height="70" rx="10" fill="' . $accent . '"/>' . $text( 120, 98, 15, mb_strtoupper( mb_substr( $short, 0, 10 ) ), Plugin::ink_on( $accent ) );
				break;
			case 'postcard':
				$out .= '<rect x="30" y="34" width="180" height="112" rx="4" fill="#fffdf7"/><rect x="172" y="42" width="28" height="32" fill="' . $accent . '"/><path d="M120 48v86" stroke="#d6d3d1"/>' . $text( 40, 92, 11, mb_substr( $short, 0, 12 ), '#292524', 'start' );
				break;
			case 'neon':
				$out .= $text( 120, 96, 22, mb_substr( $short, 0, 12 ), $accent );
				break;
			case 'shutter':
				for ( $i = 0; $i < 7; $i++ ) {
					$out .= '<rect y="' . ( $i * 13 ) . '" width="240" height="11" fill="' . $ink . '" opacity=".14"/>';
				}
				$out .= $text( 120, 132, 15, $short, $ink ) . '<rect x="88" y="146" width="64" height="11" rx="5.5" fill="' . $accent . '"/>';
				break;
			case 'chalkboard':
				$out .= '<rect x="22" y="22" width="196" height="136" rx="4" fill="none" stroke="#8b5a2b" stroke-width="8"/>' . $text( 120, 94, 16, $short, $ink );
				break;
			case 'paper':
				$out .= '<rect width="240" height="180" fill="' . $ink . '" opacity=".06"/><ellipse cx="170" cy="88" rx="44" ry="38" fill="' . $accent . '" opacity=".55"/><path d="M80 0v180" stroke="' . $ink . '" stroke-opacity=".2"/>' . $text( 22, 94, 14, mb_strtoupper( mb_substr( $short, 0, 9 ) ), $ink, 'start' );
				break;
			case 'lights':
				foreach ( array( 50, 120, 190 ) as $n => $x ) {
					$y   = 1 === $n ? 18 : 30;
					$out .= '<path d="M' . $x . ' 0v' . $y . '" stroke="' . $ink . '" stroke-opacity=".5"/><path d="M' . ( $x - 14 ) . ' ' . ( $y + 10 ) . 'a14 10 0 0 1 28 0z" fill="' . $accent . '"/><path d="M' . ( $x - 12 ) . ' ' . ( $y + 10 ) . 'L' . ( $x - 40 ) . ' 180h80L' . ( $x + 12 ) . ' ' . ( $y + 10 ) . 'z" fill="' . $accent . '" opacity=".16"/>';
				}
				$out .= $text( 120, 132, 15, $short, $ink );
				break;
			case 'calendar':
				$out .= '<rect x="24" y="34" width="96" height="112" rx="5" fill="#fffef9"/><rect x="24" y="34" width="96" height="26" rx="5" fill="' . $accent . '"/>';
				for ( $i = 0; $i < 4; $i++ ) {
					$out .= '<path d="M' . ( 36 + $i * 20 ) . ' 74l10 10M' . ( 46 + $i * 20 ) . ' 74l-10 10" stroke="' . $accent . '" stroke-width="2.5"/>';
				}
				$out .= '<ellipse cx="88" cy="118" rx="14" ry="11" fill="none" stroke="' . $accent . '" stroke-width="3"/>' . $text( 136, 96, 14, mb_substr( $short, 0, 11 ), $ink, 'start' );
				break;
			case 'departures':
				$out .= '<rect x="22" y="40" width="196" height="100" rx="6" fill="#121212"/><rect x="22" y="40" width="196" height="20" rx="6" fill="#000"/><path d="M22 60h196" stroke="' . $accent . '" stroke-width="2"/>';
				foreach ( array( 0, 1, 3, 4, 5, 7, 8 ) as $n ) {
					$out .= '<rect x="' . ( 36 + $n * 19 ) . '" y="84" width="16" height="26" rx="2" fill="#262626"/><rect x="' . ( 36 + $n * 19 ) . '" y="96" width="16" height="2" fill="#000"/>';
				}
				break;
			case 'invite':
				$out .= '<rect x="42" y="90" width="156" height="72" rx="3" fill="' . $accent . '"/><rect x="62" y="24" width="116" height="122" rx="2" fill="#fffdf7"/><rect x="68" y="30" width="104" height="110" fill="none" stroke="' . $accent . '" stroke-opacity=".5"/><circle cx="120" cy="24" r="11" fill="' . $accent . '"/>' . $text( 120, 88, 12, mb_substr( $short, 0, 13 ), '#2b2620' );
				break;
			case 'chat':
				$out .= '<rect x="62" y="14" width="116" height="152" rx="16" fill="' . $ink . '" fill-opacity=".06" stroke="' . $ink . '" stroke-opacity=".25"/><rect x="74" y="34" width="54" height="18" rx="9" fill="' . $ink . '" opacity=".18"/><rect x="104" y="60" width="62" height="22" rx="11" fill="' . $accent . '"/><rect x="116" y="88" width="50" height="18" rx="9" fill="' . $accent . '"/><rect x="74" y="140" width="92" height="14" rx="7" fill="' . $ink . '" opacity=".14"/>';
				break;
			case 'stamp':
				$out .= '<rect x="16" y="28" width="96" height="124" fill="#fff"/><rect x="22" y="34" width="84" height="112" fill="' . $accent . '" opacity=".25"/><g transform="rotate(-14 64 90)"><rect x="24" y="76" width="80" height="28" fill="none" stroke="' . $accent . '" stroke-width="4"/>' . $text( 64, 96, 13, 'SOLD OUT', $accent ) . '</g><rect x="128" y="70" width="90" height="12" rx="3" fill="' . $ink . '"/><rect x="128" y="90" width="70" height="6" rx="3" fill="' . $ink . '" opacity=".4"/><rect x="128" y="112" width="80" height="16" rx="8" fill="' . $accent . '"/>';
				break;
			case 'record':
				$out .= '<circle cx="104" cy="90" r="58" fill="#111"/><circle cx="104" cy="90" r="46" fill="none" stroke="#fff" stroke-opacity=".08"/><circle cx="104" cy="90" r="16" fill="' . $accent . '"/><circle cx="104" cy="90" r="2.5" fill="#111"/><rect x="14" y="32" width="116" height="116" fill="' . $accent . '"/><circle cx="54" cy="110" r="30" fill="none" stroke="#fff" stroke-opacity=".3"/><rect x="176" y="76" width="52" height="10" rx="3" fill="' . $ink . '"/><rect x="176" y="94" width="40" height="5" rx="2.5" fill="' . $ink . '" opacity=".4"/>';
				break;
			case 'label':
				$out .= '<g transform="rotate(-1 120 90)"><rect x="54" y="20" width="132" height="140" fill="#fff" stroke="#111" stroke-width="3"/><rect x="54" y="42" width="132" height="16" fill="#111"/>' . $text( 120, 84, 14, mb_strtoupper( mb_substr( $short, 0, 12 ) ), '#111' ) . '<rect x="64" y="100" width="80" height="14" fill="none" stroke="#111" stroke-width="2"/>';
				for ( $i = 0; $i < 28; $i++ ) {
					$out .= '<rect x="' . ( 64 + $i * 4 ) . '" y="126" width="' . ( 0 === $i % 3 ? 2 : 1 ) . '" height="24" fill="#111"/>';
				}
				$out .= '</g>';
				break;
			case 'scratch':
				$out .= '<rect x="44" y="22" width="152" height="136" rx="12" fill="' . $ink . '" fill-opacity=".06" stroke="' . $accent . '" stroke-width="2"/><rect x="60" y="38" width="120" height="44" rx="8" fill="#c9ccd3"/><path d="M76 66c18-14 30 4 48-8s24 6 40-6" stroke="' . $accent . '" stroke-width="10" stroke-linecap="round" fill="none" opacity=".85"/>' . $text( 120, 112, 13, mb_substr( $short, 0, 14 ), $ink ) . '<rect x="84" y="126" width="72" height="16" rx="8" fill="' . $accent . '"/>';
				break;
			case 'grow':
				$out .= '<path d="M120 116V44" stroke="#3f8f3a" stroke-width="4"/><ellipse cx="104" cy="96" rx="16" ry="7" fill="#4ca545"/><ellipse cx="136" cy="80" rx="16" ry="7" fill="#57b14f"/><ellipse cx="106" cy="62" rx="13" ry="6" fill="#4ca545"/><circle cx="120" cy="40" r="12" fill="#f472b6"/><circle cx="120" cy="40" r="4" fill="#fcd34d"/><path d="M90 114h60v10h-6l-6 38h-36l-6-38h-6z" fill="#c2643a"/>';
				break;
			case 'checklist':
				$out .= '<rect x="56" y="16" width="128" height="150" rx="3" fill="#fffef8"/><rect x="56" y="16" width="128" height="10" fill="#1f2937"/>';
				foreach ( array( 0, 1, 2, 3 ) as $n ) {
					$y    = 44 + $n * 28;
					$out .= '<rect x="70" y="' . $y . '" width="14" height="14" rx="2" fill="none" stroke="#1f2937" stroke-width="2"/><rect x="92" y="' . ( $y + 5 ) . '" width="' . ( 3 === $n ? 66 : 76 ) . '" height="5" rx="2.5" fill="#1f2937" opacity="' . ( 3 === $n ? '.9' : '.3' ) . '"/>';
					if ( 3 !== $n ) {
						$out .= '<path d="M72 ' . ( $y + 7 ) . 'l4 5 9-12" stroke="' . $accent . '" stroke-width="3" fill="none"/>';
					}
				}
				break;
			case 'bento':
				$out .= '<rect x="14" y="26" width="84" height="128" rx="10" fill="' . $accent . '" opacity=".55"/><rect x="104" y="26" width="56" height="34" rx="8" fill="' . $accent . '"/><rect x="166" y="26" width="60" height="34" rx="8" fill="' . $ink . '" opacity=".08"/><rect x="104" y="66" width="122" height="44" rx="8" fill="' . $ink . '" opacity=".08"/>' . $text( 114, 94, 12, mb_substr( $short, 0, 14 ), $ink, 'start' ) . '<rect x="104" y="116" width="122" height="38" rx="8" fill="' . $ink . '" opacity=".08"/><rect x="114" y="128" width="102" height="14" rx="7" fill="' . $accent . '"/>';
				break;
			case 'bigtype':
				$out .= $text( 120, 100, 58, mb_strtoupper( mb_substr( $short, 0, 5 ) ), $accent ) . '<rect x="70" y="122" width="100" height="8" rx="4" fill="' . $ink . '" opacity=".5"/><rect x="88" y="138" width="64" height="12" rx="6" fill="' . $accent . '"/>';
				break;
			case 'marquee':
				$out .= '<rect width="240" height="180" fill="' . $accent . '" opacity=".15"/><g transform="rotate(-6 120 60)"><rect x="-20" y="44" width="280" height="30" fill="' . $accent . '"/>' . $text( 120, 65, 15, mb_strtoupper( mb_substr( $short, 0, 12 ) ) . ' ✦', Plugin::ink_on( $accent ) ) . '</g><rect x="-20" y="88" width="280" height="22" fill="' . $bg . '" transform="rotate(4 120 99)"/><rect x="16" y="124" width="96" height="40" rx="6" fill="' . $bg . '"/><rect x="26" y="136" width="70" height="7" rx="3" fill="' . $ink . '"/>';
				break;
			case 'polaroid':
				$out .= '<rect x="20" y="70" width="80" height="12" rx="3" fill="' . $ink . '"/><rect x="20" y="92" width="60" height="6" rx="3" fill="' . $ink . '" opacity=".4"/><g transform="rotate(-5 150 70)"><rect x="112" y="24" width="72" height="86" fill="#fff"/><rect x="118" y="30" width="60" height="60" fill="' . $accent . '" opacity=".6"/></g><g transform="rotate(7 180 110)"><rect x="150" y="70" width="72" height="86" fill="#fff"/><rect x="156" y="76" width="60" height="60" fill="' . $accent . '" opacity=".4"/></g>';
				break;
			case 'pegboard':
				$out .= '<rect width="240" height="180" fill="#b88d5c"/>';
				for ( $y = 10; $y < 180; $y += 16 ) {
					for ( $x = 10; $x < 240; $x += 16 ) {
						$out .= '<circle cx="' . $x . '" cy="' . $y . '" r="1.6" fill="#5b4126"/>';
					}
				}
				$out .= '<path d="M90 50l30-22 30 22" fill="none" stroke="#3b2a17"/><rect x="64" y="50" width="112" height="78" rx="3" fill="#ecd5a8"/><rect x="98" y="62" width="44" height="10" rx="2" fill="' . $accent . '"/>' . $text( 120, 96, 12, mb_substr( $short, 0, 14 ), '#2a1d10' ) . '<rect x="26" y="30" width="7" height="80" rx="3" fill="#a0522d"/><rect x="14" y="26" width="32" height="12" rx="2" fill="#707a85"/><rect x="200" y="30" width="8" height="34" rx="4" fill="' . $accent . '"/><rect x="203" y="62" width="2" height="34" fill="#b8c1cc"/>';
				break;
			case 'season':
				$out .= '<circle cx="120" cy="70" r="46" fill="none" stroke="' . $accent . '" stroke-opacity=".25" stroke-width="16"/><path d="M120 24a46 46 0 0 1 40 23" fill="none" stroke="' . $ink . '" stroke-opacity=".2" stroke-width="16"/><circle cx="160" cy="47" r="9" fill="' . $accent . '"/>' . $text( 120, 76, 14, mb_substr( $short, 0, 10 ), $accent ) . '<rect x="70" y="134" width="100" height="10" rx="5" fill="' . $ink . '"/><rect x="88" y="152" width="64" height="12" rx="6" fill="' . $accent . '"/>';
				break;
			case 'desktop':
				$out .= '<rect x="12" y="34" width="18" height="14" rx="1" fill="#e9b949"/><rect x="12" y="62" width="18" height="14" rx="1" fill="#e9b949"/><rect x="44" y="28" width="164" height="124" fill="#d4d0c8"/><rect x="48" y="32" width="156" height="16" fill="' . $accent . '"/>' . $text( 60, 90, 14, mb_substr( $short, 0, 14 ), '#16181d', 'start' ) . '<rect x="60" y="112" width="132" height="16" fill="#fff"/><rect x="63" y="115" width="88" height="10" fill="' . $accent . '"/>';
				break;
			case 'zine':
				$out .= '<path d="M196 18l6 14 15 1-11.5 9.5 3.7 14.5L196 49l-13.2 8 3.7-14.5L175 33l15-1z" fill="' . $accent . '"/><g transform="rotate(2 110 74)"><rect x="34" y="54" width="150" height="38" fill="#fffdf6"/>' . $text( 109, 79, 16, mb_strtoupper( mb_substr( $short, 0, 12 ) ), '#141414' ) . '</g><rect x="58" y="22" width="76" height="16" fill="' . $ink . '" transform="rotate(-3 96 30)"/><rect x="60" y="112" width="110" height="24" fill="#fff6d8" transform="rotate(-2 115 124)"/><rect x="60" y="146" width="110" height="18" fill="none" stroke="' . $ink . '" stroke-width="1.5" stroke-dasharray="5 3"/>';
				break;
			case 'brutal':
				$out .= '<rect x="24" y="24" width="192" height="132" fill="' . $bg . '" stroke="' . $ink . '" stroke-width="4"/><rect x="24" y="24" width="192" height="22" fill="' . $accent . '" stroke="' . $ink . '" stroke-width="4"/>' . $text( 34, 92, 22, mb_strtoupper( mb_substr( $short, 0, 12 ) ), $ink, 'start' ) . '<path d="M24 116h192M120 116v40" stroke="' . $ink . '" stroke-width="4"/>';
				break;
			case 'patch':
				$out .= '<rect width="240" height="180" fill="#2b3a55"/><rect x="50" y="34" width="140" height="112" rx="30" fill="' . $bg . '" stroke="' . $accent . '" stroke-width="10"/><rect x="61" y="45" width="118" height="90" rx="20" fill="none" stroke="' . $accent . '" stroke-width="2" stroke-dasharray="4 3"/>' . $text( 120, 96, 14, mb_substr( $short, 0, 13 ), $ink );
				break;
			case 'folk':
				$out .= '<rect x="8" y="8" width="224" height="164" fill="none" stroke="' . $accent . '" stroke-width="8" stroke-dasharray="6 4"/><path d="M36 146V82a32 32 0 0 1 64 0v64z" fill="' . $accent . '" opacity=".4"/>' . $text( 168, 88, 13, mb_substr( $short, 0, 12 ), $ink ) . '<rect x="132" y="104" width="72" height="10" rx="5" fill="' . $accent . '"/>';
				foreach ( array( array( 8, 8 ), array( 232, 8 ), array( 8, 172 ), array( 232, 172 ) ) as $c ) {
					$out .= '<circle cx="' . $c[0] . '" cy="' . $c[1] . '" r="10" fill="' . $accent . '"/><circle cx="' . $c[0] . '" cy="' . $c[1] . '" r="4" fill="#f2b632"/>';
				}
				break;
			case 'mosaic':
				foreach ( range( 0, 11 ) as $n ) {
					$out .= '<rect x="' . ( 4 + ( $n % 4 ) * 59 ) . '" y="' . ( 4 + intdiv( $n, 4 ) * 59 ) . '" width="55" height="55" rx="3" fill="' . ( 0 === $n % 3 ? $accent : $ink ) . '" opacity="' . ( 0 === $n % 3 ? '.55' : '.18' ) . '"/>';
				}
				$out .= '<rect x="56" y="56" width="128" height="68" rx="6" fill="' . $bg . '"/>' . $text( 120, 94, 13, mb_substr( $short, 0, 14 ), $ink );
				break;
			case 'aero':
				$out .= '<rect width="240" height="180" fill="' . $accent . '" opacity=".25"/><path d="M0 140q120-30 240 0v40H0z" fill="' . $accent . '" opacity=".7"/><circle cx="30" cy="40" r="16" fill="#fff" opacity=".6"/><circle cx="212" cy="58" r="22" fill="#fff" opacity=".55"/><rect x="50" y="42" width="140" height="92" rx="22" fill="' . $bg . '" fill-opacity=".85" stroke="#fff"/>' . $text( 120, 94, 14, mb_substr( $short, 0, 14 ), $ink );
				break;
			case 'mascot':
				$out .= '<path d="M96 52l6-28 18 16 18-16 6 28z" fill="#f2a65a"/><ellipse cx="120" cy="56" rx="30" ry="24" fill="#f2a65a"/><circle cx="109" cy="52" r="3.5" fill="#2b2118"/><circle cx="131" cy="52" r="3.5" fill="#2b2118"/><ellipse cx="120" cy="64" rx="10" ry="6" fill="#fff7ec"/><rect x="44" y="70" width="152" height="80" rx="12" fill="' . $bg . '" stroke="' . $ink . '" stroke-width="3"/><ellipse cx="100" cy="71" rx="12" ry="7" fill="#f2a65a"/><ellipse cx="140" cy="71" rx="12" ry="7" fill="#f2a65a"/>' . $text( 120, 118, 14, mb_substr( $short, 0, 14 ), $ink );
				break;
			case 'keyhole':
				$out .= '<rect x="24" y="30" width="72" height="120" rx="36" fill="#c9952f"/><path d="M60 58a13 13 0 0 1 8 23l5 37H47l5-37a13 13 0 0 1 8-23z" fill="' . $accent . '" opacity=".6"/><rect x="112" y="56" width="112" height="68" rx="6" fill="' . $ink . '" opacity=".1"/>' . $text( 168, 96, 13, mb_substr( $short, 0, 12 ), $ink );
				break;
			case 'window':
				$out .= '<rect width="240" height="180" fill="' . $accent . '" opacity=".22"/><path d="M0 30h240M36 30v150M204 30v150" stroke="' . $bg . '" stroke-width="7"/><rect x="58" y="52" width="124" height="96" rx="4" fill="' . $bg . '" fill-opacity=".6" stroke="' . $accent . '" stroke-opacity=".7"/>' . $text( 120, 104, 14, mb_substr( $short, 0, 14 ), $ink );
				break;
			case 'hoarding':
				$out .= '<rect width="240" height="180" fill="' . $ink . '" opacity=".08"/>';
				for ( $i = 1; $i < 5; $i++ ) {
					$out .= '<path d="M' . ( $i * 48 ) . ' 0v180" stroke="#000" stroke-opacity=".35" stroke-width="2"/>';
				}
				$out .= '<rect x="22" y="34" width="128" height="88" fill="' . $accent . '"/>' . $text( 32, 84, 13, mb_strtoupper( mb_substr( $short, 0, 13 ) ), Plugin::ink_on( $accent ), 'start' );
				foreach ( array( 0, 1, 2, 4, 5, 6, 7 ) as $n ) {
					$out .= '<rect x="' . ( 22 + $n * 16 ) . '" y="124" width="13" height="22" fill="' . $accent . '"/>';
				}
				break;
			case 'ribbon':
				$out .= '<rect y="44" width="240" height="14" fill="' . $accent . '"/><ellipse cx="104" cy="51" rx="16" ry="11" fill="none" stroke="' . $accent . '" stroke-width="7"/><ellipse cx="136" cy="51" rx="16" ry="11" fill="none" stroke="' . $accent . '" stroke-width="7"/><path d="M116 56 104 84M124 56l12 28" stroke="' . $accent . '" stroke-width="6"/>' . $text( 120, 120, 15, $short, $ink );
				break;
			case 'coupon':
				$out .= '<rect x="26" y="44" width="188" height="92" rx="4" fill="' . $accent . '" fill-opacity=".12" stroke="' . $ink . '" stroke-opacity=".45" stroke-width="2" stroke-dasharray="6 4"/><rect x="176" y="45" width="37" height="90" fill="' . $accent . '"/>' . $text( 40, 94, 13, mb_substr( $short, 0, 14 ), $ink, 'start' );
				break;
			case 'queue':
				$out .= '<rect x="70" y="14" width="100" height="26" rx="13" fill="' . $accent . '"/><rect x="82" y="36" width="76" height="132" fill="#fffef9"/>' . $text( 120, 96, 36, '12', '#1c1917' ) . '<rect x="94" y="116" width="52" height="6" rx="3" fill="#1c1917" opacity=".25"/><rect x="94" y="134" width="52" height="12" rx="6" fill="' . $accent . '"/>';
				break;
			case 'moved':
				$out .= '<rect x="18" y="30" width="96" height="120" rx="6" fill="' . $ink . '" opacity=".1"/><path d="M18 96h96M60 30v120" stroke="' . $bg . '" stroke-width="7"/><path d="M60 62a11 11 0 0 1 11 11c0 9-11 18-11 18s-11-9-11-18a11 11 0 0 1 11-11z" fill="' . $accent . '"/>'
					. $text( 128, 86, 13, mb_substr( $short, 0, 13 ), $ink, 'start' ) . '<rect x="128" y="102" width="56" height="12" rx="6" fill="' . $accent . '"/>';
				break;
			case 'note':
				$out .= '<g transform="rotate(-3 120 92)"><rect x="56" y="30" width="128" height="124" fill="#fffdf7"/><path d="M70 30v124" stroke="#f87171" opacity=".5"/><rect x="66" y="22" width="34" height="14" fill="#eee4c6" opacity=".9"/><rect x="140" y="22" width="34" height="14" fill="#eee4c6" opacity=".9"/>'
					. $text( 80, 88, 13, mb_substr( $short, 0, 13 ), '#24211c', 'start' ) . '</g>';
				break;
			case 'backat':
				$out .= '<path d="M120 10v14" stroke="' . $ink . '" stroke-width="2" opacity=".5"/><rect x="66" y="24" width="108" height="140" rx="10" fill="' . $bg . '" stroke="' . $accent . '" stroke-width="4"/>'
					. '<circle cx="120" cy="84" r="30" fill="' . $ink . '" fill-opacity=".08" stroke="' . $accent . '" stroke-width="4"/><path d="M120 84V64M120 84h14" stroke="' . $ink . '" stroke-width="4" stroke-linecap="round"/>' . $text( 120, 140, 12, mb_substr( $short, 0, 13 ), $ink );
				break;
			case 'luggage':
				$out .= '<path d="M0 50 56 90" stroke="#c9b48a" stroke-width="3"/><g transform="rotate(-3 120 90)"><path d="M78 40h132v100H78L48 116V64z" fill="#f2e2bd"/><circle cx="66" cy="90" r="7" fill="' . $bg . '" stroke="#b9b2a5" stroke-width="3"/>'
					. $text( 92, 92, 14, mb_substr( $short, 0, 13 ), '#2f2617', 'start' ) . '</g>';
				break;
			case 'festive':
				foreach ( array( 14, 166 ) as $y ) {
					for ( $i = 0; $i < 10; $i++ ) {
						$out .= '<circle cx="' . ( 12 + $i * 24 ) . '" cy="' . $y . '" r="5" fill="' . ( $i % 2 ? '#fcd34d' : $accent ) . '"/>';
					}
				}
				$out .= '<rect x="40" y="38" width="160" height="104" rx="6" fill="' . $ink . '" fill-opacity=".06" stroke="' . $accent . '" stroke-opacity=".6"/>' . $text( 120, 96, 15, $short, $ink );
				break;
			case 'hours':
				$out .= '<rect x="40" y="40" width="160" height="104" rx="6" fill="' . $ink . '"/><rect x="66" y="96" width="108" height="9" rx="4.5" fill="' . $bg . '" opacity=".5"/>' . $text( 120, 82, 14, $short, $bg )
					. '<g transform="rotate(6 178 40)"><rect x="150" y="28" width="58" height="22" rx="4" fill="' . $accent . '"/></g>';
				break;
			default: // poster, slideshow, magazine, minimal and the layouts of other plugins
				$lines = self::lines( $words, 18 ); // the whole heading, on two lines at most
				$out  .= ( 'minimal' === $layout || '' !== $photo ? '' : '<rect width="240" height="180" fill="' . $ink . '" opacity=".06"/>' );
				foreach ( $lines as $n => $line ) {
					$out .= $text( 120, ( 1 === count( $lines ) ? 96 : 84 ) + $n * 22, 17, $line, $ink );
				}
				$out .= $pill;
		}
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . self::W . ' ' . self::H . '" width="' . self::W . '" height="' . self::H . '">' . $out . '</svg>';
	}
}
