<?php
/**
 * Ana səhifə.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$fixit_services     = fixit_get_services( 6 );
$fixit_products     = fixit_get_products( 4 );
$fixit_reviews      = fixit_get_reviews( 3 );
$fixit_contact_url  = fixit_page_url( 'template-contact.php' );
$fixit_services_url = fixit_page_url( 'template-services.php' );
$fixit_products_url = fixit_page_url( 'template-products.php' );
$fixit_about_url    = fixit_page_url( 'template-about.php' );
$fixit_remote_url   = fixit_page_url( 'template-remote.php' );
$fixit_clients      = fixit_get_clients();
$fixit_phone        = fixit_get( 'fixit_phone' );
?>

<!-- ============================ HERO ============================ -->
<section class="hero">
	<div class="container hero__inner">

		<div>
			<span class="eyebrow"><?php fixit_icon( 'zap' ); ?><?php
				/* translators: %s: fəaliyyətə başlama ili */
				echo esc_html( sprintf( __( '%s-ci ildən etibarən', 'fixit' ), fixit_get( 'fixit_year_since' ) ) );
				?></span>

			<h1><?php echo wp_kses_post( fixit_get( 'fixit_hero_title' ) ); ?></h1>

			<p class="lead"><?php echo wp_kses_post( fixit_get( 'fixit_hero_text' ) ); ?></p>

			<div class="hero__cta">
				<a class="btn btn--primary" href="<?php echo esc_url( $fixit_contact_url ); ?>">
					<?php fixit_icon( 'send' ); ?><?php esc_html_e( 'Pulsuz konsultasiya', 'fixit' ); ?>
				</a>
				<a class="btn btn--light" href="<?php echo esc_url( $fixit_services_url ); ?>">
					<?php esc_html_e( 'Xidmətlərə bax', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
				</a>
			</div>

			<div class="hero__stats">
				<div>
					<b><?php echo esc_html( fixit_get( 'fixit_stat_clients' ) ); ?></b>
					<span><?php esc_html_e( 'korporativ müştəri', 'fixit' ); ?></span>
				</div>
				<div>
					<b><?php echo esc_html( fixit_get( 'fixit_stat_project' ) ); ?></b>
					<span><?php esc_html_e( 'tamamlanmış layihə', 'fixit' ); ?></span>
				</div>
				<div>
					<b><?php echo esc_html( fixit_get( 'fixit_stat_years' ) ); ?></b>
					<span><?php esc_html_e( 'il təcrübə', 'fixit' ); ?></span>
				</div>
			</div>
		</div>

		<!-- Sağ tərəf: məhsul slaydı (Remote, Sorğu Sistemi) və xidmətlər -->
		<?php
		$fixit_slide_posts = array();
		foreach ( fixit_get_products() as $fixit_sp ) {
			$fixit_slide_posts[ fixit_product_key( $fixit_sp ) ] = $fixit_sp;
		}
		$fixit_remote_post = isset( $fixit_slide_posts['remote'] ) ? $fixit_slide_posts['remote'] : null;
		$fixit_ticket_post = isset( $fixit_slide_posts['sorgu-sistemi'] ) ? $fixit_slide_posts['sorgu-sistemi'] : null;
		$fixit_remote_demo = $fixit_remote_post ? fixit_product_open_demo_url( $fixit_remote_post->ID ) : '';
		$fixit_ticket_demo = $fixit_ticket_post ? fixit_product_open_demo_url( $fixit_ticket_post->ID ) : '';
		$fixit_remote_shot = $fixit_remote_post ? fixit_product_screens( $fixit_remote_post ) : array();
		$fixit_ticket_shot = $fixit_ticket_post ? fixit_product_screens( $fixit_ticket_post ) : array();

		$fixit_slides = array();
		if ( $fixit_remote_post ) {
			$fixit_slides[] = 'remote';
		}
		if ( $fixit_ticket_post ) {
			$fixit_slides[] = 'ticket';
		}
		$fixit_slides[] = 'services';
		?>
		<div class="hero-slider reveal" data-hero-slider aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Məhsullarımız və xidmətlərimiz', 'fixit' ); ?>">
			<div class="hero-slider__track">
				<?php foreach ( $fixit_slides as $fixit_si => $fixit_slide ) : ?>
					<?php
					$fixit_on = 0 === $fixit_si;
					$fixit_at = sprintf( ' aria-roledescription="slide" aria-label="%s"%s', esc_attr( sprintf( '%d / %d', $fixit_si + 1, count( $fixit_slides ) ) ), $fixit_on ? '' : ' inert aria-hidden="true"' );
					?>

					<?php if ( 'remote' === $fixit_slide ) : ?>
						<article class="hero-card hero-slide<?php echo $fixit_on ? ' is-active' : ''; ?>"<?php echo $fixit_at; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yuxarıda escape olunub ?>>
							<div class="hero-card__head">
								<span class="dot" aria-hidden="true"></span>
								<strong>Fixit Remote</strong>
								<small><?php esc_html_e( 'Uzaqdan qoşulma', 'fixit' ); ?></small>
							</div>
							<?php if ( $fixit_remote_post ) : ?>
								<a class="hero-slide__shot hero-slide__shot--mock" href="<?php echo esc_url( get_permalink( $fixit_remote_post ) ); ?>" tabindex="-1" aria-hidden="true">
									<?php fixit_remote_dash_mock( 'slide' ); ?>
								</a>
							<?php elseif ( $fixit_remote_shot ) : ?>
								<a class="hero-slide__shot" href="<?php echo esc_url( get_permalink( $fixit_remote_post ) ); ?>" tabindex="-1" aria-hidden="true">
									<?php echo fixit_product_screen_img( $fixit_remote_shot[0], '(max-width: 1024px) 100vw, 520px' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<p class="hero-slide__text"><?php esc_html_e( 'Başqa kompüterə uzaqdan qoşulun: ekran, idarə, yazışma və fayl ötürmə.', 'fixit' ); ?></p>
							<div class="hero-slide__split">
								<div class="hero-slide__opt">
									<b><?php esc_html_e( 'Biznes üçün', 'fixit' ); ?></b>
									<span><?php esc_html_e( 'İcazələr və tam jurnal. Öz serverinizdə və ya bizim buludda.', 'fixit' ); ?></span>
									<?php if ( $fixit_remote_demo ) : ?>
										<a class="btn btn--primary btn--sm" href="<?php echo esc_url( fixit_demo_link( $fixit_remote_demo, 'home-slayd' ) ); ?>" target="_blank" rel="noopener">
											<?php fixit_icon( 'zap' ); ?><?php esc_html_e( 'Onlayn demo', 'fixit' ); ?>
										</a>
									<?php else : ?>
										<a class="btn btn--primary btn--sm" href="<?php echo esc_url( get_permalink( $fixit_remote_post ) ); ?>">
											<?php esc_html_e( 'Ətraflı', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
										</a>
									<?php endif; ?>
								</div>
								<div class="hero-slide__opt">
									<b><?php esc_html_e( 'Şəxsi istifadə', 'fixit' ); ?></b>
									<span><?php esc_html_e( 'Pulsuz, qeydiyyatsız, quraşdırma tələb etmir.', 'fixit' ); ?></span>
									<?php if ( FIXIT_REMOTE_WINDOWS_READY ) : ?>
										<a class="btn btn--light btn--sm" href="<?php echo esc_url( fixit_remote_download_link( 'home-slayd' ) ); ?>" rel="nofollow" data-remote-download>
											<?php fixit_icon( 'download' ); ?><?php esc_html_e( 'Pulsuz yüklə', 'fixit' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</article>

					<?php elseif ( 'ticket' === $fixit_slide ) : ?>
						<article class="hero-card hero-slide<?php echo $fixit_on ? ' is-active' : ''; ?>"<?php echo $fixit_at; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yuxarıda escape olunub ?>>
							<div class="hero-card__head">
								<span class="dot" aria-hidden="true"></span>
								<strong><?php echo esc_html( fixit_t_title( $fixit_ticket_post ) ); ?></strong>
								<small>Ticket + Task</small>
							</div>
							<?php if ( $fixit_ticket_shot ) : ?>
								<a class="hero-slide__shot" href="<?php echo esc_url( get_permalink( $fixit_ticket_post ) ); ?>" tabindex="-1" aria-hidden="true">
									<?php echo fixit_product_screen_img( $fixit_ticket_shot[0], '(max-width: 1024px) 100vw, 520px' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
							<p class="hero-slide__text"><?php esc_html_e( 'Müştəri sorğuları və komandanın daxili işləri bir platformada: e-poçt, Telegram, portal, SLA, vaxt uçotu və Android tətbiqi.', 'fixit' ); ?></p>
							<div class="hero-slide__cta">
								<?php if ( $fixit_ticket_demo ) : ?>
									<a class="btn btn--primary btn--sm" href="<?php echo esc_url( fixit_demo_link( $fixit_ticket_demo, 'home-slayd' ) ); ?>" target="_blank" rel="noopener">
										<?php fixit_icon( 'zap' ); ?><?php esc_html_e( 'Demonu sınayın', 'fixit' ); ?>
									</a>
								<?php endif; ?>
								<a class="btn btn--light btn--sm" href="<?php echo esc_url( get_permalink( $fixit_ticket_post ) ); ?>">
									<?php esc_html_e( 'Ətraflı', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
								</a>
							</div>
							<?php if ( $fixit_ticket_demo ) : ?>
								<p class="hero-slide__note"><?php esc_html_e( 'Qeydiyyatsız, bir kliklə: Admin, Agent, Menecer və ya Müştəri kimi.', 'fixit' ); ?></p>
							<?php endif; ?>
						</article>

					<?php else : ?>
						<div class="hero-card hero-slide<?php echo $fixit_on ? ' is-active' : ''; ?>"<?php echo $fixit_at; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yuxarıda escape olunub ?>>
							<div class="hero-card__head">
								<span class="dot" aria-hidden="true"></span>
								<strong><?php esc_html_e( 'Xidmət istiqamətlərimiz', 'fixit' ); ?></strong>
								<small><?php esc_html_e( 'aktiv', 'fixit' ); ?></small>
							</div>

							<ul class="hero-list">
								<?php
								$fixit_hero_items = array(
									array( 'network', __( 'Şəbəkə və təhlükəsizlik', 'fixit' ), __( 'VPN, firewall', 'fixit' ) ),
									array( 'globe', __( 'Veb saytlar', 'fixit' ), __( 'hazırlanma və dəstək', 'fixit' ) ),
									array( 'cloud', __( 'Bulud serverlər', 'fixit' ), __( 'yedəkli', 'fixit' ) ),
									array( 'phone', __( 'IP telefoniya', 'fixit' ), __( '3CX / Yeastar', 'fixit' ) ),
									array( 'support', __( 'İT dəstək', 'fixit' ), __( 'abunə', 'fixit' ) ),
								);
								foreach ( $fixit_hero_items as $fixit_item ) :
									?>
									<li>
										<span class="ico"><?php fixit_icon( $fixit_item[0] ); ?></span>
										<span><?php echo esc_html( $fixit_item[1] ); ?></span>
										<span class="tag"><?php echo esc_html( $fixit_item[2] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>

			<?php if ( count( $fixit_slides ) > 1 ) : ?>
				<div class="hero-slider__nav">
					<button type="button" class="hero-slider__arrow hero-slider__arrow--prev" data-slide-prev aria-label="<?php esc_attr_e( 'Əvvəlki', 'fixit' ); ?>"><?php fixit_icon( 'arrow-r' ); ?></button>
					<div class="hero-slider__dots">
						<?php foreach ( $fixit_slides as $fixit_si => $fixit_slide ) : ?>
							<button type="button" data-slide-to="<?php echo esc_attr( $fixit_si ); ?>" aria-current="<?php echo 0 === $fixit_si ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slaydın nömrəsi */ __( 'Slayd %d', 'fixit' ), $fixit_si + 1 ) ); ?>"></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="hero-slider__arrow" data-slide-next aria-label="<?php esc_attr_e( 'Növbəti', 'fixit' ); ?>"><?php fixit_icon( 'arrow-r' ); ?></button>
				</div>
			<?php endif; ?>
		</div>

	</div>
</section>

<!-- ==================== TƏRƏFDAŞ / TEXNOLOGİYA ==================== -->
<div class="marquee">
	<div class="marquee__label"><?php esc_html_e( 'İşlədiyimiz texnologiyalar və tərəfdaşlar', 'fixit' ); ?></div>
	<div class="marquee__track">
		<?php
		$fixit_brands = array( '3CX', 'Yeastar', 'Kerio', 'MikroTik', 'Ubiquiti', 'Microsoft 365', 'Dell', 'HP', 'Cisco', 'VMware' );
		// İki dəfə yazılır ki, lent fasiləsiz görünsün.
		for ( $fixit_i = 0; $fixit_i < 2; $fixit_i++ ) {
			foreach ( $fixit_brands as $fixit_brand ) {
				echo '<span>' . esc_html( $fixit_brand ) . '</span>';
			}
		}
		?>
	</div>
</div>

<!-- ============================ MÜŞTƏRİLƏR ============================ -->
<?php if ( $fixit_clients ) : ?>
	<section class="section section--tight">
		<div class="container">
			<div class="section-head section-head--center reveal">
				<span class="eyebrow"><?php fixit_icon( 'users' ); ?><?php esc_html_e( 'Bizə etibar edirlər', 'fixit' ); ?></span>
				<h2><?php esc_html_e( 'Bizimlə işləyən şirkətlər', 'fixit' ); ?></h2>
			</div>

		</div>

		<?php
		// Kəsilməz zolaq: siyahı iki dəfə yazılır, ikinci nüsxə ekran oxuyucudan gizlidir.
		// Az loqo olanda zolaq ekranı doldursun deyə siyahı təkrarlanır.
		$fixit_set = $fixit_clients;
		while ( count( $fixit_set ) < 10 ) {
			$fixit_set = array_merge( $fixit_set, $fixit_clients );
		}
		?>
		<div class="clients-marquee" style="--clients-time:<?php echo esc_attr( count( $fixit_set ) * 4 ); ?>s">
			<div class="clients-marquee__track">
				<?php foreach ( array( false, true ) as $fixit_clone ) : ?>
					<ul class="clients-marquee__list"<?php echo $fixit_clone ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $fixit_set as $fixit_i => $fixit_client ) : ?>
							<?php $fixit_logo = fixit_client_logo( $fixit_client ); ?>
							<li class="clients__item"<?php echo ( $fixit_clone || $fixit_i >= count( $fixit_clients ) ) ? ' aria-hidden="true"' : ''; ?> title="<?php echo esc_attr( $fixit_client->post_title ); ?>">
								<?php
								$fixit_client_site = fixit_client_url( $fixit_client );
								$fixit_client_in   = $fixit_logo ? wp_kses_post( $fixit_logo ) : '<span>' . esc_html( fixit_t_title( $fixit_client ) ) . '</span>';
								?>
								<?php if ( $fixit_client_site ) : ?>
									<a href="<?php echo esc_url( $fixit_client_site ); ?>" target="_blank" rel="noopener nofollow"<?php echo ( $fixit_clone || $fixit_i >= count( $fixit_clients ) ) ? ' tabindex="-1"' : ''; ?>><?php echo $fixit_client_in; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yuxarıda təmizlənib ?></a>
								<?php else : ?>
									<?php echo $fixit_client_in; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- yuxarıda təmizlənib ?>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- ============================ XİDMƏTLƏR ============================ -->
<section class="section">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="eyebrow"><?php esc_html_e( 'Xidmətlərimiz', 'fixit' ); ?></span>
			<h2><?php esc_html_e( 'Bir tərəfdaş — ', 'fixit' ); ?><span class="grad-text"><?php esc_html_e( 'bütün İKT ehtiyaclarınız', 'fixit' ); ?></span></h2>
			<p><?php esc_html_e( 'Kiçik və böyük şirkətlər üçün müasir informasiya-kommunikasiya texnologiyaları xidmətləri təqdim edirik.', 'fixit' ); ?></p>
		</div>

		<div class="grid grid--3">
			<?php foreach ( $fixit_services as $fixit_svc ) : ?>
				<?php
				$fixit_icon_key = get_post_meta( $fixit_svc->ID, '_fixit_icon', true );
				$fixit_short    = fixit_t_short( $fixit_svc );
				if ( ! $fixit_short ) {
					$fixit_short = wp_trim_words( $fixit_svc->post_content, 22 );
				}
				?>
				<a class="card reveal" href="<?php echo esc_url( get_permalink( $fixit_svc ) ); ?>">
					<span class="card__icon"><?php fixit_icon( $fixit_icon_key ? $fixit_icon_key : 'shield' ); ?></span>
					<h3><?php echo esc_html( fixit_t_title( $fixit_svc ) ); ?></h3>
					<p><?php echo esc_html( $fixit_short ); ?></p>
					<span class="card__link"><?php esc_html_e( 'Ətraflı', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ============================ MƏHSULLAR ============================ -->
<?php if ( $fixit_products ) : ?>
	<section class="section section--dark">
		<div class="container">
			<div class="section-head section-head--center reveal">
				<span class="eyebrow"><?php fixit_icon( 'zap' ); ?><?php esc_html_e( 'Öz məhsullarımız', 'fixit' ); ?></span>
				<h2><?php esc_html_e( 'Komandamızın hazırladığı', 'fixit' ); ?> <span style="background:linear-gradient(100deg,#6fd0ff,#7bf7d8);-webkit-background-clip:text;background-clip:text;color:transparent"><?php esc_html_e( 'proqram təminatı', 'fixit' ); ?></span></h2>
				<p><?php esc_html_e( 'Öz serverinizdə və ya bizim buludda işləyir, interfeysi Azərbaycan dilindədir və şirkətinizin iş axınına uyğunlaşdırıla bilir.', 'fixit' ); ?></p>
			</div>

			<?php
			/*
			 * Birinci məhsul (sıra 1) flaqmandır: geniş blok, ekran görüntüsü və
			 * birbaşa "Canlı demo" düyməsi. Kartın özü link olduğu üçün içinə
			 * ikinci link (demo) qoymaq olmur - ona görə ayrıca blokdur.
			 */
			$fixit_flag        = array_shift( $fixit_products );
			$fixit_flag_detail = fixit_product_detail( $fixit_flag );
			$fixit_flag_demo   = fixit_product_open_demo_url( $fixit_flag->ID );
			$fixit_flag_short  = fixit_t_short( $fixit_flag );
			$fixit_flag_shots  = fixit_product_screens( $fixit_flag );
			$fixit_flag_mods   = ! empty( $fixit_flag_detail['modules']['items'] ) ? $fixit_flag_detail['modules']['items'] : array();
			?>
			<article class="prod-feature reveal">
				<div class="prod-feature__text">
					<span class="badge"><?php fixit_icon( 'award' ); ?><?php esc_html_e( 'Flaqman məhsul', 'fixit' ); ?></span>
					<h3><a href="<?php echo esc_url( get_permalink( $fixit_flag ) ); ?>"><?php echo esc_html( fixit_t_title( $fixit_flag ) ); ?></a></h3>
					<?php if ( ! empty( $fixit_flag_detail['tagline'] ) ) : ?>
						<p class="prod-feature__tagline"><?php echo esc_html( $fixit_flag_detail['tagline'] ); ?></p>
					<?php endif; ?>
					<?php if ( $fixit_flag_short ) : ?>
						<p><?php echo esc_html( $fixit_flag_short ); ?></p>
					<?php endif; ?>

					<?php if ( $fixit_flag_mods ) : ?>
						<div class="prod-feature__mods">
							<?php foreach ( $fixit_flag_mods as $fixit_fm ) : ?>
								<div>
									<span class="card__icon"><?php fixit_icon( $fixit_fm['icon'] ); ?></span>
									<span>
										<strong><?php echo esc_html( $fixit_fm['name'] ); ?></strong>
										<small><?php echo esc_html( $fixit_fm['label'] ); ?></small>
									</span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="prod-feature__cta">
						<?php if ( $fixit_flag_demo ) : ?>
							<a class="btn btn--primary" href="<?php echo esc_url( fixit_demo_link( $fixit_flag_demo, 'home' ) ); ?>" target="_blank" rel="noopener">
								<?php fixit_icon( 'zap' ); ?><?php esc_html_e( 'Canlı demo', 'fixit' ); ?><?php fixit_icon( 'external' ); ?>
							</a>
						<?php endif; ?>
						<a class="btn btn--light" href="<?php echo esc_url( get_permalink( $fixit_flag ) ); ?>">
							<?php esc_html_e( 'Ətraflı', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
						</a>
					</div>
					<?php if ( $fixit_flag_demo ) : ?>
						<p class="prod-feature__note"><?php esc_html_e( 'Qeydiyyatsız: Admin, Agent, Menecer və ya Müştəri kimi bir kliklə daxil olun.', 'fixit' ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $fixit_flag_shots ) : ?>
					<a class="shot shot--hero prod-feature__shot" href="<?php echo esc_url( get_permalink( $fixit_flag ) ); ?>" tabindex="-1" aria-hidden="true">
						<span class="shot__bar"><i></i><i></i><i></i></span>
						<?php echo fixit_product_screen_img( $fixit_flag_shots[0], '(max-width: 900px) 100vw, 640px' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</article>

			<?php if ( $fixit_products ) : ?>
			<div class="grid <?php echo esc_attr( fixit_product_grid_class( count( $fixit_products ) ) ); ?>">
				<?php foreach ( $fixit_products as $fixit_prod ) : ?>
					<?php
					$fixit_p_icon  = get_post_meta( $fixit_prod->ID, '_fixit_icon', true );
					$fixit_p_short = fixit_t_short( $fixit_prod );
					$fixit_p_feat  = array_slice( fixit_t_features( $fixit_prod ), 0, 3 );

					if ( ! $fixit_p_short ) {
						$fixit_p_short = wp_trim_words( $fixit_prod->post_content, 26 );
					}
					?>
					<a class="card reveal" href="<?php echo esc_url( get_permalink( $fixit_prod ) ); ?>">
						<span class="badge"><?php fixit_icon( 'award' ); ?><?php esc_html_e( 'FIXIT məhsulu', 'fixit' ); ?></span>
						<span class="card__icon"><?php fixit_icon( $fixit_p_icon ? $fixit_p_icon : 'server' ); ?></span>
						<h3><?php echo esc_html( fixit_t_title( $fixit_prod ) ); ?></h3>
						<p><?php echo esc_html( $fixit_p_short ); ?></p>

						<?php if ( $fixit_p_feat ) : ?>
							<ul class="bullets" style="margin-top:16px">
								<?php foreach ( $fixit_p_feat as $fixit_pf ) : ?>
									<li><?php fixit_icon( 'check-c' ); ?><span><?php echo esc_html( $fixit_pf ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<span class="card__link"><?php esc_html_e( 'Ətraflı və demo', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<div style="text-align:center;margin-top:34px">
				<a class="btn btn--white" href="<?php echo esc_url( $fixit_products_url ); ?>">
					<?php esc_html_e( 'Məhsullar və satış şərtləri', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
				</a>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- ============================ UZAQDAN DƏSTƏK ============================ -->
<section class="section">
	<div class="container">
		<div class="demo-box reveal">
			<div class="demo-box__text">
				<span class="eyebrow"><?php fixit_icon( 'zap' ); ?><?php esc_html_e( 'Pulsuz proqram', 'fixit' ); ?></span>
				<h2><?php esc_html_e( 'Uzaqdan qoşulma', 'fixit' ); ?> — <span class="grad-text"><?php esc_html_e( 'fərdi istifadə üçün pulsuz', 'fixit' ); ?></span></h2>
				<p><?php esc_html_e( 'Olduğunuz yerdən başqa kompüterə qoşulun: yaxınınıza kömək edin, evdə qalan maşınınıza çıxın, iş yoldaşınızla eyni ekrana baxın. Qeydiyyat yoxdur, ödəniş yoxdur — qoşulmağa isə hər dəfə qarşı tərəf icazə verir.', 'fixit' ); ?></p>

				<div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:22px;align-items:center">
					<?php if ( FIXIT_REMOTE_WINDOWS_READY ) : ?>
						<a class="btn btn--primary" href="<?php echo esc_url( fixit_remote_download_link( 'home' ) ); ?>" rel="nofollow" data-remote-download>
							<?php fixit_icon( 'download' ); ?><?php esc_html_e( 'Pulsuz yüklə', 'fixit' ); ?>
						</a>
					<?php else : ?>
						<span class="chip"><?php fixit_icon( 'clock' ); ?><?php esc_html_e( 'Tezliklə', 'fixit' ); ?></span>
					<?php endif; ?>

					<?php if ( $fixit_remote_url ) : ?>
						<a class="btn btn--ghost" href="<?php echo esc_url( $fixit_remote_url ); ?>">
							<?php esc_html_e( 'Necə işləyir', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<ol class="demo-steps">
				<li><?php esc_html_e( 'Hər iki tərəf proqramı yükləyir', 'fixit' ); ?></li>
				<li><?php esc_html_e( 'Qarşı tərəfin nömrəsini yazırsınız', 'fixit' ); ?></li>
				<li><?php esc_html_e( 'O, icazə verir — ekran açılır', 'fixit' ); ?></li>
			</ol>
		</div>
	</div>
</section>

<!-- ============================ NİYƏ BİZ ============================ -->
<section class="section section--soft">
	<div class="container split">

		<div class="reveal">
			<span class="eyebrow"><?php esc_html_e( 'Niyə FIXIT?', 'fixit' ); ?></span>
			<h2 style="font-size:clamp(1.75rem,3.4vw,2.5rem);margin:16px 0 14px">
				<?php esc_html_e( 'Texnologiyanı sizin üçün', 'fixit' ); ?> <span class="grad-text"><?php esc_html_e( 'sadə və dayanıqlı', 'fixit' ); ?></span> <?php esc_html_e( 'edirik', 'fixit' ); ?>
			</h2>
			<p style="color:var(--text-soft)">
				<?php esc_html_e( 'Beynəlxalq sertifikatlı mühəndislərdən ibarət komandamız problemi yaranmamışdan qabaq görməyə çalışır. Bizim üçün əsas göstərici — sizin sisteminizin fasiləsiz işləməsidir.', 'fixit' ); ?>
			</p>

			<ul class="feature-list">
				<?php
				$fixit_reasons = array(
					array( __( 'Sertifikatlı mühəndis komandası', 'fixit' ), __( 'Hər istiqamət üzrə ixtisaslaşmış, təcrübəli mütəxəssislər.', 'fixit' ) ),
					array( __( 'Operativ reaksiya', 'fixit' ), __( 'Uzaqdan dəstək dəqiqələr içində, yerində dəstək razılaşdırılmış müddətdə.', 'fixit' ) ),
					array( __( 'Şəffaf qiymət', 'fixit' ), __( 'İş başlamazdan əvvəl dəqiq smeta təqdim olunur, sonradan gözlənilməz ödəniş çıxmır.', 'fixit' ) ),
					array( __( 'Vahid məsuliyyət', 'fixit' ), __( 'Kompüter, server, mail, telefoniya — hamısı bir komandanın nəzarətində.', 'fixit' ) ),
				);
				foreach ( $fixit_reasons as $fixit_reason ) :
					?>
					<li>
						<span class="tick"><?php fixit_icon( 'check' ); ?></span>
						<div>
							<h3><?php echo esc_html( $fixit_reason[0] ); ?></h3>
							<p><?php echo esc_html( $fixit_reason[1] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>

			<div style="margin-top:30px">
				<a class="btn btn--primary" href="<?php echo esc_url( $fixit_about_url ); ?>">
					<?php esc_html_e( 'Haqqımızda ətraflı', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
				</a>
			</div>
		</div>

		<div class="stat-grid reveal">
			<div class="stat">
				<b><?php echo esc_html( fixit_get( 'fixit_stat_clients' ) ); ?></b>
				<span><?php esc_html_e( 'əməkdaşlıq etdiyimiz şirkət', 'fixit' ); ?></span>
			</div>
			<div class="stat">
				<b><?php echo esc_html( fixit_get( 'fixit_stat_project' ) ); ?></b>
				<span><?php esc_html_e( 'uğurla tamamlanmış layihə', 'fixit' ); ?></span>
			</div>
			<div class="stat">
				<b><?php echo esc_html( fixit_get( 'fixit_stat_years' ) ); ?></b>
				<span><?php esc_html_e( 'il sahə təcrübəsi', 'fixit' ); ?></span>
			</div>
			<div class="stat">
				<b><?php echo esc_html( fixit_get( 'fixit_stat_support' ) ); ?></b>
				<span><?php esc_html_e( 'iş günləri, dəstək saatları', 'fixit' ); ?></span>
			</div>
		</div>

	</div>
</section>

<!-- ============================ İŞ PROSESİ ============================ -->
<section class="section">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="eyebrow"><?php esc_html_e( 'İş prosesi', 'fixit' ); ?></span>
			<h2><?php esc_html_e( 'Necə işləyirik?', 'fixit' ); ?></h2>
			<p><?php esc_html_e( 'İlk müraciətdən daimi dəstəyə qədər — sadə və şəffaf dörd addım.', 'fixit' ); ?></p>
		</div>

		<div class="steps">
			<?php
			$fixit_steps = array(
				array( __( 'Müraciət', 'fixit' ), __( 'Zəng, mesaj və ya formu doldurursunuz. Ehtiyacınızı dinləyirik.', 'fixit' ) ),
				array( __( 'Analiz', 'fixit' ), __( 'Mövcud infrastruktur pulsuz yoxlanılır, problemlər müəyyən edilir.', 'fixit' ) ),
				array( __( 'Həll', 'fixit' ), __( 'Uyğun texniki həll və dəqiq smeta təqdim olunur, iş icra edilir.', 'fixit' ) ),
				array( __( 'Dəstək', 'fixit' ), __( 'Quraşdırmadan sonra da yanınızdayıq: monitorinq və müntəzəm baxış.', 'fixit' ) ),
			);
			$fixit_n     = 0;
			foreach ( $fixit_steps as $fixit_step ) :
				++$fixit_n;
				?>
				<div class="step reveal">
					<div class="step__num"><?php echo esc_html( sprintf( '%02d', $fixit_n ) ); ?></div>
					<h3><?php echo esc_html( $fixit_step[0] ); ?></h3>
					<p><?php echo esc_html( $fixit_step[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ============================ RƏYLƏR ============================ -->
<?php if ( $fixit_reviews ) : ?>
	<section class="section section--soft">
		<div class="container">
			<div class="section-head section-head--center reveal">
				<span class="eyebrow"><?php esc_html_e( 'Müştəri rəyləri', 'fixit' ); ?></span>
				<h2><?php esc_html_e( 'Bizə etibar edənlər', 'fixit' ); ?></h2>
			</div>

			<div class="grid <?php echo count( $fixit_reviews ) > 2 ? 'grid--3' : 'grid--2'; ?>">
				<?php foreach ( $fixit_reviews as $fixit_rev ) : ?>
					<?php
					$fixit_rev_author = get_post_meta( $fixit_rev->ID, '_fixit_author', true );
					$fixit_rev_city   = get_post_meta( $fixit_rev->ID, '_fixit_city', true );
					$fixit_rev_rating = (int) get_post_meta( $fixit_rev->ID, '_fixit_rating', true );
					$fixit_rev_author = $fixit_rev_author ? $fixit_rev_author : $fixit_rev->post_title;
					?>
					<div class="quote reveal">
						<?php echo fixit_stars( $fixit_rev_rating ? $fixit_rev_rating : 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<p>“<?php echo esc_html( wp_strip_all_tags( fixit_t_content( $fixit_rev ) ) ); ?>”</p>
						<div class="quote__who">
							<span class="avatar"><?php echo esc_html( mb_substr( $fixit_rev_author, 0, 1 ) ); ?></span>
							<span>
								<strong><?php echo esc_html( $fixit_rev_author ); ?></strong>
								<span><?php echo esc_html( fixit_translate_title( $fixit_rev_city ) ); ?></span>
							</span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- ============================ FAQ ============================ -->
<section class="section">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="eyebrow"><?php esc_html_e( 'Tez-tez verilən suallar', 'fixit' ); ?></span>
			<h2><?php esc_html_e( 'Ağlınıza gələn suallar', 'fixit' ); ?></h2>
		</div>

		<?php fixit_render_faq( fixit_faq_home() ); ?>
	</div>
</section>

<!-- ============================ CTA ============================ -->
<?php // id="contact": demo.fixit.az-dakı "Tam versiya" linki fixit.az/#elaqe ünvanına gəlir, main.js köhnə lövbəri #contact-a çevirir. ?>
<section class="section section--flush-top" id="contact">
	<div class="container">
		<div class="cta reveal">
			<div>
				<h2><?php esc_html_e( 'İnfrastrukturunuzu pulsuz yoxlayaq', 'fixit' ); ?></h2>
				<p><?php esc_html_e( 'Bir zəng və ya mesaj kifayətdir. Mütəxəssisimiz ehtiyacınızı dinləyib uyğun həlli təklif edəcək.', 'fixit' ); ?></p>
			</div>
			<div class="cta__actions">
				<a class="btn btn--white" href="tel:<?php echo esc_attr( fixit_tel( $fixit_phone ) ); ?>">
					<?php fixit_icon( 'phone' ); ?><?php echo esc_html( $fixit_phone ); ?>
				</a>
				<a class="btn btn--light" href="<?php echo esc_url( $fixit_contact_url ); ?>">
					<?php esc_html_e( 'Müraciət göndər', 'fixit' ); ?><?php fixit_icon( 'arrow-r' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
