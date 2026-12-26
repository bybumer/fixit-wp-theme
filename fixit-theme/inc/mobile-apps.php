<?php
/**
 * Mobil tətbiqlərimiz: saytın alt hissəsində QR kodları ilə göstərilir.
 *
 * Tətbiq yalnız Google Play ünvanı (functions.php-də *_PLAYSTORE) dolu
 * olanda və QR şəkli (assets/img/) varsa görünür. Fixit Remote hazırda
 * gizlidir: FIXIT_REMOTE_PLAYSTORE yazılan kimi özü əlavə olunur, QR kodu
 * artıq hazırdır. Yeni tətbiq: tools/qr-yarat.py + aşağıdakı siyahı.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Görünən tətbiqlər.
 *
 * @return array<int,array{name:string,text:string,url:string,qr:string}>
 */
function fixit_mobile_apps() {
	$apps = array(
		array(
			'name' => 'FIXIT Ticket',
			'text' => __( 'Sorğu Sistemi telefonda', 'fixit' ),
			'url'  => FIXIT_TICKET_PLAYSTORE,
			'qr'   => 'qr-fixit-ticket-android.svg',
		),
		array(
			'name' => 'Fixit Remote',
			'text' => __( 'Uzaqdan qoşulma telefondan', 'fixit' ),
			'url'  => FIXIT_REMOTE_PLAYSTORE,
			'qr'   => 'qr-fixit-remote-android.svg',
		),
	);

	$out = array();
	foreach ( $apps as $app ) {
		if ( $app['url'] && file_exists( get_template_directory() . '/assets/img/' . $app['qr'] ) ) {
			$app['qr'] = get_template_directory_uri() . '/assets/img/' . $app['qr'];
			$out[]     = $app;
		}
	}
	return $out;
}
