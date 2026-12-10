<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FELDBUCH_DEFAULT_VERSION', '0.1.0' );

require_once get_template_directory() . '/inc/class-updater.php';
Feldbuch_Default_Updater::init();

