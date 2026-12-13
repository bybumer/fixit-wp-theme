<?php
/**
 * Admin panel: «Fixit Remote» menyusu.
 *
 * Menyuda server sınağı müraciətləri və «Qiymətlər və sınaq» ayarları var
 * (inc/remote-trial-admin.php). Statistika (yükləmələr, sessiyalar, demolar)
 * 1.17.7-dən ayrıca paneldədir: stats.fixit.az.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fixit_remote_admin_menu() {
	add_menu_page(
		__( 'Fixit Remote', 'fixit' ),
		__( 'Fixit Remote', 'fixit' ),
		'manage_options',
		'fixit-remote',
		'__return_null',
		'dashicons-download',
		24
	);
}
add_action( 'admin_menu', 'fixit_remote_admin_menu' );

/**
 * Köhnə «İcmal» ünvanı (admin.php?page=fixit-remote) müraciətlərə aparır.
 */
function fixit_remote_admin_redirect() {
	wp_safe_redirect( admin_url( 'edit.php?post_type=fixit_trial' ) );
	exit;
}
add_action( 'load-toplevel_page_fixit-remote', 'fixit_remote_admin_redirect' );

/**
 * WordPress valideyn səhifəni alt menyuya özü əlavə edir; ona ehtiyac yoxdur.
 * Onsuz yuxarı bənd birbaşa müraciətlər siyahısını açır.
 */
function fixit_remote_admin_menu_clean() {
	remove_submenu_page( 'fixit-remote', 'fixit-remote' );
}
add_action( 'admin_menu', 'fixit_remote_admin_menu_clean', 100 );
