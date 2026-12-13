<?php
/**
 * Template Name: Fixit Remote — Lisenziya müqaviləsi
 *
 * Fixit Remote-un lisenziya (istifadə) müqaviləsi: fixit.az/fixit-remote-license/.
 * Proqramın ilk açılışında və ☰ menyusunda bu ünvan göstərilir.
 *
 * Mətn: Fixit-Remote/docs/legal/eula*.md → tools/remote-docs.py.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
fixit_remote_doc_page( 'license', 'shield' );
get_footer();
