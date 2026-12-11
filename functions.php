<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FELDBUCH_DEFAULT_VERSION', '0.16.7' );

require_once get_template_directory() . '/inc/class-updater.php';
Feldbuch_Default_Updater::init();

/** Anmelden/Abmelden mit Nutzername für den Header ([fbd_account]). */
add_shortcode(
	'fbd_account',
	function () {
		if ( is_user_logged_in() ) {
			$u    = wp_get_current_user();
			$help = defined( 'FELDBUCH_URL' ) ? FELDBUCH_URL . 'assets/help.html' : home_url( '/#hilfe' );
			if ( class_exists( 'Feldbuch_Access' ) && method_exists( 'Feldbuch_Access', 'app_url' ) ) {
				$app = Feldbuch_Access::app_url();
				if ( $app ) {
					$help = $app . '#hilfe';
				}
			}
			return '<span class="fbd-account"><span class="fbd-user">' . esc_html( $u->display_name ) . '</span><a class="fbd-help" href="' . esc_url( $help ) . '">' . esc_html__( 'Hilfe', 'feldbuch-default' ) . '</a><a class="fbd-btn-primary" href="' . esc_url( wp_logout_url( home_url( '/' ) ) ) . '">' . esc_html__( 'Abmelden', 'feldbuch-default' ) . '</a></span>';
		}
		global $wp;
		$here = home_url( add_query_arg( array(), $wp->request ?? '' ) );
		return '<span class="fbd-account"><a class="fbd-login fbd-btn-primary" href="' . esc_url( wp_login_url( $here ) ) . '">' . esc_html__( 'Anmelden', 'feldbuch-default' ) . '</a></span>';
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

/** Zwei Menüs: eines für Besucher (abgemeldet), eines für Mitglieder (angemeldet). Zuordnung unter Design → Menüs → Positionen. */
add_action(
	'after_setup_theme',
	function () {
		register_nav_menus(
			array(
				'fbd_visitor' => 'Besucher-Menü (abgemeldet: Willkommen, Funktionen, Vorteile …)',
				'fbd_member'  => 'Mitglieder-Menü (angemeldet: Mein Betrieb und Arbeitsseiten)',
			)
		);
	}
);

/**
 * Hauptmenü der Kopfleiste ([fbd_nav]). Abgemeldete sehen das Besucher-Menü, Angemeldete das Mitglieder-Menü.
 * Ist für die Position kein Menü zugeordnet, gilt eine automatische Liste:
 * Besucher = Startseite + alle Seiten ohne App, Mitglieder = nur Seiten mit dem Feldbuch-Shortcode (die App-Seiten).
 * Funktionen, Vorteile u. a. bleiben per Adresse für alle erreichbar, stehen aber nicht im Menü der Angemeldeten.
 * Am Handy öffnet sich das Menü hinter einem Symbol (ohne JavaScript).
 */
add_shortcode(
	'fbd_nav',
	function () {
		$member = is_user_logged_in();
		$loc    = $member ? 'fbd_member' : 'fbd_visitor';
		$li     = '';
		if ( has_nav_menu( $loc ) ) {
			$li = (string) wp_nav_menu(
				array(
					'theme_location' => $loc,
					'container'      => false,
					'items_wrap'     => '%3$s',
					'fallback_cb'    => false,
					'echo'           => false,
					'depth'          => 1,
				)
			);
		} else {
			$items = array();
			$cur   = get_queried_object_id();
			if ( ! $member ) {
				$items[] = array( home_url( '/' ), 'Startseite', is_front_page() );
			}
			foreach ( get_pages( array( 'sort_column' => 'menu_order,post_title', 'parent' => 0 ) ) as $p ) {
				if ( (int) get_option( 'page_on_front' ) === (int) $p->ID || (int) get_option( 'page_for_posts' ) === (int) $p->ID ) {
					continue;
				}
				$is_app = false !== strpos( (string) $p->post_content, '[feldbuch' );
				if ( $is_app !== $member ) {
					continue; // Besucher: ohne App-Seiten, Mitglieder: nur App-Seiten
				}
				$items[] = array( get_permalink( $p ), get_the_title( $p ), (int) $p->ID === (int) $cur );
			}
			foreach ( $items as $i ) {
				$li .= '<li><a href="' . esc_url( $i[0] ) . '"' . ( $i[2] ? ' aria-current="page"' : '' ) . '>' . esc_html( $i[1] ) . '</a></li>';
			}
		}
		return '<nav class="fbd-nav" aria-label="Hauptmenü"><input type="checkbox" id="fbd-burger" class="fbd-burger-cb"><label for="fbd-burger" class="fbd-burger" aria-label="Menü"><span></span><span></span><span></span></label><ul>' . $li . '</ul></nav>';
	}
);

/** Seitenbeschreibung (meta description): Auszug der Seite, sonst der Standardsatz. Entfällt, wenn ein SEO-Plugin aktiv ist. */
add_action(
	'wp_head',
	function () {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || is_404() ) {
			return;
		}
		$default = 'agridoc – Dokumentation leicht gemacht: Flächen, Arbeiten und Pflanzenschutz im Betrieb festhalten und für die Kontrolle ausdrucken.';
		$text    = '';
		if ( is_singular() && ! is_front_page() ) {
			$p    = get_queried_object();
			$text = $p && ! empty( $p->post_excerpt ) ? $p->post_excerpt : ( $p ? wp_strip_all_tags( strip_shortcodes( (string) $p->post_content ) ) : '' );
			$text = trim( preg_replace( '/\s+/', ' ', $text ) );
			if ( mb_strlen( $text ) > 155 ) {
				$text = mb_substr( $text, 0, 152 ) . '…';
			}
		}
		echo '<meta name="description" content="' . esc_attr( $text ?: $default ) . '">' . "\n";
	},
	1
);

/** Fußzeilen-Links ([fbd_legal]): Datenschutz und Impressum, sobald die Seiten veröffentlicht sind. */
add_shortcode(
	'fbd_legal',
	function () {
		$out = array();
		$pp  = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $pp && 'publish' === get_post_status( $pp ) ) {
			$out[] = '<a href="' . esc_url( get_permalink( $pp ) ) . '">Datenschutz</a>';
		}
		$imp = get_page_by_path( 'impressum' );
		if ( $imp && 'publish' === $imp->post_status ) {
			$out[] = '<a href="' . esc_url( get_permalink( $imp ) ) . '">Impressum</a>';
		}
		return $out ? '<p class="has-text-align-center fbd-legal">' . implode( ' · ', $out ) . '</p>' : '';
	}
);
