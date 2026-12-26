<?php
/**
 * «Sayı Yolu» oyununun məxfilik siyasəti: /sayi-yolu-privacy/
 *
 * Google Play oyun üçün açıq məxfilik ünvanı tələb edir. Oyun saytın İT
 * mövzusuna aid deyil, ona görə səhifə yalnız birbaşa linklə açılır:
 * WordPress-də səhifə yaradılmır (menyu, sayt axtarışı, sitemap və REST-də
 * yoxdur), heç yerdən link verilmir və axtarış sistemlərinə noindex deyilir.
 * robots.txt-də bağlamayın: onda robot noindex-i görməz, Google Play isə
 * səhifəni aça bilməz.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param WP $wp Cari sorğu.
 */
function fixit_sayi_yolu_privacy( $wp ) {
	if ( 'sayi-yolu-privacy' !== trim( (string) $wp->request, '/' ) ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex, nofollow, noarchive' );
	if ( function_exists( 'fixit_security_headers' ) ) {
		fixit_security_headers();
	}

	require __DIR__ . '/sayi-yolu-privacy-page.php';
	exit;
}
add_action( 'parse_request', 'fixit_sayi_yolu_privacy' );
