<?php
/**
 * Template Name: Fixit Remote — İstifadəçi təlimatı
 *
 * Şəkilli istifadəçi təlimatı: fixit.az/fixit-remote-user-guide/. Proqramın
 * ☰ menyusu, Kömək pəncərəsi və Ayarlar bu ünvanı açır.
 *
 * Mətn: Fixit-Remote/docs/guide/user-guide*.md, şəkillər
 * Fixit-Remote/scripts/guide-shots.ps1 → tools/remote-docs.py.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
fixit_remote_doc_page( 'guide', 'book' );
get_footer();
