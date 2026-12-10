<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FELDBUCH_DEFAULT_VERSION', '0.3.0' );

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
