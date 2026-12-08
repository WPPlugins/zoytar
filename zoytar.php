<?php
/**
 * Plugin Name:       Zoytar
 * Description:       Show your Zoytar courses, live classes, learning paths and academy catalogues on your WordPress site. Add the [zoytar] shortcode where one should appear; every button opens it on your Zoytar site to buy or enrol.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Dhanaina Technologies
 * Author URI:        https://zoytar.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zoytar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Your Zoytar site, filled in when you downloaded the plugin; Settings → Zoytar changes it. */
define( 'ZOYTAR_DEFAULT_SITE', '' );

/* What a shortcode may show: the same four kinds, and the same shape of name, that your site's widgets answer to. */
function zoytar_what_ok( $what ) {
	return (bool) preg_match( '/^(academy|course|class|path):[a-z0-9-]{1,60}$/', $what );
}

function zoytar_site() {
	$site = (string) get_option( 'zoytar_site', ZOYTAR_DEFAULT_SITE );
	return untrailingslashit( esc_url_raw( $site, array( 'https', 'http' ) ) );
}

/* The scheme, host and port of an address: what a widget's message must come from. */
function zoytar_origin( $site ) {
	$p = wp_parse_url( $site );
	if ( empty( $p['scheme'] ) || empty( $p['host'] ) ) {
		return '';
	}
	return $p['scheme'] . '://' . $p['host'] . ( isset( $p['port'] ) ? ':' . (int) $p['port'] : '' );
}

/* The small script that sizes each widget to its content, shipped in the plugin: nothing runs from elsewhere. */
add_action(
	'init',
	function () {
		wp_register_script( 'zoytar-embed', plugins_url( 'zoytar.js', __FILE__ ), array(), '1.1.0', array( 'in_footer' => true ) );
	}
);

/* [zoytar what="course:12"] — the widget from Embed widgets on your Zoytar studio, in a frame from your Zoytar site. */
function zoytar_shortcode( $atts ) {
	static $n = 0;
	$a    = shortcode_atts( array( 'what' => '' ), $atts, 'zoytar' );
	$what = strtolower( trim( (string) $a['what'] ) );
	$site = zoytar_site();
	if ( '' === $site || ! zoytar_what_ok( $what ) ) {
		/* only an editor sees why nothing shows; a visitor sees nothing */
		return current_user_can( 'edit_posts' )
			? '<p>' . esc_html__( 'Zoytar: copy the shortcode from Embed widgets in your Zoytar studio.', 'zoytar' ) . '</p>'
			: '';
	}
	list( $type, $ref ) = explode( ':', $what, 2 );
	$id = 'zoytar-w' . ( ++$n );
	wp_enqueue_script( 'zoytar-embed' );
	/* no height until the widget says how tall it is, so one your Zoytar site refuses to show takes no room */
	return '<iframe class="zoytar-widget" id="' . esc_attr( $id ) . '" data-zoytar-origin="' . esc_attr( zoytar_origin( $site ) ) . '"'
		. ' src="' . esc_url( $site . '/wl-widget/' . $type . '/' . rawurlencode( $ref ) . '?i=' . $id ) . '"'
		. ' title="' . esc_attr__( 'Courses', 'zoytar' ) . '" loading="lazy" style="width:100%;border:0;display:block;height:0;"></iframe>';
}
add_shortcode( 'zoytar', 'zoytar_shortcode' );

/* Only an https address, a host and an optional path; anything else keeps what was there. */
function zoytar_sanitize_site( $value ) {
	$value = untrailingslashit( trim( (string) $value ) );
	$p     = wp_parse_url( $value );
	if ( empty( $p['scheme'] ) || 'https' !== $p['scheme'] || empty( $p['host'] ) || isset( $p['query'] ) || isset( $p['user'] ) || isset( $p['fragment'] ) ) {
		add_settings_error( 'zoytar_site', 'zoytar_site', __( 'Enter your Zoytar site address, starting with https://', 'zoytar' ) );
		return get_option( 'zoytar_site', ZOYTAR_DEFAULT_SITE );
	}
	return 'https://' . strtolower( $p['host'] ) . ( isset( $p['port'] ) ? ':' . (int) $p['port'] : '' ) . ( isset( $p['path'] ) ? untrailingslashit( $p['path'] ) : '' );
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'zoytar',
			'zoytar_site',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'zoytar_sanitize_site',
				'default'           => ZOYTAR_DEFAULT_SITE,
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( 'Zoytar', 'Zoytar', 'manage_options', 'zoytar', 'zoytar_settings_page' );
	}
);

function zoytar_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$home = wp_parse_url( home_url() );
	$here = ( $home['scheme'] ?? 'https' ) . '://' . ( $home['host'] ?? '' ) . ( isset( $home['port'] ) ? ':' . (int) $home['port'] : '' );
	?>
	<div class="wrap">
		<h1>Zoytar</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'zoytar' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="zoytar_site"><?php esc_html_e( 'Your Zoytar site', 'zoytar' ); ?></label></th>
					<td><input type="url" id="zoytar_site" name="zoytar_site" class="regular-text code" value="<?php echo esc_attr( zoytar_site() ); ?>"></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Two steps', 'zoytar' ); ?></h2>
		<ol>
			<li><?php echo esc_html( sprintf( /* translators: %s: this site's address */ __( 'In your Zoytar studio, open Embed widgets and add %s to where widgets may be shown.', 'zoytar' ), $here ) ); ?></li>
			<li><?php esc_html_e( 'Pick what to show there, copy its WordPress shortcode, and paste it into a page or post (a Shortcode block in the block editor).', 'zoytar' ); ?></li>
		</ol>
	</div>
	<?php
}
