<?php
/**
 * İlk aktivləşdirmədə səhifələri, menyunu, xidmətləri və rəyləri yaradır.
 *
 * Yalnız bir dəfə işləyir. Təkrar işlətmək üçün:
 * Görünüş → temanı deaktiv/aktiv etmək kifayət etmir —
 * `fixit_demo_installed` opsiyasını silmək lazımdır.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Başlanğıc mətnlərin revizyası.
 * Mətni dəyişəndə bu rəqəmi artırın — toxunulmamış məzmun yenilənir.
 */
define( 'FIXIT_SEED_REV', 12 );

/**
 * İşlədiyimiz şirkətlər: hər saytda bir dəfə yoxlanılır (fixit_clients_rev).
 *
 * İlk quraşdırma müştəri sətirlərini loqolar temaya əlavə olunmazdan əvvəl
 * yaratmış ola bilər. Burada hər şirkət adına və ya loqo faylına görə
 * axtarılır: varsa loqo faylı yenilənir və dərc olunur, yoxdursa yaradılır.
 * Admin özü «Seçilmiş şəkil» qoyubsa, o yenə üstündür.
 */
function fixit_sync_clients() {
	if ( (int) get_option( 'fixit_clients_rev' ) >= 2 ) {
		return;
	}
	update_option( 'fixit_clients_rev', 2, false );

	$clients = array(
		array( 'booo.az', 'booo.png', array( 'booo.png' ) ),
		array( 'BSC', 'bsc.png', array( 'bsc.svg', 'bsc.png' ) ),
		array( 'SOBSAN', 'sobsan.png', array( 'sobsan.png' ) ),
		array( 'DOST Lombard', 'dost-lombard.png', array( 'dost-lombard.png' ) ),
		array( 'FRM Software', 'frm-software.png', array( 'frm-software.png' ) ),
		array( 'LADY SHARM', 'lady-sharm.png', array( 'lady-sharm.png' ) ),
		array( 'Maxofset', 'maxofset.png', array( 'maxofest.svg', 'maxofset.png' ), array( 'maxofest' ) ),
	);

	$existing = get_posts(
		array(
			'post_type'      => 'fixit_client',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
		)
	);
	$norm     = function ( $s ) {
		return preg_replace( '/[^a-z0-9]/', '', strtolower( remove_accents( (string) $s ) ) );
	};

	$order = 0;
	foreach ( $clients as $c ) {
		++$order;
		$names = array_merge( array( $norm( $c[0] ) ), isset( $c[3] ) ? $c[3] : array() );
		$found = null;
		foreach ( $existing as $post ) {
			$file = (string) get_post_meta( $post->ID, '_fixit_logo_file', true );
			if ( ! in_array( $file, $c[2], true ) && ! in_array( $norm( $post->post_title ), $names, true ) ) {
				continue;
			}
			if ( $found ) {
				// Eyni şirkət ikinci dəfə: saytda iki loqo görünməsin (zibil qutusundan bərpa olunur).
				wp_trash_post( $post->ID );
				continue;
			}
			$found = $post;
		}

		if ( $found ) {
			wp_update_post(
				array(
					'ID'          => $found->ID,
					'post_title'  => $c[0],
					'post_status' => 'publish',
				)
			);
			update_post_meta( $found->ID, '_fixit_logo_file', $c[1] );
			continue;
		}

		$id = wp_insert_post(
			array(
				'post_type'   => 'fixit_client',
				'post_status' => 'publish',
				'post_title'  => $c[0],
				'menu_order'  => $order,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fixit_logo_file', $c[1] );
		}
	}

	do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- LiteSpeed Cache-in öz hook-u
}

/**
 * Quraşdırmanı icra edir.
 *
 * Bütün yaradıcı funksiyalar təkrar-təhlükəsizdir: mövcud olanı ikinci dəfə
 * yaratmır. Ona görə bu funksiyanı istənilən vaxt yenidən çağırmaq olar.
 */
function fixit_run_setup() {
	fixit_create_pages();
	fixit_create_services();
	fixit_create_products();
	fixit_retire_products();
	fixit_refresh_seeded_products();
	fixit_fix_encoded_slugs();
	fixit_apply_seed_translations();
	fixit_create_reviews();
	fixit_create_clients();
	fixit_sync_clients();
	fixit_create_menu();
	fixit_trash_sample_post();
	fixit_migrate_support_stat();
	fixit_drop_stats_options();
	fixit_drop_video_service();
	fixit_add_web_service();
	fixit_swap_computer_service();

	flush_rewrite_rules();
	update_option( 'fixit_demo_installed', FIXIT_VERSION );
	update_option( 'fixit_seed_rev', FIXIT_SEED_REV );

	// Tema yenilənib: səhifə keşi köhnə mətni 7 günə qədər göstərməsin.
	do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- LiteSpeed Cache-in öz hook-u
}

/**
 * «Kompüter Servisi» saytdan çıxır, yerinə «Şəbəkə və Təhlükəsizlik» (1.19.0).
 * Köhnə xidmət və kompüter təmiri haqqında nümunə rəy zibil qutusuna
 * köçürülür (30 gün bərpa olunur). Bir dəfə işləyir.
 */
function fixit_swap_computer_service() {
	if ( ! add_option( 'fixit_computer_service_swapped', 1, '', false ) ) {
		return;
	}

	$old = get_posts(
		array(
			'name'        => 'komputer-servisi',
			'post_type'   => 'fixit_service',
			'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);
	foreach ( $old as $id ) {
		wp_trash_post( $id );
	}

	foreach ( fixit_get_reviews( 50 ) as $rev ) {
		if ( false !== mb_stripos( $rev->post_content, 'təmiri' ) ) {
			wp_trash_post( $rev->ID );
		}
	}

	$found = get_posts(
		array(
			'name'        => 'sebeke-ve-tehlukesizlik',
			'post_type'   => 'fixit_service',
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( ! $found ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'fixit_service',
				'post_status'  => 'publish',
				'post_title'   => 'Şəbəkə və Təhlükəsizlik',
				'post_name'    => 'sebeke-ve-tehlukesizlik',
				'post_content' => 'Şirkətinizin şəbəkəsini ehtiyacınıza uyğun qururuq: internet xətti, router və firewall, Wi-Fi və serverlərə giriş bir plan üzrə ayarlanır. Uzaqdan işləyən əməkdaşlar və filiallar ofisə təhlükəsiz VPN ilə qoşulur, qonaqların Wi-Fi şəbəkəsi işçilərinkindən ayrılır. Sonra şəbəkənin işini izləyir, yeniləmələri və yoxlamaları vaxtında edirik.',
				'post_excerpt' => 'Ofis şəbəkəsini qururuq və qoruyuruq: internet, Wi-Fi, firewall və uzaqdan işləyənlər üçün təhlükəsiz giriş (VPN). Şəbəkənin vəziyyətini daim izləyirik.',
				'menu_order'   => 1,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fixit_icon', 'network' );
			update_post_meta( $id, '_fixit_short', 'Ofis şəbəkəsini qururuq və qoruyuruq: internet, Wi-Fi, firewall və uzaqdan işləyənlər üçün təhlükəsiz giriş (VPN). Şəbəkənin vəziyyətini daim izləyirik.' );
			update_post_meta( $id, '_fixit_features', "Ofis şəbəkəsinin layihələndirilməsi və qurulması\nFirewall və giriş qaydalarının ayarlanması\nUzaqdan işləyənlər və filiallar üçün VPN\nQonaq və işçi Wi-Fi şəbəkələrinin ayrılması\nŞəbəkənin monitorinqi və müntəzəm yoxlanması" );
			update_post_meta( $id, '_fixit_chips', 'Firewall, VPN, Wi-Fi, MikroTik, Monitorinq' );
		}
	}

	$hero = trim( (string) get_theme_mod( 'fixit_hero_text', '' ) );
	if ( 'Kompüter servisi, veb saytlar, bulud serverlər, korporativ mail və IP telefoniya: bütün texnoloji ehtiyaclarınız üçün vahid tərəfdaş.' === $hero ) {
		set_theme_mod( 'fixit_hero_text', fixit_default( 'fixit_hero_text' ) );
	}

	do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
}

/**
 * Video müşahidənin yerinə «Veb Saytların Hazırlanması» xidməti (1.18.9).
 * Bir dəfə işləyir: admin sonra silsə, yenidən yaradılmır.
 */
function fixit_add_web_service() {
	if ( ! add_option( 'fixit_web_service_added', 1, '', false ) ) {
		return;
	}

	$found = get_posts(
		array(
			'name'        => 'veb-saytlarin-hazirlanmasi',
			'post_type'   => 'fixit_service',
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( ! $found ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'fixit_service',
				'post_status'  => 'publish',
				'post_title'   => 'Veb Saytların Hazırlanması',
				'post_name'    => 'veb-saytlarin-hazirlanmasi',
				'post_content' => 'Şirkətinizin fəaliyyətinə uyğun veb sayt hazırlayırıq: əvvəlcə nə göstərmək istədiyinizi öyrənirik, sonra quruluşu, dizaynı və mətnləri sizinlə razılaşdırırıq. Sayt telefonda və kompüterdə eyni rahatlıqla açılır, axtarış sistemlərinə hazır olur və bir neçə dildə işləyə bilir. İşə saldıqdan sonra domen, hostinq, təhlükəsizlik və yeniləmələrlə bağlı işləri də üzərimizə götürürük.',
				'post_excerpt' => 'Şirkətiniz üçün müasir, sürətli və telefonda rahat görünən veb saytlar hazırlayırıq. Saytı işə salırıq və sonra da texniki dəstəyini veririk.',
				'menu_order'   => 2,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fixit_icon', 'globe' );
			update_post_meta( $id, '_fixit_short', 'Şirkətiniz üçün müasir, sürətli və telefonda rahat görünən veb saytlar hazırlayırıq. Saytı işə salırıq və sonra da texniki dəstəyini veririk.' );
			update_post_meta( $id, '_fixit_features', "Korporativ və təqdimat saytlarının hazırlanması\nAzərbaycan, ingilis və rus dillərində məzmun\nTelefon, planşet və kompüterdə düzgün görünüş\nAxtarış sistemləri üçün hazırlıq (SEO)\nDomen, hostinq, SSL və müntəzəm yeniləmələr" );
			update_post_meta( $id, '_fixit_chips', 'Korporativ sayt, Çoxdilli sayt, SEO, Domen və hostinq, Texniki dəstək' );
		}
	}

	// Hero mətni standartdırsa (köhnə və ya 1.18.8), yenisi yazılır.
	$hero = trim( (string) get_theme_mod( 'fixit_hero_text', '' ) );
	$olds = array(
		'Kompüter servisi, video müşahidə, bulud serverlər, korporativ mail və IP telefoniya — bütün texnoloji ehtiyaclarınız üçün vahid tərəfdaş.',
		'Kompüter servisi, bulud serverlər, korporativ mail və IP telefoniya — bütün texnoloji ehtiyaclarınız üçün vahid tərəfdaş.',
	);
	if ( in_array( $hero, $olds, true ) ) {
		set_theme_mod( 'fixit_hero_text', fixit_default( 'fixit_hero_text' ) );
	}

	do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
}

/**
 * Video müşahidə xidməti 1.18.8-də saytdan çıxdı (fiziki quraşdırma işidir).
 * Xidmət səhifəsi və kamera haqqında nümunə rəy zibil qutusuna köçürülür
 * (30 gün bərpa olunur), menyudakı bəndi WordPress özü silir. Hero mətni
 * köhnə standart dəyərdədirsə, yenisi yazılır. Bir dəfə işləyir.
 */
function fixit_drop_video_service() {
	if ( ! add_option( 'fixit_video_service_dropped', 1, '', false ) ) {
		return;
	}

	$ids = get_posts(
		array(
			'name'        => 'video-musahide-sistemleri',
			'post_type'   => 'fixit_service',
			'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		wp_trash_post( $id );
	}

	foreach ( fixit_get_reviews( 50 ) as $rev ) {
		if ( false !== mb_stripos( $rev->post_content, 'kamera' ) ) {
			wp_trash_post( $rev->ID );
		}
	}

	$old = 'Kompüter servisi, video müşahidə, bulud serverlər, korporativ mail və IP telefoniya — bütün texnoloji ehtiyaclarınız üçün vahid tərəfdaş.';
	if ( trim( (string) get_theme_mod( 'fixit_hero_text', '' ) ) === $old ) {
		set_theme_mod( 'fixit_hero_text', fixit_default( 'fixit_hero_text' ) );
	}

	if ( function_exists( 'litespeed_purge_all' ) ) {
		litespeed_purge_all();
	}
	do_action( 'litespeed_purge_all' );
}

/**
 * Statistika 1.17.7-də saytdan çıxdı (indi stats.fixit.az-dadır).
 * Onun bazada qalan açarları, ayarları və keşi silinir. Yükləmə sayğacı
 * (fixit_remote_downloads) qalır: fixit.az/yukle hələ də sayır.
 */
function fixit_drop_stats_options() {
	global $wpdb;
	$prefixes = array( 'fixit_rs_', 'fixit_demo_stats_', 'fixit_remote_gh_stats' );
	foreach ( $prefixes as $prefix ) {
		foreach ( array( '', '_transient_', '_transient_timeout_' ) as $wp ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( $wp . $prefix ) . '%' ) );
		}
	}
	wp_cache_flush();
}

/**
 * "7/24 monitorinq və dəstək" statistikası 1.13.0-da "09–18, iş günləri"
 * ilə əvəz olundu: dəstək həftənin 5 günü 09:00–18:00 göstərilir.
 *
 * Fərdiləşdirmədə köhnə "7/24" dəyəri saxlanılıbsa, yenisi yazılır.
 * Admin başqa dəyər yazıbsa, ona toxunulmur.
 */
function fixit_migrate_support_stat() {
	if ( '7/24' === trim( (string) get_theme_mod( 'fixit_stat_support', '' ) ) ) {
		set_theme_mod( 'fixit_stat_support', fixit_default( 'fixit_stat_support' ) );
	}
}

/**
 * WordPress-in nümunə yazısını ("Hello world!") zibil qutusuna köçürür.
 *
 * O, saytda, sitemap-da və RSS-də görünürdü. Yalnız heç redaktə
 * olunmayıbsa və bir dəfə: admin onu geri qaytarsa, bir daha toxunulmur.
 * Zibil qutusundan 30 gün ərzində bərpa etmək olar.
 */
function fixit_trash_sample_post() {
	if ( ! add_option( 'fixit_sample_post_cleaned', 1, '', false ) ) {
		return;
	}

	$posts = get_posts(
		array(
			'name'        => 'hello-world',
			'post_type'   => 'post',
			'post_status' => 'publish',
			'numberposts' => 1,
		)
	);

	if ( $posts && $posts[0]->post_modified_gmt === $posts[0]->post_date_gmt ) {
		wp_trash_post( $posts[0]->ID );
	}
}

/**
 * İlk quraşdırma.
 *
 * `after_switch_theme` hadisəsinə güvənmirik: o, tema hələ yüklənməmiş
 * işləyir və keşləmə (Hostinger, LiteSpeed və s.) səbəbindən ümumiyyətlə
 * işə düşməyə bilər. Ona görə yoxlamanı `init`-də aparırıq — burada
 * xüsusi məzmun növləri artıq qeydiyyatdan keçib.
 *
 * `add_option()` mövcud opsiya üçün false qaytarır — bu, eyni anda gələn
 * iki sorğunun məzmunu iki dəfə yaratmasının qarşısını alır.
 */
function fixit_maybe_install() {
	$installed = get_option( 'fixit_demo_installed' );

	// Mətn revizyası tema versiyasından asılı olmadan da yenilənə bilməlidir.
	$seed_current = ( (int) get_option( 'fixit_seed_rev' ) === FIXIT_SEED_REV );

	if ( FIXIT_VERSION === $installed && $seed_current ) {
		return; // Hər şey yerindədir.
	}

	if ( ! $installed ) {
		// İlk quraşdırma — eyni anda gələn sorğular üçün atomik qıfıl.
		if ( ! add_option( 'fixit_demo_installed', 'running', '', false ) ) {
			return;
		}
	}

	// Köhnə versiyadan yenilənmə: yeni bölmələr (məs. Məhsullar) yaradılır.
	// Yaradıcı funksiyalar təkrar-təhlükəsizdir, mövcud məzmuna toxunmur.
	fixit_run_setup();
}
add_action( 'init', 'fixit_maybe_install', 20 );

/* ============================================================
   0. Müştəri sətirləri (nümunə)
   ============================================================
   15 boş sətir QARALAMA kimi yaradılır: admin adını yazır, loqonu
   yükləyir və dərc edir.

   Nə üçün qaralama: saytda "müştərimizdir" yazısı yalnız həqiqət
   olanda görünməlidir. Dərc olunmayan sətir ana səhifədə çıxmır.

   Bir dəfə yaradılır - sonra silinsə də geri qayıtmır. */
function fixit_create_clients() {
	if ( ! add_option( 'fixit_clients_seeded', FIXIT_SEED_REV, '', false ) ) {
		return;
	}

	// Loqo faylları temanın içindədir: media kitabxanasına yükləmək
	// lazım gəlmir, yeni saytda da hazır gəlir. Admin istəsə öz şəklini
	// "Seçilmiş şəkil" kimi qoyur - o, fayldan üstün tutulur.
	$clients = array(
		array( 'booo.az', 'booo.png' ),
		array( 'BSC', 'bsc.png' ),
		array( 'SOBSAN', 'sobsan.png' ),
		array( 'DOST Lombard', 'dost-lombard.png' ),
		array( 'FRM Software', 'frm-software.png' ),
		array( 'LADY SHARM', 'lady-sharm.png' ),
		array( 'Maxofset', 'maxofset.png' ),
	);

	$order = 0;

	foreach ( $clients as $client ) {
		++$order;

		$id = wp_insert_post(
			array(
				'post_type'   => 'fixit_client',
				'post_status' => 'publish',
				'post_title'  => $client[0],
				'menu_order'  => $order,
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fixit_logo_file', $client[1] );
		}
	}

	// Qalanı boş sətirlərdir: adını yazıb loqonu yükləyəndən sonra
	// dərc olunur. Dərc olunmayan sətir saytda görünmür.
	for ( $i = 1; $i <= 8; $i++ ) {
		++$order;

		wp_insert_post(
			array(
				'post_type'   => 'fixit_client',
				'post_status' => 'draft',
				'post_title'  => sprintf(
					/* translators: %d: sıra nömrəsi */
					__( 'Müştəri %d — adını yazın, loqo yükləyin', 'fixit' ),
					$i
				),
				'menu_order'  => $order,
			)
		);
	}
}

/* ============================================================
   1. Səhifələr
   ============================================================ */
function fixit_create_pages() {
	$pages = array(
		'home'       => array(
			'title'    => 'Ana səhifə',
			'template' => '',
		),
		'services'   => array(
			'title'    => 'Xidmətlər',
			'template' => 'template-services.php',
		),
		'products'   => array(
			'title'    => 'Məhsullar',
			'template' => 'template-products.php',
		),
		'about'      => array(
			'title'    => 'Haqqımızda',
			'template' => 'template-about.php',
		),
		'remote-access' => array(
			'title'    => 'Uzaqdan qoşulma',
			'template' => 'template-remote.php',
			// Səhifə əvvəl "Uzaqdan dəstək" adlanırdı. Proqram hər kəs
			// üçün pulsuzdur, bizim dəstək isə ayrıca xidmətdir - ad da
			// buna uyğun dəyişdi. Yalnız BİZİM qoyduğumuz ad dəyişdirilir;
			// admin özü başqa ad yazıbsa toxunulmur.
			'rename'   => 'Uzaqdan dəstək',
		),
		'contact'    => array(
			'title'    => 'Əlaqə',
			'template' => 'template-contact.php',
		),
		// Mobil tətbiqin məxfilik siyasəti: Google Play / App Store
		// listinqi ictimai URL tələb edir. Menyuya düşmür (menyu yalnız
		// $order siyahısından qurulur) — birbaşa keçidlə açılır.
		'fixit-remote-privacy' => array(
			'title'    => 'Fixit Remote — Məxfilik siyasəti',
			'template' => 'template-remote-privacy.php',
		),
		// Fixit Remote lisenziya müqaviləsi və şəkilli istifadəçi təlimatı:
		// proqramın ☰ menyusu, Kömək və Ayarlar bu ünvanları açır. Menyuya düşmür.
		'fixit-remote-license' => array(
			'title'    => 'Fixit Remote — Lisenziya müqaviləsi',
			'template' => 'template-remote-eula.php',
		),
		'fixit-remote-user-guide' => array(
			'title'    => 'Fixit Remote — İstifadəçi təlimatı',
			'template' => 'template-remote-user-guide.php',
		),
		// FIXIT Ticket Android tətbiqi: Google Play «Privacy policy» və
		// «Delete account URL» bu ünvanı göstərir. Menyuya düşmür.
		'fixit-ticket-privacy' => array(
			'title'    => 'FIXIT Ticket: Məxfilik siyasəti',
			'template' => 'template-ticket-privacy.php',
		),
		// Saytın ümumi məxfilik siyasəti: footer, kuki zolağı və formalar
		// buraya keçid verir. WordPress-in «Məxfilik» ayarı da bu səhifəni göstərir.
		'privacy-policy' => array(
			'title'    => 'Məxfilik siyasəti',
			'template' => 'template-privacy.php',
		),
		// Fixit Remote serverinin qurulumu: sınaq məktubu buraya keçid verir.
		'fixit-remote-setup' => array(
			'title'    => 'Fixit Remote server qurulumu',
			'template' => 'template-remote-guide.php',
		),
	);

	$ids = array();

	$old_slugs = array_flip( fixit_page_slug_map() );

	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );

		// Köhnə (Azərbaycanca) ünvanlı səhifə: yeni ünvana keçir, təkrar yaranmır.
		if ( ! $existing && isset( $old_slugs[ $slug ] ) ) {
			$existing = get_page_by_path( $old_slugs[ $slug ] );
			if ( $existing ) {
				global $wpdb;
				$wpdb->update( $wpdb->posts, array( 'post_name' => $slug ), array( 'ID' => $existing->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $existing->ID );
			}
		}

		if ( $existing ) {
			$id = $existing->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => '',
				)
			);
		}

		if ( $id && ! is_wp_error( $id ) ) {
			if ( ! empty( $data['rename'] ) && $existing && $existing->post_title === $data['rename'] ) {
				wp_update_post(
					array(
						'ID'         => $id,
						'post_title' => $data['title'],
					)
				);
			}

			if ( $data['template'] ) {
				update_post_meta( $id, '_wp_page_template', $data['template'] );
			}
			$ids[ $slug ] = $id;
		}
	}

	if ( isset( $ids['privacy-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	}

	// Statik ana səhifəni təyin et.
	if ( isset( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	update_option( 'fixit_page_ids', $ids );
}

/* ============================================================
   2. Xidmətlər
   ============================================================ */
function fixit_create_services() {
	if ( ! empty( fixit_get_services( 1 ) ) ) {
		return; // Artıq var.
	}

	$services = array(
		array(
			'title' => 'Şəbəkə və Təhlükəsizlik',
			'icon'  => 'network',
			'short' => 'Ofis şəbəkəsini qururuq və qoruyuruq: internet, Wi-Fi, firewall və uzaqdan işləyənlər üçün təhlükəsiz giriş (VPN). Şəbəkənin vəziyyətini daim izləyirik.',
			'chips' => 'Firewall, VPN, Wi-Fi, MikroTik, Monitorinq',
			'feat'  => "Ofis şəbəkəsinin layihələndirilməsi və qurulması\nFirewall və giriş qaydalarının ayarlanması\nUzaqdan işləyənlər və filiallar üçün VPN\nQonaq və işçi Wi-Fi şəbəkələrinin ayrılması\nŞəbəkənin monitorinqi və müntəzəm yoxlanması",
			'body'  => 'Şirkətinizin şəbəkəsini ehtiyacınıza uyğun qururuq: internet xətti, router və firewall, Wi-Fi və serverlərə giriş bir plan üzrə ayarlanır. Uzaqdan işləyən əməkdaşlar və filiallar ofisə təhlükəsiz VPN ilə qoşulur, qonaqların Wi-Fi şəbəkəsi işçilərinkindən ayrılır. Sonra şəbəkənin işini izləyir, yeniləmələri və yoxlamaları vaxtında edirik.',
		),
		array(
			'title' => 'Veb Saytların Hazırlanması',
			'icon'  => 'globe',
			'short' => 'Şirkətiniz üçün müasir, sürətli və telefonda rahat görünən veb saytlar hazırlayırıq. Saytı işə salırıq və sonra da texniki dəstəyini veririk.',
			'chips' => 'Korporativ sayt, Çoxdilli sayt, SEO, Domen və hostinq, Texniki dəstək',
			'feat'  => "Korporativ və təqdimat saytlarının hazırlanması\nAzərbaycan, ingilis və rus dillərində məzmun\nTelefon, planşet və kompüterdə düzgün görünüş\nAxtarış sistemləri üçün hazırlıq (SEO)\nDomen, hostinq, SSL və müntəzəm yeniləmələr",
			'body'  => 'Şirkətinizin fəaliyyətinə uyğun veb sayt hazırlayırıq: əvvəlcə nə göstərmək istədiyinizi öyrənirik, sonra quruluşu, dizaynı və mətnləri sizinlə razılaşdırırıq. Sayt telefonda və kompüterdə eyni rahatlıqla açılır, axtarış sistemlərinə hazır olur və bir neçə dildə işləyə bilir. İşə saldıqdan sonra domen, hostinq, təhlükəsizlik və yeniləmələrlə bağlı işləri də üzərimizə götürürük.',
		),
		array(
			'title' => 'İT Dəstək Xidməti',
			'icon'  => 'support',
			'short' => 'Müəssisənizin İT infrastrukturu üçün hərtərəfli dəstək və həllər təqdim edirik. Komandamızla texnoloji prosesləriniz daha təhlükəsiz və effektiv olacaq.',
			'chips' => 'Outsource İT, Uzaqdan dəstək, Yerində dəstək, Aylıq audit',
			'feat'  => "Şirkətin İT infrastrukturunun tam yoxlanılması\nMövcud problemlərin sistemli şəkildə həlli\nUzaqdan və yerində dəstək\nAyda bir dəfə ümumi texniki yoxlanış\nİT xərclərinin analizi və optimallaşdırılması",
			'body'  => 'İT Dəstək xidmətimizdən yararlandıqda ilk öncə şirkətinizin infrastrukturu tam şəkildə yoxlanılır və o ana qədər yığılmış problemlər həll edilir. Sonrasında uzaqdan və yerində dəstək, ayda bir dəfə ümumi yoxlanış, həmçinin İT xərclərinin analizi və optimallaşdırılması təmin olunur.',
		),
		array(
			'title' => 'IP Telefoniya',
			'icon'  => 'phone',
			'short' => 'Səmərəli kommunikasiya üçün IP telefon sistemləri ilə ofis əlaqələrini asanlaşdırırıq. Həllərimizlə iş prosesiniz daha çevik və məhsuldar olacaq.',
			'chips' => '3CX, Yeastar, IVR, Konfrans zəngi',
			'feat'  => "Zənglərin mərkəzləşdirilmiş idarə olunması\nAvtomatlaşdırılmış cavab sistemləri (IVR)\nVideo konfrans və qrup zəngləri\nBulud və ya lokal server seçimi\nZəng qeydiyyatı və hesabatlar",
			'body'  => 'Biz müasir IP telefoniya həlləri ilə müəssisəniz üçün effektiv və sərfəli kommunikasiya sistemləri qururuq. Əsasən 3CX və Yeastar platformalarından istifadə edərək zəng idarəetməsi, avtomatlaşdırılmış cavab sistemləri, konfrans zəngləri və digər qabaqcıl funksiyaları təmin edirik. 3CX yüksək səviyyədə inteqrasiya olunan, bulud əsaslı və ya lokal serverlərdə işləyə bilən çevik platformadır; Yeastar həlləri isə kiçik və orta bizneslər üçün optimal seçimdir.',
		),
		array(
			'title' => 'Korporativ Mail Sistemləri',
			'icon'  => 'mail',
			'short' => 'Elektron poçt xidmətlərimiz ilə məlumat mübadiləsini təhlükəsiz və operativ təmin edirik. E-poçt sistemlərinizin tam idarəetmə dəstəyi ilə xidmət göstəririk.',
			'chips' => 'Kerio, Şəxsi domen, Spam filtri, Arxivləşdirmə',
			'feat'  => "Şirkət domeni üzərindən peşəkar e-poçt ünvanları\nMəlumatların şifrələnməsi və spam filtrasiyası\nMobil cihazlarla tam uyğunluq\nAvtomatik yedəkləmə və arxivləşdirmə",
			'body'  => 'Korporativ mail xidməti müəssisələrin işçiləri arasında effektiv və təhlükəsiz ünsiyyət qurulmasını təmin edən əsas vasitədir. Şirkət adından göndərilən peşəkar e-poçtlar müştərilər və tərəfdaşlarla etibarlı əlaqə yaradır. Kerio Mail Server kimi həllər mobil cihazlar və müxtəlif e-poçt müştəriləri ilə uyğunluq təmin edir, avtomatik yedəkləmə və arxivləşdirmə isə məlumat itkisi riskini minimuma endirir.',
		),
		array(
			'title' => 'Bulud Serverlər',
			'icon'  => 'cloud',
			'short' => 'Müasir texnologiyalarla təchiz edilmiş bulud serverlər təhlükəsiz məlumat saxlama imkanı təqdim edir. Yüksək sürətli və dayanıqlı xidmət təmin edilir.',
			'chips' => 'Miqyaslanma, Yedəkləmə, Uzaqdan idarəetmə',
			'feat'  => "Elastiklik: resursları artırıb-azaltmaq imkanı\nSərfəli həll: fiziki avadanlıq xərci yoxdur\nAvtomatik yedəkləmə və məlumat bərpası\nHər cihazdan təhlükəsiz uzaqdan giriş",
			'body'  => 'Bulud serverləri məlumatların saxlanması və idarə olunması üçün ən müasir texnologiyaları təklif edən həllərdir. Ənənəvi fiziki serverlərdən fərqli olaraq bulud serverləri internet üzərindən idarə olunur — bu da istifadəçilərə daha çox çeviklik və səmərəlilik qazandırır.',
		),
	);

	$order = 0;
	foreach ( $services as $svc ) {
		++$order;

		$id = wp_insert_post(
			array(
				'post_type'    => 'fixit_service',
				'post_status'  => 'publish',
				'post_title'   => $svc['title'],
				'post_content' => $svc['body'],
				'post_excerpt' => $svc['short'],
				'menu_order'   => $order,
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fixit_icon', $svc['icon'] );
			update_post_meta( $id, '_fixit_short', $svc['short'] );
			update_post_meta( $id, '_fixit_features', $svc['feat'] );
			update_post_meta( $id, '_fixit_chips', $svc['chips'] );
		}
	}
}

/* ============================================================
   3. Məhsullar (öz proqram təminatımız)
   ============================================================ */

/**
 * Məhsulların başlanğıc mətnləri.
 *
 * Mətn dəyişdikdə FIXIT_SEED_REV artırılır — onda admin paneldə
 * ƏL İLƏ redaktə edilməmiş məhsullar yeni mətnlə yenilənir.
 * Siz mətni admin paneldən dəyişsəniz, o məhsula bir daha toxunulmur.
 *
 * `slug` — səhifənin ünvanı: /mehsul/<slug>/ (inc/product-data.php ilə eyni olmalıdır).
 */
function fixit_product_seed() {
	return array(
		array(
			'title' => 'FIXIT Sorğu Sistemi',
			'slug'  => 'ticket-system',
			'order' => 1,
			'icon'  => 'ticket',
			// Kartlarda ilk üç üstünlük görünür - Ticket, Task və ortaq imkanlar
			// ona görə məhz bu sıradadır.
			'short' => 'Müştəri müraciətləri (Ticket) və komandanın daxili işləri (Task) bir platformada: e-poçt, portal, Telegram, SLA, lövhə və vaxt uçotu. Öz serverinizdə və ya bizim buludda.',
			'chips' => 'Ticket + Task, On-premise və bulud, E-poçt və Telegram, Müştəri portalı, SLA, Vaxt uçotu, Android tətbiqi, FIXIT Remote ilə',
			'feat'  => implode(
				"\n",
				array(
					'Ticket: e-poçt, müştəri portalı, Telegram və veb formadan gələn müraciətlər bir yerdə',
					'Task: komandanın daxili işləri — lövhə, checklist, asılılıq, təkrarlanan işlər',
					'SLA iş saatına görə, vaxt uçotu və aylıq hesabat',
					'Müraciətdən bir kliklə tapşırıq — hər ikisi bir-birinə bağlı qalır',
					'Domen (Active Directory) hesabı ilə giriş, iki mərhələli giriş, audit jurnalı',
					'Android tətbiqi və FIXIT Remote ilə sorğudan kompüterə qoşulma',
				)
			),
			'body'  => 'Müştəridən gələn müraciətlər (Ticket) və komandanın öz işləri (Task) eyni sistemdə: müştəri e-poçt, portal və ya Telegram ilə yazır, komanda cavab verir, görüləcək işi tapşırıq kimi bölüşdürür və sərf olunan vaxtı qeyd edir. Sistemi şirkətinizin iş axınına uyğunlaşdırmaq mümkündür.',

			/*
			 * Əvvəlki revizyaların mətnləri (yenidən köhnəyə). Admin məhsulu bir
			 * dəfə yadda saxlayıbsa (məs. yalnız SEO və ya şəkil üçün), yazı "əl
			 * ilə redaktə olunub" sayılır və yeni mətn ora düşmür. Sahə bu köhnə
			 * mətnlərdən biri ilə hərfbəhərf eynidirsə, deməli ona toxunulmayıb -
			 * həmin sahə yenilənir. Yalnız müqayisə üçündür, saytda görünmür.
			 */
			'was'   => array(
				array(
					'chips' => 'Ticket + Task, On-premise və bulud, E-poçt və Telegram, Müştəri portalı, SLA, Kanban lövhə, Vaxt uçotu, Azərbaycan dilində',
					'feat'  => implode(
						"\n",
						array(
							'Ticket: e-poçt, müştəri portalı, Telegram və veb formadan gələn müraciətlər bir yerdə',
							'Task: komandanın daxili işləri — lövhə, checklist, asılılıq, təkrarlanan işlər',
							'SLA iş saatına görə, vaxt uçotu və aylıq hesabat',
							'Müraciətdən bir kliklə tapşırıq — hər ikisi bir-birinə bağlı qalır',
							'Rol və qrup əsaslı icazələr, iki mərhələli giriş, audit jurnalı',
							'İnterfeys Azərbaycan, ingilis və rus dillərində',
						)
					),
				),
				array(
					'body' => 'Müştəridən gələn müraciətlər (Ticket) və komandanın öz işləri (Task) eyni sistemdə: müştəri e-poçt, portal və ya Telegram ilə yazır, komanda cavab verir, görüləcək işi tapşırıq kimi bölüşdürür və sərf olunan vaxtı qeyd edir. Sistem tamamilə bizim kodumuzdur — şirkətinizin iş axınına uyğunlaşdırmaq mümkündür.',
				),
				array(
					'short' => 'Müraciətləri e-poçt, müştəri portalı və daxili kanallardan bir mərkəzdə toplayan helpdesk sistemi. Tam öz kodumuzdur, kənar sistemə bağlılıq yoxdur.',
					'chips' => 'On-premise və bulud, E-poçt inteqrasiyası, Müştəri portalı, Rol icazələri, Azərbaycan dilində',
					'feat'  => implode(
						"\n",
						array(
							'Ticket yaradılması, təyinatı və statuslar; rol və qrup əsaslı icazələr',
							'E-poçt inteqrasiyası: gələn məktub avtomatik ticket olur, agentin cavabı müştəriyə mail kimi gedir',
							'Yazışma zəncirinin düzgün tanınması',
							'Müştəri portalı: qeydiyyat, e-poçt təsdiqi, parol bərpası, öz müraciətlərini izləmə',
							'Təhlükəsiz giriş: sessiyalar server tərəfdə saxlanılır',
							'İnterfeys və bildirişlər tam Azərbaycan dilindədir',
						)
					),
					'body'  => 'Şirkətə gələn bütün müraciətlərin bir yerdə toplandığı sistemdir. Müştəri istəsə e-poçt yazır, istəsə portala daxil olur — hər iki halda müraciət eyni ticketə düşür. Sistem tamamilə bizim kodumuzdur, ona görə şirkətinizin iş axınına uyğun dəyişikliklər etmək mümkündür.',
				),
			),
		),
		array(
			'title' => 'Fixit Remote',
			'slug'  => 'remote',
			'order' => 2,
			'icon'  => 'computer',
			'short' => 'Uzaqdan dəstək və kompüter parkının idarəsi bir sistemdə: inventar, skriptlər, proqram yayımı, monitorinq. Öz serverinizdə və ya bizim buludda işləyir, operator sayı məhdud deyil.',
			'chips' => 'On-premise və bulud, Windows və Linux, Skriptlər, Proqram yayımı, Monitorinq, Mobil tətbiq, Sessiya jurnalı',
			'feat'  => implode(
				"\n",
				array(
					'Ekrana baxmaq və idarə etmək: fayl ötürmə, çat, video yazısı',
					'İnventar, System Manager və skriptlər: ekrana qoşulmadan idarə',
					'Proqram yayımı və Windows / Linux yeniləmələri mərkəzdən',
					'Monitorinq qaydaları və xəbərdarlıq mərkəzi',
					'Agent serverə özü qoşulur: kompüterlərdə port açmaq lazım deyil',
					'Hər sessiya və əmr jurnala yazılır; SSO, AD və iki mərhələli giriş',
				)
			),
			'body'  => 'Şirkət kompüterlərinə uzaqdan qoşulmaq, istifadəçiyə kömək etmək və kompüter parkını bir paneldən idarə etmək üçün sistemdir: inventar, skriptlər, proqram yayımı və monitorinq. Server şirkətinizdə və ya bizim buludda qurulur, agentlər ona özü qoşulur, işçi kompüterlərində port açmaq lazım gəlmir.',

			// Əvvəlki mətn: admin məhsulu bir dəfə yadda saxlayıbsa da, bu sahələr dəyişməyibsə yenilənir.
			'was'   => array(
				array(
					'short' => 'Şirkət kompüterlərinə uzaqdan qoşulma, dəstək və idarəetmə sistemi. Öz serverinizdə və ya bizim buludda işləyir, bağlantı və jurnal xarici xidmətlərə getmir.',
					'chips' => 'On-premise və bulud, Windows agent, Mobil tətbiq, Çat, Fayl ötürmə, Sessiya jurnalı',
					'feat'  => implode(
						"\n",
						array(
							'Ekrana baxmaq və idarə etmək — siçan və klaviatura',
							'Sessiya zamanı yazışma və fayl ötürmə',
							'Agent serverə özü qoşulur — kompüterlərdə port açmaq lazım deyil',
							'İstifadəçidən icazə soruşmaq və ekranda gizlədilə bilməyən qoşulma zolağı',
							'Hər sessiya jurnala yazılır; CSV və PDF kimi yüklənir',
							'Telefondan idarəetmə üçün mobil tətbiq',
						)
					),
					'body'  => 'Şirkət kompüterlərinə uzaqdan qoşulmaq, istifadəçiyə kömək etmək və kimin hansı kompüterə qoşulduğunu nəzarətdə saxlamaq üçün sistemdir. Server şirkətinizdə və ya bizim buludda qurulur, agentlər isə ona özü qoşulur — işçi kompüterlərində heç bir port açmaq lazım gəlmir.',
				),
			),
		),
		array(
			'title' => 'FIXIT Şəbəkə Monitorinqi',
			'slug'  => 'network-monitoring',
			'order' => 3,
			'icon'  => 'activity',
			'short' => 'Cihazları, interfeysləri və VPN tunellərini fasiləsiz izləyən, kəsintini siz bilməmişdən əvvəl xəbər verən monitorinq və analitika aləti.',
			'chips' => 'On-premise və bulud, SNMP, FortiGate, Telegram, WhatsApp, E-poçt',
			'feat'  => implode(
				"\n",
				array(
					'Cihaz, interfeys və VPN tunellərinin fasiləsiz izlənməsi',
					'Uptime statistikası, kəsintilərin vaxt xətti və ən problemli nöqtələrin hesabatı',
					'Modulyar analitika lövhəsi: hər istifadəçi özünə lazım olan blokları düzür',
					'Bildiriş kanalları: Telegram, e-poçt (SMTP), WhatsApp və masaüstü — hər hadisə ayrıca açılıb-bağlanır',
				)
			),
			'body'  => 'Şəbəkənizdə nəyin nə vaxt və nə qədər müddət dayandığını dəqiq göstərən alətdir. Kəsinti baş verən kimi seçdiyiniz kanala bildiriş gedir, hadisə tarixçəyə yazılır və uptime hesabatında görünür.',
		),
	);
}

/**
 * Bir məhsulun meta sahələrini yazır.
 */
function fixit_apply_product_meta( $id, $prod ) {
	update_post_meta( $id, '_fixit_icon', $prod['icon'] );
	update_post_meta( $id, '_fixit_short', $prod['short'] );
	update_post_meta( $id, '_fixit_features', $prod['feat'] );
	update_post_meta( $id, '_fixit_chips', $prod['chips'] );
	update_post_meta( $id, '_fixit_seeded', FIXIT_SEED_REV );
}

/**
 * Çatışmayan başlanğıc məhsulları yaradır.
 *
 * Hər məhsul YALNIZ BİR DƏFƏ yaradılır: yaradılanlar `fixit_seeded_products`
 * opsiyasında qeyd olunur. Məhsulu admin paneldən silsəniz, geri gəlmir.
 */
function fixit_create_products() {
	$created = (array) get_option( 'fixit_seeded_products', array() );

	// Səbətdəkilər də daxil — silinmiş məhsulu təkrar yaratmayaq.
	$existing = array();
	$all      = get_posts(
		array(
			'post_type'      => 'fixit_product',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
			'posts_per_page' => -1,
		)
	);
	foreach ( $all as $p ) {
		$existing[ $p->post_title ] = true;
	}

	foreach ( fixit_product_seed() as $prod ) {
		if ( in_array( $prod['title'], $created, true ) || in_array( $prod['slug'], fixit_retired_products(), true ) ) {
			continue;
		}

		if ( isset( $existing[ $prod['title'] ] ) ) {
			$created[] = $prod['title']; // Əvvəlki versiyalarda yaradılıb.
			continue;
		}

		$id = wp_insert_post(
			array(
				'post_type'    => 'fixit_product',
				'post_status'  => 'publish',
				'post_title'   => $prod['title'],
				'post_name'    => $prod['slug'],
				'post_content' => $prod['body'],
				'post_excerpt' => $prod['short'],
				'menu_order'   => $prod['order'],
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			fixit_apply_product_meta( $id, $prod );
			$created[] = $prod['title'];
		}
	}

	update_option( 'fixit_seeded_products', $created, false );
}

/**
 * Saytdan götürülmüş məhsulları qaralamaya keçirir.
 *
 * Hər məhsul YALNIZ BİR DƏFƏ keçir (`fixit_retired_done`): sonra admin
 * paneldə özünüz dərc etsəniz, açıq qalır. Status birbaşa bazada dəyişir ki,
 * save_post hook-ları («əl ilə redaktə olunub» nişanı) işə düşməsin.
 */
function fixit_retire_products() {
	global $wpdb;

	$done = (array) get_option( 'fixit_retired_done', array() );

	foreach ( array_diff( fixit_retired_products(), $done ) as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'fixit_product' );
		if ( $post && 'publish' === $post->post_status ) {
			$wpdb->update( $wpdb->posts, array( 'post_status' => 'draft' ), array( 'ID' => $post->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $post->ID );
		}
		$done[] = $slug;
	}

	update_option( 'fixit_retired_done', array_values( array_unique( $done ) ), false );
}

/**
 * Başlanğıc məhsulları güncəl saxlayır.
 *
 * 1) Ünvan: WordPress "ə" hərfini ünvanda çevirə bilmir və
 *    `fixit-s%c9%99b%c9%99k%c9%99-...` kimi ünvan yaradır. Avtomatik yaranmış
 *    ünvan təmiz ünvanla əvəz olunur (köhnə ünvan yenisinə yönləndirilir).
 *    Sizin əl ilə yazdığınız ünvana toxunulmur.
 * 2) Mətn: admin paneldə redaktə edilməmiş məhsullar yeni mətnlə yenilənir.
 */
function fixit_refresh_seeded_products() {
	$seed = array();
	foreach ( fixit_product_seed() as $prod ) {
		$seed[ $prod['title'] ] = $prod;
	}

	foreach ( fixit_get_products() as $post ) {
		if ( ! isset( $seed[ $post->post_title ] ) ) {
			continue; // Bizim başlanğıc məhsulumuz deyil.
		}

		$prod = $seed[ $post->post_title ];

		// 1) Ünvan.
		$auto_slug = sanitize_title( $post->post_title );
		$is_auto   = ( $post->post_name === $auto_slug ) || ( false !== strpos( $post->post_name, '%' ) );

		if ( $is_auto && $post->post_name !== $prod['slug'] ) {
			wp_update_post(
				array(
					'ID'        => $post->ID,
					'post_name' => $prod['slug'],
				)
			);
		}

		// 2) Mətn.
		if ( get_post_meta( $post->ID, '_fixit_user_edited', true ) ) {
			// Əl ilə redaktə olunub — yalnız köhnə mətnlə eyni qalan sahələr.
			fixit_refresh_unchanged_fields( $post, $prod );
			continue;
		}

		// Nişanı olmayanlar köhnə versiyada yaradılıb — onlar da yenilənir.
		$seeded = get_post_meta( $post->ID, '_fixit_seeded', true );
		if ( '' !== $seeded && (int) $seeded >= FIXIT_SEED_REV ) {
			continue; // Onsuz da güncəldir.
		}

		wp_update_post(
			array(
				'ID'           => $post->ID,
				'post_content' => $prod['body'],
				'post_excerpt' => $prod['short'],
				'menu_order'   => $prod['order'],
			)
		);

		fixit_apply_product_meta( $post->ID, $prod );
	}
}

/**
 * Əl ilə yadda saxlanmış məhsulda yalnız toxunulmamış sahələri yeniləyir.
 *
 * "Yenilə" düyməsi mətnə dəyməsə də yazını "redaktə olunmuş" kimi işarələyir.
 * Sahənin dəyəri əvvəlki başlanğıc mətnlərdən biri ilə (`was`) eynidirsə, onu
 * admin yazmayıb — yeni mətnlə əvəz etmək təhlükəsizdir. Fərqlidirsə toxunulmur.
 *
 * Boşluq və HTML fərqləri nəzərə alınmır: redaktor mətni <p> ilə sara və ya
 * sətir sonlarını dəyişə bilər, mənası isə eyni qalır.
 *
 * @param WP_Post $post Məhsul.
 * @param array   $prod Başlanğıc mətn (fixit_product_seed sətri).
 */
function fixit_refresh_unchanged_fields( $post, $prod ) {
	if ( empty( $prod['was'] ) ) {
		return;
	}

	// Bir və ya bir neçə köhnə versiya (siyahı) ola bilər
	$versions = isset( $prod['was'][0] ) ? $prod['was'] : array( $prod['was'] );
	$norm     = function ( $s ) {
		return trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $s ) ) );
	};
	// Sahənin dəyəri köhnə versiyalardan birindəki mətnlə eynidirmi
	$is_old = function ( $current, $key ) use ( $versions, $norm ) {
		foreach ( $versions as $was ) {
			if ( isset( $was[ $key ] ) && $norm( $current ) === $norm( $was[ $key ] ) ) {
				return true;
			}
		}
		return false;
	};

	$meta = array(
		'short' => '_fixit_short',
		'feat'  => '_fixit_features',
		'chips' => '_fixit_chips',
	);
	foreach ( $meta as $key => $meta_key ) {
		if ( $is_old( get_post_meta( $post->ID, $meta_key, true ), $key ) ) {
			update_post_meta( $post->ID, $meta_key, $prod[ $key ] );
		}
	}

	$update = array();
	if ( $is_old( $post->post_content, 'body' ) ) {
		$update['post_content'] = $prod['body'];
	}
	if ( $is_old( $post->post_excerpt, 'short' ) ) {
		$update['post_excerpt'] = $prod['short'];
	}
	if ( $update ) {
		$update['ID'] = $post->ID;
		wp_update_post( $update );
	}
}

/**
 * Menyu bəndlərinin sıra nömrələrini ağac qaydasında düzür.
 *
 * WordPress menyunu düz siyahı kimi saxlayır: alt bənd valideynindən SONRA
 * gəlməlidir. Əks halda admin paneldəki menyu redaktoru alt bəndi səhv yerdə
 * göstərir və yadda saxlayanda quruluş pozulur. Görünən sıra dəyişmir.
 *
 * @param int $menu_id Menyu.
 */
function fixit_menu_normalize_order( $menu_id ) {
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! $items ) {
		return;
	}

	/*
	 * Diqqət: wp_get_nav_menu_items() $item->menu_order dəyərini öz sıra
	 * nömrəsi (1, 2, 3…) ilə ƏVƏZ EDİR — bazadakı həqiqi dəyəri yox.
	 * Müqayisə üçün həqiqi dəyəri bazadan oxuyuruq.
	 */
	$children = array();
	foreach ( $items as $item ) {
		$item->fixit_db_order = (int) get_post_field( 'menu_order', $item->ID );
		$children[ (int) $item->menu_item_parent ][] = $item;
	}

	foreach ( $children as $parent => $list ) {
		usort(
			$list,
			function ( $a, $b ) {
				return ( $a->fixit_db_order - $b->fixit_db_order ) ?: ( (int) $a->ID - (int) $b->ID );
			}
		);
		$children[ $parent ] = $list;
	}

	$seq  = 0;
	$walk = function ( $parent ) use ( &$walk, &$seq, $children ) {
		if ( empty( $children[ $parent ] ) ) {
			return;
		}
		foreach ( $children[ $parent ] as $item ) {
			++$seq;
			if ( $item->fixit_db_order !== $seq ) {
				wp_update_post(
					array(
						'ID'         => $item->ID,
						'menu_order' => $seq,
					)
				);
			}
			$walk( (int) $item->ID );
		}
	};

	$walk( 0 );
}

/**
 * Menyuda "Məhsullar" bəndinin altına hər məhsulu əlavə edir (açılan menyu).
 *
 * - "Məhsullar" bəndi menyudan silinibsə, heç nə edilmir.
 * - Hər məhsul YALNIZ BİR DƏFƏ əlavə olunur (`fixit_menu_products`):
 *   menyudan çıxardığınız bənd geri gəlmir.
 *
 * @param int   $menu_id  Menyu.
 * @param array $page_ids Səhifə ID-ləri (slug => ID).
 */
function fixit_menu_add_products( $menu_id, $page_ids ) {
	if ( empty( $page_ids['products'] ) ) {
		return;
	}

	$items  = wp_get_nav_menu_items( $menu_id );
	$items  = $items ? $items : array();
	$parent = 0;
	$have   = array();

	foreach ( $items as $item ) {
		if ( 'post_type' === $item->type && 'page' === $item->object && (int) $item->object_id === (int) $page_ids['products'] ) {
			$parent = (int) $item->ID;
		}
		if ( 'fixit_product' === $item->object ) {
			$have[] = (int) $item->object_id;
		}
	}

	if ( ! $parent ) {
		return;
	}

	$added = array_map( 'intval', (array) get_option( 'fixit_menu_products', array() ) );
	$pos   = 0;

	foreach ( fixit_get_products() as $prod ) {
		++$pos;

		if ( in_array( (int) $prod->ID, $have, true ) || in_array( (int) $prod->ID, $added, true ) ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-object-id' => $prod->ID,
				'menu-item-object'    => 'fixit_product',
				'menu-item-type'      => 'post_type',
				'menu-item-parent-id' => $parent,
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $pos,
			)
		);

		$added[] = (int) $prod->ID;
	}

	update_option( 'fixit_menu_products', $added, false );
}

/* ============================================================
   4. Müştəri rəyləri
   ============================================================ */
function fixit_create_reviews() {
	if ( ! empty( fixit_get_reviews( 1 ) ) ) {
		return;
	}

	$reviews = array(
	);

	$order = 0;
	foreach ( $reviews as $rev ) {
		++$order;

		$id = wp_insert_post(
			array(
				'post_type'    => 'fixit_review',
				'post_status'  => 'publish',
				'post_title'   => $rev['author'],
				'post_content' => $rev['text'],
				'menu_order'   => $order,
			)
		);

		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fixit_author', $rev['author'] );
			update_post_meta( $id, '_fixit_city', $rev['city'] );
			update_post_meta( $id, '_fixit_rating', 5 );
		}
	}
}

/* ============================================================
   5. Menyu
   ============================================================ */
function fixit_create_menu() {
	$menu_name = 'Əsas menyu';
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = $menu->term_id;
	}

	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	/*
	 * Menyunu tamamlayırıq: mövcud bəndlərə toxunmuruq, yalnız
	 * siyahıda olmayan səhifələri əlavə edirik. Beləliklə tema
	 * yeniləndikdə yeni səhifə (məs. Məhsullar) menyuya özü düşür,
	 * sizin əl ilə etdiyiniz dəyişikliklər isə itmir.
	 */
	$items    = wp_get_nav_menu_items( $menu_id );
	$items    = $items ? $items : array();
	$existing = array();

	foreach ( $items as $item ) {
		if ( 'post_type' === $item->type ) {
			$existing[] = (int) $item->object_id;
		}
	}

	$page_ids = get_option( 'fixit_page_ids', array() );
	$order    = array( 'home', 'services', 'products', 'remote-access', 'about', 'contact' );
	$pos      = count( $items );

	foreach ( $order as $slug ) {
		if ( empty( $page_ids[ $slug ] ) || in_array( (int) $page_ids[ $slug ], $existing, true ) ) {
			continue;
		}
		++$pos;
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-object-id' => $page_ids[ $slug ],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $pos,
			)
		);
	}

	/*
	 * Sıranı düzəltmək — YALNIZ menyu bizim yaratdığımız kimi qalıbsa.
	 * İçində əlavə etdiyiniz bənd varsa sıraya toxunmuruq ki, sizin
	 * düzülüşünüz pozulmasın.
	 */
	$items    = wp_get_nav_menu_items( $menu_id );
	$items    = $items ? $items : array();
	$our_ids  = array_map( 'intval', array_values( $page_ids ) );
	$is_clean = true;

	foreach ( $items as $item ) {
		if ( 'post_type' !== $item->type || ! in_array( (int) $item->object_id, $our_ids, true ) ) {
			$is_clean = false;
			break;
		}
	}

	if ( $is_clean ) {
		$pos = 0;
		foreach ( $order as $slug ) {
			if ( empty( $page_ids[ $slug ] ) ) {
				continue;
			}
			++$pos;
			foreach ( $items as $item ) {
				if ( (int) $item->object_id === (int) $page_ids[ $slug ] ) {
					wp_update_nav_menu_item(
						$menu_id,
						$item->ID,
						array(
							'menu-item-object-id' => $item->object_id,
							'menu-item-object'    => $item->object,
							'menu-item-type'      => $item->type,
							'menu-item-status'    => 'publish',
							'menu-item-position'  => $pos,
						)
					);
					break;
				}
			}
		}
	}

	// "Məhsullar" altında hər məhsul — başlıqda açılan menyu.
	fixit_menu_add_products( $menu_id, $page_ids );
	fixit_menu_normalize_order( $menu_id );

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/* ============================================================
   6. Admin: əl ilə yenidən qurma
   ============================================================ */

/**
 * Görünüş menyusuna "FIXIT quraşdırma" səhifəsi əlavə edir.
 */
function fixit_setup_menu() {
	add_theme_page(
		__( 'FIXIT quraşdırma', 'fixit' ),
		__( 'FIXIT quraşdırma', 'fixit' ),
		'edit_theme_options',
		'fixit-setup',
		'fixit_setup_page'
	);
}
add_action( 'admin_menu', 'fixit_setup_menu' );

/**
 * Çatışmayan məzmunu sayır.
 */
function fixit_missing_items() {
	$missing = array();

	if ( ! fixit_get_services( 1 ) ) {
		$missing[] = __( 'Xidmətlər', 'fixit' );
	}
	if ( ! fixit_get_products( 1 ) ) {
		$missing[] = __( 'Məhsullar', 'fixit' );
	}
	if ( ! fixit_get_reviews( 1 ) ) {
		$missing[] = __( 'Müştəri rəyləri', 'fixit' );
	}
	if ( ! get_page_by_path( 'services' ) || ! get_page_by_path( 'contact' ) || ! get_page_by_path( 'products' ) ) {
		$missing[] = __( 'Səhifələr', 'fixit' );
	}
	if ( ! has_nav_menu( 'primary' ) ) {
		$missing[] = __( 'Menyu', 'fixit' );
	}

	return $missing;
}

/**
 * Quraşdırma səhifəsi.
 */
function fixit_setup_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$done = false;

	if ( isset( $_POST['fixit_setup_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fixit_setup_nonce'] ) ), 'fixit_run_setup' ) ) {
		fixit_run_setup();
		$done = true;
	}

	$missing = fixit_missing_items();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'FIXIT quraşdırma', 'fixit' ); ?></h1>

		<?php if ( $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Hazırdır. Çatışmayan məzmun yaradıldı.', 'fixit' ); ?></p></div>
		<?php endif; ?>

		<p>
			<?php esc_html_e( 'Bu düymə temanın başlanğıc məzmununu yaradır: səhifələr (Ana səhifə, Xidmətlər, Haqqımızda, Əlaqə), 6 xidmət, müştəri rəyləri və əsas menyu.', 'fixit' ); ?>
		</p>
		<p>
			<strong><?php esc_html_e( 'Təhlükəsizdir:', 'fixit' ); ?></strong>
			<?php esc_html_e( 'mövcud məzmun silinmir və təkrarlanmır — yalnız çatışmayanlar yaradılır.', 'fixit' ); ?>
		</p>

		<h2><?php esc_html_e( 'Hazırkı vəziyyət', 'fixit' ); ?></h2>
		<?php if ( $missing ) : ?>
			<p style="color:#b32d2e">
				<?php esc_html_e( 'Çatışmayan bölmələr:', 'fixit' ); ?>
				<strong><?php echo esc_html( implode( ', ', $missing ) ); ?></strong>
			</p>
		<?php else : ?>
			<p style="color:#008a20"><?php esc_html_e( 'Hər şey yerindədir.', 'fixit' ); ?></p>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'fixit_run_setup', 'fixit_setup_nonce' ); ?>
			<p>
				<button type="submit" class="button button-primary">
					<?php esc_html_e( 'Başlanğıc məzmunu yarat', 'fixit' ); ?>
				</button>
			</p>
		</form>

		<?php
		// Digər modullar (məs. tema yeniləmələri) bura öz blokunu əlavə edir.
		do_action( 'fixit_setup_page_after' );
		?>
	</div>
	<?php
}

/**
 * Məzmun çatışmırsa admin paneldə xəbərdarlıq göstərir.
 */
function fixit_setup_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( $screen && 'appearance_page_fixit-setup' === $screen->id ) {
		return;
	}

	if ( ! fixit_missing_items() ) {
		return;
	}
	?>
	<div class="notice notice-warning">
		<p>
			<strong>FIXIT:</strong>
			<?php esc_html_e( 'Saytın başlanğıc məzmunu tam yaradılmayıb (xidmətlər, səhifələr və ya menyu çatışmır).', 'fixit' ); ?>
			<a href="<?php echo esc_url( admin_url( 'themes.php?page=fixit-setup' ) ); ?>">
				<?php esc_html_e( 'Bir kliklə düzəlt', 'fixit' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'fixit_setup_notice' );
