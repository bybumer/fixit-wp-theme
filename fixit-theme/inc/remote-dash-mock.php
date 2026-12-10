<?php
/**
 * Fixit Remote: başlıqdakı idarə lövhəsi (şəkil yox, HTML/CSS).
 *
 * Ekran şəkli kiçildiləndə yazılar oxunmur. Bu lövhə səhifənin öz şrifti ilə
 * çəkilir: istənilən ekranda kəskindir, mətnlər seçilmiş dildə görünür.
 * Rəqəmlər remote-demo.fixit.az-dakı nümunə məlumatla eynidir.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lövhənin HTML-i.
 *
 * @param string $variant 'hero' (məhsul səhifəsi) və ya 'slide' (ana səhifənin slaydı, alçaq).
 */
function fixit_remote_dash_mock( $variant = 'hero' ) {
	// Son 14 günün sessiya sayı (demo ilə eyni şəkil).
	$bars = array( 9, 1, 2, 11, 10, 11, 12, 13, 1, 3, 12, 10, 12, 3 );
	$max  = max( $bars );

	$live = array(
		array( 'computer', __( 'Kamran Əhmədov qoşuldu', 'fixit' ), 'MX-PC04', __( 'indi', 'fixit' ), 'ok' ),
		array( 'zap', __( 'Skript işlədi', 'fixit' ), __( '12 cihaz', 'fixit' ), __( '2 dəq', 'fixit' ), '' ),
		array( 'download', __( 'Proqram yayıldı', 'fixit' ), 'Google Chrome', __( '9 dəq', 'fixit' ), '' ),
		array( 'shield', __( 'Ehtiyat nüsxə hazırdır', 'fixit' ), '4.2 MB', __( '1 saat', 'fixit' ), '' ),
	);

	$nav = array( 'gauge', 'computer', 'activity', 'wrench', 'chart', 'users' );
	?>
	<div class="dmock dmock--<?php echo esc_attr( $variant ); ?>" role="img" aria-label="<?php esc_attr_e( 'Fixit Remote idarə lövhəsi: onlayn cihazlar, sessiyalar və canlı hadisələr', 'fixit' ); ?>">
		<div class="dmock__side" aria-hidden="true">
			<span class="dmock__logo">X</span>
			<?php foreach ( $nav as $i => $ico ) : ?>
				<span class="dmock__nav<?php echo 0 === $i ? ' is-on' : ''; ?>"><?php fixit_icon( $ico ); ?></span>
			<?php endforeach; ?>
		</div>

		<div class="dmock__main" aria-hidden="true">
			<div class="dmock__top">
				<span class="dmock__crumb"><?php esc_html_e( 'İdarə lövhəsi', 'fixit' ); ?></span>
				<span class="dmock__ok"><i></i><?php esc_html_e( 'Server işləyir', 'fixit' ); ?></span>
			</div>
			<div class="dmock__hello"><?php esc_html_e( 'Günortanız xeyir,', 'fixit' ); ?> <b>Kamran</b></div>

			<div class="dmock__kpis">
				<div class="dmock__kpi">
					<span class="dmock__lbl"><i class="is-green"></i><?php esc_html_e( 'Onlayn', 'fixit' ); ?></span>
					<strong>27<small>/ 39</small></strong>
					<span class="dmock__meter"><i style="width:69%"></i></span>
				</div>
				<div class="dmock__kpi">
					<span class="dmock__lbl"><i class="is-blue"></i><?php esc_html_e( 'Sessiyalar', 'fixit' ); ?></span>
					<strong>127</strong>
					<span class="dmock__sub"><?php esc_html_e( 'son 14 gün', 'fixit' ); ?></span>
				</div>
				<div class="dmock__kpi">
					<span class="dmock__lbl"><i class="is-amber"></i><?php esc_html_e( 'Xəbərdarlıq', 'fixit' ); ?></span>
					<strong>2</strong>
					<span class="dmock__sub"><?php esc_html_e( 'açıq', 'fixit' ); ?></span>
				</div>
			</div>

			<div class="dmock__row">
				<div class="dmock__card dmock__chart">
					<div class="dmock__head"><?php esc_html_e( 'Sessiyalar, son 14 gün', 'fixit' ); ?></div>
					<div class="dmock__bars">
						<?php foreach ( $bars as $i => $v ) : ?>
							<i style="--h:<?php echo esc_attr( round( max( $v, 0.6 ) / $max * 100 ) ); ?>%;--d:<?php echo esc_attr( $i * 45 ); ?>ms"></i>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="dmock__card dmock__live">
					<div class="dmock__head"><span class="dmock__pulse"></span><?php esc_html_e( 'Canlı', 'fixit' ); ?></div>
					<ul>
						<?php foreach ( $live as $i => $row ) : ?>
							<li style="--d:<?php echo esc_attr( 500 + $i * 160 ); ?>ms" class="<?php echo $row[4] ? 'is-' . esc_attr( $row[4] ) : ''; ?>">
								<span class="dmock__ico"><?php fixit_icon( $row[0] ); ?></span>
								<span class="dmock__txt"><b><?php echo esc_html( $row[1] ); ?></b><small><?php echo esc_html( $row[2] ); ?></small></span>
								<time><?php echo esc_html( $row[3] ); ?></time>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="dmock__task">
						<span><?php esc_html_e( 'Agentlər yenilənir', 'fixit' ); ?></span>
						<b>31 / 39</b>
						<span class="dmock__meter dmock__meter--blue"><i style="width:79%"></i></span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}
