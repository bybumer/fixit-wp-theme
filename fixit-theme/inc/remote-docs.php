<?php
/**
 * Fixit Remote sənədləri: məxfilik siyasəti, lisenziya müqaviləsi, istifadəçi təlimatı.
 *
 * Mətnlər Fixit-Remote reposundakı Markdown fayllarından tools/remote-docs.py ilə
 * HTML parçalarına çevrilir (inc/remote-docs/<sənəd>-<dil>.html, başlıqlar meta.php).
 * Hər dil öz faylını göstərir, .po tərcüməsinə ehtiyac yoxdur.
 *
 * Proqram bu ünvanları açır (Fixit Remote ☰ menyusu, Kömək, Ayarlar):
 *   /fixit-remote-user-guide/, /fixit-remote-privacy/, /fixit-remote-license/
 *   (+ /en/ və /ru/ önşəkilçisi).
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sənədin başlığı, girişi və mündəricatı (meta.php).
 */
function fixit_remote_doc_meta( $key ) {
	static $meta = null;
	if ( null === $meta ) {
		$file = get_template_directory() . '/inc/remote-docs/meta.php';
		$meta = file_exists( $file ) ? include $file : array();
	}
	$lang = fixit_lang();
	if ( isset( $meta[ $key . '-' . $lang ] ) ) {
		return $meta[ $key . '-' . $lang ];
	}
	return isset( $meta[ $key . '-az' ] ) ? $meta[ $key . '-az' ] : array( 'title' => '', 'lead' => '', 'toc' => array() );
}

/**
 * Sənədin HTML mətni (öz faylımızdan, istifadəçi daxil etmir).
 */
function fixit_remote_doc_html( $key ) {
	$lang = fixit_lang();
	$dir  = get_template_directory() . '/inc/remote-docs/';
	$file = $dir . $key . '-' . $lang . '.html';
	if ( ! file_exists( $file ) ) {
		$file = $dir . $key . '-az.html';
	}
	if ( ! file_exists( $file ) ) {
		return '';
	}
	$html = (string) file_get_contents( $file );
	$img  = esc_url( get_template_directory_uri() . '/assets/img/remote-guide' );
	$ver  = rawurlencode( wp_get_theme( get_template() )->get( 'Version' ) );
	$html = preg_replace( '#\{\{IMG\}\}/([a-z]{2})/([\w.-]+)\.webp#', $img . '/$1/$2.webp?v=' . $ver, $html );

	// Saytın öz dilindəki keçidlər: sənədlər bir-birinə istinad edəndə.
	return $html;
}

/**
 * Sənəd səhifəsi: başlıq, naviqasiya, mündəricat və mətn.
 *
 * @param string $key  privacy | license | guide
 * @param string $icon fixit_icon adı
 */
function fixit_remote_doc_page( $key, $icon ) {
	$meta       = fixit_remote_doc_meta( $key );
	$remote_url = fixit_page_url( 'template-remote.php' );
	$labels     = array(
		'privacy' => __( 'Məxfilik siyasəti', 'fixit' ),
		'license' => __( 'Lisenziya müqaviləsi', 'fixit' ),
		'guide'   => __( 'İstifadəçi təlimatı', 'fixit' ),
	);
	$others     = array(
		'guide'   => 'template-remote-user-guide.php',
		'privacy' => 'template-remote-privacy.php',
		'license' => 'template-remote-eula.php',
	);
	?>
	<section class="page-hero">
		<div class="container">
			<span class="eyebrow"><?php fixit_icon( $icon ); ?>Fixit Remote</span>
			<h1><?php echo esc_html( $meta['title'] ); ?></h1>
			<?php if ( ! empty( $meta['lead'] ) ) : ?>
				<p><?php echo wp_kses( $meta['lead'], array( 'strong' => array(), 'a' => array( 'href' => array() ) ) ); ?></p>
			<?php endif; ?>

			<nav class="crumbs" aria-label="<?php esc_attr_e( 'Naviqasiya', 'fixit' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ana səhifə', 'fixit' ); ?></a>
				<span>/</span>
				<?php if ( $remote_url ) : ?>
					<a href="<?php echo esc_url( $remote_url ); ?>"><?php esc_html_e( 'Uzaqdan qoşulma', 'fixit' ); ?></a>
					<span>/</span>
				<?php endif; ?>
				<span><?php echo esc_html( $labels[ $key ] ); ?></span>
			</nav>
		</div>
	</section>

	<section class="section">
		<div class="container doc-layout">
			<aside class="doc-side">
				<?php if ( ! empty( $meta['toc'] ) ) : ?>
					<nav class="doc-toc" aria-label="<?php esc_attr_e( 'Mündəricat', 'fixit' ); ?>">
						<strong><?php esc_html_e( 'Mündəricat', 'fixit' ); ?></strong>
						<ol>
							<?php foreach ( $meta['toc'] as $item ) : ?>
								<li><a href="#<?php echo esc_attr( $item[0] ); ?>"><?php echo esc_html( preg_replace( '/^\d+\.\s*/', '', $item[1] ) ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
				<div class="doc-links">
					<?php foreach ( $others as $other => $template ) : ?>
						<?php
						if ( $other === $key ) {
							continue;
						}
						$url = fixit_page_url( $template );
						if ( ! $url ) {
							continue;
						}
						?>
						<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $labels[ $other ] ); ?></a>
					<?php endforeach; ?>
					<a class="doc-wa" href="https://wa.me/994102252090" target="_blank" rel="noopener"><?php fixit_icon( 'whatsapp' ); ?><?php esc_html_e( 'WhatsApp dəstək', 'fixit' ); ?></a>
				</div>
			</aside>
			<article class="policy doc-body">
				<?php
				// tools/remote-docs.py yaradır; ziyarətçi məzmunu deyil.
				echo fixit_remote_doc_html( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</article>
		</div>
	</section>
	<?php
}
