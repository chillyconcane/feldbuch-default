<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FELDBUCH_DEFAULT_VERSION', '0.4.1' );

require_once get_template_directory() . '/inc/class-updater.php';
Feldbuch_Default_Updater::init();

/** Anmelden/Abmelden mit Nutzername für den Header ([fbd_account]). */
add_shortcode(
	'fbd_account',
	function () {
		if ( is_user_logged_in() ) {
			$u = wp_get_current_user();
			return '<span class="fbd-account"><span class="fbd-user">' . esc_html( $u->display_name ) . '</span><a href="' . esc_url( wp_logout_url( home_url( '/' ) ) ) . '">' . esc_html__( 'Abmelden', 'feldbuch-default' ) . '</a></span>';
		}
		global $wp;
		$here = home_url( add_query_arg( array(), $wp->request ?? '' ) );
		return '<span class="fbd-account"><a class="fbd-login" href="' . esc_url( wp_login_url( $here ) ) . '">' . esc_html__( 'Anmelden', 'feldbuch-default' ) . '</a></span>';
	}
);

/** Logo für die Kopfleiste ([fbd_logo]): helle und dunkle Variante, die Stilvariante „Nacht" blendet die passende ein. */
add_shortcode(
	'fbd_logo',
	function () {
		$u = get_theme_file_uri( 'assets/images/' );
		return '<a class="fbd-logo" href="' . esc_url( home_url( '/' ) ) . '" aria-label="agridoc"><img class="fbd-logo-light" src="' . esc_url( $u . 'agridoc-logo.png' ) . '" alt="agridoc – Dokumentation leicht gemacht"><img class="fbd-logo-dark" src="' . esc_url( $u . 'agridoc-logo-dunkel.png' ) . '" alt=""></a>';
	}
);

/** Favicon, solange in WordPress kein eigenes Website-Icon gesetzt ist. */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( 'assets/images/agridoc-favicon.svg' ) ) . '">' . "\n";
		}
	}
);
add_action(
	'admin_head',
	function () {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( 'assets/images/agridoc-favicon.svg' ) ) . '">' . "\n";
	}
);

/** Block-Themes laden style.css nicht von selbst: hier einbinden (Kopfleiste, Logo, Akzentfarbe). */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'feldbuch-default', get_stylesheet_uri(), array(), FELDBUCH_DEFAULT_VERSION );
	}
);
