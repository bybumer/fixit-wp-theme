<?php
/**
 * Fixit Remote: qiymət cədvəli.
 *
 * Model (Fixit Remote-un lisenziyası agent sayını və açıq modulları yazır):
 * - qiymət paketə və idarə olunan cihazın (agentin) sayına görədir, operator
 *   sayı və eyni anda sessiya sayı heç bir paketdə məhdud deyil;
 * - paketlər: Standart, Pro, Enterprise (fixit_pricing_packages); adlar
 *   lisenziya proqramındakı standard / pro / enterprise ilə eynidir. Ayarda
 *   və kodda köhnə açarlar qalır (esas, idareetme, korporativ); hansı
 *   imkanın hansı paketdə olduğu fixit_pricing_matrix-dədir və lisenziyanın
 *   limits.modules siyahısına uyğun olmalıdır;
 * - pillələr: 50, 100, 250, 500 cihaz; cihaz başına qiymət həcm
 *   artdıqca düşür;
 * - ödəniş aylıq və ya illik ola bilər: aylıq məbləğ = cihaz sayı ×
 *   cihaz başına aylıq qiymət; illik məbləğ = aylıq × (12 − hədiyyə ay).
 *   Hədiyyə ay admin paneldə seçilir (standart 0: illik = 12 ay);
 * - pillədən artıq cihaz 10-luq əlavə ilə həmin pillənin qiymətinə alınır,
 *   ona görə qiymət pillələr arasında sıçrayış etmir (101 cihaz 100-dən
 *   ucuz olmur); kalkulyator ən sərfəli variantı özü seçir.
 *
 * Rəqəmlər admin paneldə dəyişir: Fixit Remote → Qiymətlər və sınaq.
 * Qiymətlər saytda yalnız «Qiymətləri saytda göstər» seçiləndən sonra
 * görünür; o vaxta qədər kartlar «qiymət sorğu ilə» kimi göstərilir.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Səhifə açılanda seçilmiş paket. 1.18.0-a qədər saytda olan tək qiymət də bu paketindir. */
const FIXIT_PRICING_MAIN = 'idareetme';

/**
 * Satılan paketlər, ucuzdan bahaya.
 *
 * @return array<string,array{name:string,text:string}>
 */
function fixit_pricing_packages() {
	return array(
		'esas'       => array(
			'name' => __( 'Standart', 'fixit' ),
			'text' => __( 'Kompüterlərə uzaqdan qoşulmaq və inventar üçün.', 'fixit' ),
		),
		'idareetme'  => array(
			'name' => 'Pro',
			'text' => __( 'Standart paketdəki hər şey, üstəlik skriptlər, proqram yayımı və monitorinq.', 'fixit' ),
		),
		'korporativ' => array(
			'name' => 'Enterprise',
			'text' => __( 'Pro paketindəki hər şey, üstəlik SSO, API və webhooklar.', 'fixit' ),
		),
	);
}

/**
 * Hansı imkan hansı paketdədir. Sətir: mətn və imkanın başladığı paket
 * (ondan bahalı paketlərdə də var).
 */
function fixit_pricing_matrix() {
	return array(
		array( __( 'Uzaqdan qoşulma, fayl ötürmə və çat', 'fixit' ), 'esas' ),
		array( __( 'İnventar, System Manager və ekran bildirişləri', 'fixit' ), 'esas' ),
		array( __( 'Rollar, iki mərhələli giriş və Active Directory', 'fixit' ), 'esas' ),
		array( __( 'Jurnal və ehtiyat nüsxə', 'fixit' ), 'esas' ),
		array( __( 'FIXIT Sorğu Sistemi ilə inteqrasiya', 'fixit' ), 'esas' ),
		array( __( 'Skript kitabxanası və işlər', 'fixit' ), 'idareetme' ),
		array( __( 'Proqram yayımı, Windows və Linux yeniləmələri', 'fixit' ), 'idareetme' ),
		array( __( 'Monitorinq qaydaları və xəbərdarlıqları', 'fixit' ), 'idareetme' ),
		array( __( 'SSO, API və webhooklar', 'fixit' ), 'korporativ' ),
	);
}

/**
 * Pillə kimin üçündür (kartda cihaz sayının altında).
 */
function fixit_pricing_tier_audience() {
	return array(
		'biznes'     => __( 'Kiçik ofis üçün', 'fixit' ),
		'pesekar'    => __( 'Orta şirkət üçün', 'fixit' ),
		'korporativ' => __( 'Filialları olan şirkət üçün', 'fixit' ),
		'muessise'   => __( 'Böyük təşkilat üçün', 'fixit' ),
	);
}

/**
 * Defolt rəqəmlər: cihaz başına aylıq qiymət (sahib 26.12.2026-da təsdiqləyib).
 */
function fixit_pricing_defaults() {
	$tier = static function ( $key, $max, $esas, $idareetme, $korporativ ) {
		return array(
			'key'    => $key,
			'max'    => $max,
			'prices' => array(
				'esas'       => $esas,
				'idareetme'  => $idareetme,
				'korporativ' => $korporativ,
			),
		);
	};

	return array(
		'show'   => false,
		'gift'   => 0,
		'multi2' => 10,
		'multi3' => 15,
		'tiers'  => array(
			$tier( 'biznes', 50, 0.8, 1.2, 1.8 ),
			$tier( 'pesekar', 100, 0.7, 1, 1.5 ),
			$tier( 'korporativ', 250, 0.6, 0.8, 1 ),
			$tier( 'muessise', 500, 0.4, 0.7, 0.8 ),
		),
	);
}

/**
 * Qüvvədə olan qiymətlər (admin ayarı + defolt).
 *
 * Hər pillənin «prices» siyahısında paket üzrə price (cihaz başına, ayda),
 * month və year (pillənin tam məbləği) var.
 *
 * @return array{show:bool,gift:int,months:int,save:int,multi2:int,multi3:int,currency:string,step:int,tiers:array}
 */
function fixit_pricing() {
	$defaults = fixit_pricing_defaults();
	$saved    = get_option( 'fixit_remote_pricing', array() );
	$saved    = is_array( $saved ) ? $saved : array();
	$data     = wp_parse_args( $saved, $defaults );

	// 1.18.1-ə qədər beş pillə var idi, birincisi 25 cihazlıq idi. Köhnə ayarda o
	// sətir atılır ki, qalan qiymətlər öz pilləsində qalsın.
	$rows = is_array( $data['tiers'] ) ? array_values( $data['tiers'] ) : array();
	$rows = array_slice( $rows, -count( $defaults['tiers'] ) );

	$gift   = min( 3, max( 0, (int) $data['gift'] ) );
	$months = 12 - $gift;

	$tiers = array();
	$prev  = 0;
	foreach ( $defaults['tiers'] as $i => $def ) {
		$row = isset( $rows[ $i ] ) && is_array( $rows[ $i ] ) ? $rows[ $i ] : array();
		$max = max( $prev + 1, (int) ( isset( $row['max'] ) ? $row['max'] : $def['max'] ) );

		$prices = array();
		foreach ( $def['prices'] as $package => $price ) {
			if ( isset( $row['prices'][ $package ] ) ) {
				$price = $row['prices'][ $package ];
			} elseif ( FIXIT_PRICING_MAIN === $package && isset( $row['price'] ) ) {
				$price = $row['price']; // 1.18.0-a qədər yadda saxlanan tək qiymət.
			}
			$price = max( 0, round( (float) $price, 2 ) );

			$prices[ $package ] = array(
				'price' => $price,
				'month' => round( $max * $price, 2 ),
				'year'  => round( $max * $price * $months, 2 ),
			);
		}

		$tiers[] = array(
			'key'    => $def['key'],
			'max'    => $max,
			'prices' => $prices,
		);
		$prev = $max;
	}

	return array(
		'show'     => (bool) $data['show'],
		'gift'     => $gift,
		'months'   => $months,
		'save'     => (int) round( $gift / 12 * 100 ),
		'multi2'   => min( 50, max( 0, (int) $data['multi2'] ) ),
		'multi3'   => min( 50, max( 0, (int) $data['multi3'] ) ),
		'currency' => 'AZN',
		'step'     => 10,
		'tiers'    => $tiers,
	);
}

/**
 * Rəqəmin ayırıcıları saytın dilinə görə.
 *
 * WordPress-in öz formatı admin dilindən asılıdır (canlıda başqa dil ola
 * bilər), ona görə burada açıq verilir: AZ və RU — "1 050,50", EN — "1,050.50".
 *
 * @return array{0:string,1:string} [onluq, minlik]
 */
function fixit_pricing_separators() {
	$lang = function_exists( 'fixit_lang' ) ? fixit_lang() : 'az';
	return 'en' === $lang ? array( '.', ',' ) : array( ',', "\u{00A0}" );
}

/**
 * Pul məbləği: "1 050 AZN", "3,50 AZN".
 *
 * @param float $amount Məbləğ.
 */
function fixit_pricing_money( $amount ) {
	$decimals = ( abs( $amount - round( $amount ) ) < 0.005 ) ? 0 : 2;
	list( $dec, $thousands ) = fixit_pricing_separators();
	return number_format( (float) $amount, $decimals, $dec, $thousands ) . "\u{00A0}AZN";
}

/**
 * Agent sayı üçün ən sərfəli variant (sayt kalkulyatoru ilə eyni hesab).
 *
 * @param int    $agents  Cihaz sayı.
 * @param string $package Paketin açarı.
 * @return array{tier:array,extra:int,month:float,year:float}|null null — fərdi təklif.
 */
function fixit_pricing_quote( $agents, $package = FIXIT_PRICING_MAIN ) {
	$p    = fixit_pricing();
	$last = end( $p['tiers'] );
	if ( $agents > $last['max'] ) {
		return null;
	}

	$best = null;
	foreach ( $p['tiers'] as $tier ) {
		$extra = max( 0, (int) ceil( ( $agents - $tier['max'] ) / $p['step'] ) * $p['step'] );
		$month = round( ( $tier['max'] + $extra ) * $tier['prices'][ $package ]['price'], 2 );
		if ( null === $best || $month < $best['month'] ) {
			$best = array(
				'tier'  => $tier,
				'extra' => $extra,
				'month' => $month,
				'year'  => round( $month * $p['months'], 2 ),
			);
		}
	}
	return $best;
}

/**
 * Hər paketdə eyni olan şərtlər.
 */
function fixit_pricing_includes() {
	return array(
		__( 'Operator sayı məhdud deyil, eyni anda istənilən qədər sessiya', 'fixit' ),
		__( 'Server sizdə qurulur, məlumat şirkətdən çıxmır', 'fixit' ),
		__( 'Lisenziya müddətində bütün yeni versiyalar', 'fixit' ),
		__( 'Windows və Linux cihazları eyni qaydada sayılır', 'fixit' ),
		__( 'Cihaz silinəndə və ya bloklananda yeri boşalır', 'fixit' ),
		__( '14 günlük sınaqda bütün paketlərin imkanları açıqdır', 'fixit' ),
	);
}

/**
 * Məbləğ HTML-də: AZN yazısı və data-azn (valyuta seçiləndə brauzer çevirir).
 *
 * @param float $amount Məbləğ, AZN.
 */
function fixit_pricing_money_html( $amount ) {
	return '<span data-azn="' . esc_attr( round( (float) $amount, 2 ) ) . '">' . esc_html( fixit_pricing_money( $amount ) ) . '</span>';
}

/**
 * Məbləğ, aylıq və illik görünüşü ilə (seçim JS ilə dəyişir, JS olmasa aylıq).
 *
 * @param float  $month Aylıq məbləğ.
 * @param float  $year  İllik məbləğ.
 * @param string $class Əlavə sinif.
 */
function fixit_pricing_amount( $month, $year, $class = '' ) {
	?>
	<span class="price-amount <?php echo esc_attr( $class ); ?>">
		<span data-bill="month"><b data-azn="<?php echo esc_attr( round( (float) $month, 2 ) ); ?>"><?php echo esc_html( fixit_pricing_money( $month ) ); ?></b><small><?php esc_html_e( 'ayda', 'fixit' ); ?></small></span>
		<span data-bill="year"><b data-azn="<?php echo esc_attr( round( (float) $year, 2 ) ); ?>"><?php echo esc_html( fixit_pricing_money( $year ) ); ?></b><small><?php esc_html_e( 'ildə', 'fixit' ); ?></small></span>
	</span>
	<?php
}

/**
 * Paketlərin müqayisə cədvəli.
 *
 * @param array $p        fixit_pricing().
 * @param array $packages fixit_pricing_packages().
 */
function fixit_pricing_compare( $p, $packages ) {
	$order = array_keys( $packages );
	?>
	<table class="pkg-table">
		<thead>
			<tr>
				<th scope="col"><?php esc_html_e( 'İmkan', 'fixit' ); ?></th>
				<?php foreach ( $packages as $key => $package ) : ?>
					<th scope="col" data-col="<?php echo esc_attr( $key ); ?>">
						<?php echo esc_html( $package['name'] ); ?>
						<?php if ( $p['show'] ) : ?>
							<small>
								<?php
								/* translators: %s: ən kiçik pillənin aylıq qiyməti */
								echo sprintf( esc_html__( 'ayda %s-dən', 'fixit' ), fixit_pricing_money_html( $p['tiers'][0]['prices'][ $key ]['month'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hər iki hissə escape olunub
								?>
							</small>
						<?php endif; ?>
					</th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( fixit_pricing_matrix() as $row ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( $row[0] ); ?></th>
					<?php foreach ( $order as $i => $key ) : ?>
						<td data-col="<?php echo esc_attr( $key ); ?>">
							<?php if ( $i >= array_search( $row[1], $order, true ) ) : ?>
								<?php fixit_icon( 'check' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Var', 'fixit' ); ?></span>
							<?php else : ?>
								<span class="pkg-table__no" aria-hidden="true">–</span><span class="screen-reader-text"><?php esc_html_e( 'Yoxdur', 'fixit' ); ?></span>
							<?php endif; ?>
						</td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Qiymət bölməsi (Fixit Remote məhsul səhifəsində).
 */
function fixit_pricing_section() {
	$p        = fixit_pricing();
	$packages = fixit_pricing_packages();
	$audience = fixit_pricing_tier_audience();
	$last     = end( $p['tiers'] );
	$contact  = add_query_arg( 'product', 'Fixit Remote', fixit_page_url( 'template-contact.php' ) );
	/* translators: %s: faiz */
	$save = $p['save'] ? sprintf( __( '%s%% qənaət', 'fixit' ), number_format_i18n( $p['save'] ) ) : '';
	?>
	<section class="section section--soft price-section" id="pricing" data-billing="month" data-package="<?php echo esc_attr( FIXIT_PRICING_MAIN ); ?>" data-rates="<?php echo esc_url( rest_url( 'fixit/v1/rates' ) ); ?>" data-sep="<?php echo esc_attr( wp_json_encode( fixit_pricing_separators() ) ); ?>">
		<div class="container">
			<div class="section-head section-head--center reveal">
				<span class="eyebrow"><?php fixit_icon( 'tag' ); ?><?php esc_html_e( 'Qiymətlər', 'fixit' ); ?></span>
				<h2><?php esc_html_e( 'Yalnız lazım olan imkanlara və cihaz sayına görə ödəyirsiniz', 'fixit' ); ?></h2>
				<p><?php esc_html_e( 'Paketi seçin, qiymət cihaz sayına görə hesablanır. Komandanızda neçə operator olsa da qiymət dəyişmir. Ödənişi aylıq və ya illik edə bilərsiniz.', 'fixit' ); ?></p>
			</div>

			<?php if ( $p['show'] ) : ?>
				<div class="pkg-toggle" role="group" aria-label="<?php esc_attr_e( 'Paket', 'fixit' ); ?>" hidden>
					<?php foreach ( $packages as $key => $package ) : ?>
						<button type="button" data-pkg-set="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo FIXIT_PRICING_MAIN === $key ? 'true' : 'false'; ?>"><?php echo esc_html( $package['name'] ); ?></button>
					<?php endforeach; ?>
				</div>
				<p class="pkg-text" aria-live="polite">
					<?php foreach ( $packages as $key => $package ) : ?>
						<span data-pkg="<?php echo esc_attr( $key ); ?>"><b><?php echo esc_html( $package['name'] ); ?>:</b> <?php echo esc_html( $package['text'] ); ?></span>
					<?php endforeach; ?>
				</p>
				<div class="price-tools">
				<div class="bill-toggle" role="group" aria-label="<?php esc_attr_e( 'Ödəniş dövrü', 'fixit' ); ?>" hidden>
					<button type="button" data-bill-set="month" aria-pressed="true"><?php esc_html_e( 'Aylıq ödəniş', 'fixit' ); ?></button>
					<button type="button" data-bill-set="year" aria-pressed="false"><?php esc_html_e( 'İllik ödəniş', 'fixit' ); ?><?php if ( $save ) : ?><span class="bill-toggle__save"><?php echo esc_html( $save ); ?></span><?php endif; ?></button>
				</div>
				<div class="cur-toggle" role="group" aria-label="<?php esc_attr_e( 'Valyuta', 'fixit' ); ?>" hidden>
					<?php foreach ( fixit_fx_currencies() as $fixit_cur ) : ?>
						<button type="button" data-cur-set="<?php echo esc_attr( $fixit_cur ); ?>" aria-pressed="<?php echo 'AZN' === $fixit_cur ? 'true' : 'false'; ?>"><?php echo esc_html( $fixit_cur ); ?></button>
					<?php endforeach; ?>
				</div>
				</div>
			<?php endif; ?>

			<div class="price-grid reveal">
				<?php foreach ( $p['tiers'] as $tier ) : ?>
					<?php $featured = ( 'pesekar' === $tier['key'] ); ?>
					<article class="price-card<?php echo $featured ? ' price-card--featured' : ''; ?>">
						<?php if ( $featured ) : ?>
							<span class="price-card__badge"><?php esc_html_e( 'Ən çox seçilən', 'fixit' ); ?></span>
						<?php endif; ?>

						<header class="price-card__head">
							<h3>
								<?php
								/* translators: %s: cihaz sayı */
								echo esc_html( sprintf( __( '%s cihaza qədər', 'fixit' ), number_format_i18n( $tier['max'] ) ) );
								?>
							</h3>
							<p><?php echo esc_html( isset( $audience[ $tier['key'] ] ) ? $audience[ $tier['key'] ] : '' ); ?></p>
						</header>

						<div class="price-card__price">
							<?php if ( $p['show'] ) : ?>
								<?php foreach ( $tier['prices'] as $key => $price ) : ?>
									<div data-pkg="<?php echo esc_attr( $key ); ?>">
										<?php fixit_pricing_amount( $price['month'], $price['year'] ); ?>
										<p class="price-card__note">
											<span data-bill="month">
												<?php
												/* translators: %s: qiymət */
												echo sprintf( esc_html__( 'cihaz başına %s', 'fixit' ), fixit_pricing_money_html( $price['price'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hər iki hissə escape olunub
												?>
											</span>
											<span data-bill="year">
												<?php
												/* translators: 1: aylıq məbləğ, 2: ödənilən ay sayı */
												echo sprintf( esc_html__( '%1$s × %2$d ay', 'fixit' ), fixit_pricing_money_html( $price['month'] ), (int) $p['months'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hər iki hissə escape olunub
												?>
												<?php if ( $save ) : ?>
													<em class="price-save"><?php echo esc_html( $save ); ?></em>
												<?php endif; ?>
											</span>
										</p>
									</div>
								<?php endforeach; ?>
							<?php else : ?>
								<span class="price-amount price-amount--ask"><b><?php esc_html_e( 'Qiymət sorğu ilə', 'fixit' ); ?></b></span>
								<p class="price-card__note"><?php esc_html_e( 'təklifi sınaqla birlikdə göndəririk', 'fixit' ); ?></p>
							<?php endif; ?>
						</div>

						<a class="btn <?php echo $featured ? 'btn--primary' : 'btn--ghost'; ?> btn--block" href="#trial"><?php esc_html_e( '14 gün pulsuz sınayın', 'fixit' ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( $p['show'] ) : ?>
				<p class="price-fx" hidden
					data-tpl="<?php echo esc_attr__( 'Qiymətlər AZN ilə müəyyən olunur. {cur} məbləği Azərbaycan Mərkəzi Bankının {date} tarixli məzənnəsi ilə təxminidir: 1 {cur} = {rate} AZN.', 'fixit' ); ?>"
					data-fail="<?php echo esc_attr__( 'Məzənnəni hazırda almaq olmadı, qiymətlər AZN ilə göstərilir.', 'fixit' ); ?>"></p>
			<?php endif; ?>

			<div class="price-custom reveal">
				<span class="price-custom__icon"><?php fixit_icon( 'users' ); ?></span>
				<p>
					<strong><?php esc_html_e( 'Fərdi təklif', 'fixit' ); ?></strong>
					<span>
						<?php
						/* translators: %s: cihaz sayı */
						echo esc_html( sprintf( __( '%s cihazdan çox olduqda qiymət fərdi yanaşma ilə hesablanır.', 'fixit' ), number_format_i18n( $last['max'] ) ) );
						?>
					</span>
				</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( $contact ); ?>"><?php esc_html_e( 'Bizimlə əlaqə', 'fixit' ); ?></a>
			</div>

			<?php if ( $p['show'] ) : ?>
				<div class="price-calc reveal" data-price-calc
					data-tiers="<?php echo esc_attr( wp_json_encode( $p['tiers'] ) ); ?>"
					data-names="<?php echo esc_attr( wp_json_encode( wp_list_pluck( $packages, 'name' ) ) ); ?>"
					data-step="<?php echo esc_attr( $p['step'] ); ?>"
					data-months="<?php echo esc_attr( $p['months'] ); ?>"
					data-sep="<?php echo esc_attr( wp_json_encode( fixit_pricing_separators() ) ); ?>"
					data-per-month="<?php esc_attr_e( 'ayda', 'fixit' ); ?>"
					data-per-year="<?php esc_attr_e( 'ildə', 'fixit' ); ?>"
					data-tpl-tier="<?php echo esc_attr__( '{package} paketi, {max} cihaz{extra}', 'fixit' ); ?>"
					data-tpl-extra="<?php echo esc_attr__( ' və {extra} əlavə cihaz', 'fixit' ); ?>"
					data-tpl-alt-month="<?php echo esc_attr__( 'Aylıq ödənişdə: {v}', 'fixit' ); ?>"
					data-tpl-alt-year="<?php echo esc_attr__( 'İllik ödənişdə: {v}', 'fixit' ); ?>"
					data-tpl-custom-title="<?php esc_attr_e( 'Fərdi təklif', 'fixit' ); ?>"
					data-tpl-custom="<?php echo esc_attr__( '{n} cihaz üçün fərdi təklif hazırlayırıq, bizimlə əlaqə saxlayın.', 'fixit' ); ?>">
					<div class="price-calc__input">
						<label for="price-calc-n"><?php esc_html_e( 'Neçə cihazınız var?', 'fixit' ); ?></label>
						<div class="price-calc__row">
							<input type="range" id="price-calc-range" min="1" max="<?php echo esc_attr( $last['max'] + 100 ); ?>" value="100" aria-label="<?php esc_attr_e( 'Cihaz sayı', 'fixit' ); ?>">
							<input type="number" id="price-calc-n" min="1" max="100000" value="100" inputmode="numeric">
						</div>
					</div>
					<div class="price-calc__out" aria-live="polite">
						<span class="price-calc__label"><?php esc_html_e( 'Sizin qiymətiniz', 'fixit' ); ?></span>
						<span class="price-calc__tier" data-calc="tier"></span>
						<span class="price-calc__big" data-calc="big"></span>
						<span class="price-calc__alt" data-calc="alt"></span>
					</div>
				</div>
			<?php endif; ?>

			<div class="price-compare reveal">
				<h3><?php esc_html_e( 'Paketlər nə ilə fərqlənir', 'fixit' ); ?></h3>
				<?php fixit_pricing_compare( $p, $packages ); ?>
			</div>

			<div class="price-compare reveal">
				<div class="price-compare__all">
					<h3><?php esc_html_e( 'Hər paketə daxildir', 'fixit' ); ?></h3>
					<ul class="price-includes">
						<?php foreach ( fixit_pricing_includes() as $line ) : ?>
							<li><?php fixit_icon( 'check' ); ?><span><?php echo esc_html( $line ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<?php if ( $p['show'] && ( $p['multi2'] || $p['multi3'] ) ) : ?>
					<p class="price-foot">
						<?php
						/* translators: 1: 2 illik endirim, 2: 3 illik endirim */
						echo esc_html( sprintf( __( '2 illik müqavilədə %1$s%%, 3 illikdə %2$s%% endirim.', 'fixit' ), number_format_i18n( $p['multi2'] ), number_format_i18n( $p['multi3'] ) ) );
						?>
					</p>
				<?php endif; ?>
			</div>

			<div class="price-license reveal">
				<div>
					<h3><?php esc_html_e( 'Lisenziya almaq istəyirsiniz?', 'fixit' ); ?></h3>
					<p><?php esc_html_e( 'Lisenziya müqavilə əsasında rəsmiləşdirilir, ödəniş bank köçürməsi ilə. Bizə yazın: cihaz sayınıza görə müqaviləni və hesab-fakturanı hazırlayırıq, ödənişdən sonra lisenziya açarını göndəririk.', 'fixit' ); ?></p>
				</div>
				<a class="btn btn--primary" href="<?php echo esc_url( $contact . '#contact-form' ); ?>"><?php esc_html_e( 'Lisenziya üçün müraciət', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?></a>
			</div>
		</div>
	</section>
	<?php
}
