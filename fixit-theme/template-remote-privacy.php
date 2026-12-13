<?php
/**
 * Template Name: Fixit Remote — Məxfilik siyasəti
 *
 * Fixit Remote-un bütün hissələrini (Windows proqramı, Client, şirkət serveri,
 * mobil tətbiq, id.fixit.az) əhatə edən məxfilik siyasəti. Google Play və
 * proqramın özü bu ünvanı göstərir: fixit.az/fixit-remote-privacy/.
 *
 * Mətn: Fixit-Remote/docs/legal/privacy-policy*.md → tools/remote-docs.py.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
fixit_remote_doc_page( 'privacy', 'lock' );
get_footer();
