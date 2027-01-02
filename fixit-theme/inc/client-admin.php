<?php
/**
 * Müştəri formasında loqo və şirkətin saytı.
 *
 * Loqo "Seçilmiş şəkil" kimi saxlanır (fixit_client_logo() onu oxuyur),
 * amma sağdakı kiçik qutu əvəzinə adın altında böyük, aydın sahədə seçilir.
 * Sayt ünvanı yazılanda ana səhifədəki loqo həmin sayta keçid olur.
 *
 * @package FIXIT
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sağdakı "Featured image" qutusunu götürüb öz sahəmizi qoyur.
 */
function fixit_client_meta_boxes() {
	remove_meta_box( 'postimagediv', 'fixit_client', 'side' );

	add_meta_box(
		'fixit_client_meta',
		__( 'Loqo və sayt', 'fixit' ),
		'fixit_client_meta_box',
		'fixit_client',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_fixit_client', 'fixit_client_meta_boxes' );

/**
 * Media pəncərəsi üçün skriptlər.
 */
function fixit_client_admin_assets( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'fixit_client' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'fixit_client_admin_assets' );

/**
 * Müştərinin sayt ünvanı (boş ola bilər).
 *
 * @param int|WP_Post $client Müştəri.
 * @return string
 */
function fixit_client_url( $client ) {
	$client = get_post( $client );
	if ( ! $client ) {
		return '';
	}
	$url = (string) get_post_meta( $client->ID, '_fixit_client_url', true );
	return $url ? esc_url_raw( $url, array( 'http', 'https' ) ) : '';
}

/**
 * Forma: loqo seçimi və sayt ünvanı.
 *
 * @param WP_Post $post Müştəri.
 */
function fixit_client_meta_box( $post ) {
	wp_nonce_field( 'fixit_save_client', 'fixit_client_nonce' );

	$thumb_id = (int) get_post_thumbnail_id( $post );
	$thumb    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';
	$url      = fixit_client_url( $post );

	// Loqo seçilməyibsə temanın içindəki hazır loqo (varsa) göstərilir.
	$builtin = $thumb ? '' : fixit_client_logo( $post );
	?>
	<style>
		.fixit-client{display:grid;grid-template-columns:260px 1fr;gap:28px;align-items:start;padding:6px 0}
		.fixit-client label{display:block;font-weight:600;margin:0 0 6px}
		.fixit-client .hint{color:#666;font-size:12px;margin:6px 0 0}
		.fixit-client__logo{display:flex;align-items:center;justify-content:center;width:260px;height:150px;
			border:2px dashed #c3c4c7;border-radius:8px;background:#f6f7f7;cursor:pointer;overflow:hidden;padding:12px;box-sizing:border-box}
		.fixit-client__logo:hover{border-color:#2271b1}
		.fixit-client__logo img{max-width:100%;max-height:100%;object-fit:contain}
		.fixit-client__logo span{color:#646970;text-align:center}
		.fixit-client__btns{margin-top:10px;display:flex;gap:8px}
		.fixit-client #fixit_client_url{width:100%;max-width:520px}
		@media (max-width:782px){.fixit-client{grid-template-columns:1fr}}
	</style>
	<div class="fixit-client">
		<div>
			<label><?php esc_html_e( 'Loqo', 'fixit' ); ?></label>
			<input type="hidden" name="fixit_client_logo" id="fixit_client_logo" value="<?php echo esc_attr( $thumb_id ? $thumb_id : '' ); ?>">
			<div class="fixit-client__logo" id="fixit_client_logo_box" role="button" tabindex="0">
				<?php if ( $thumb ) : ?>
					<img src="<?php echo esc_url( $thumb ); ?>" alt="">
				<?php elseif ( $builtin ) : ?>
					<?php echo wp_kses_post( $builtin ); ?>
				<?php else : ?>
					<span><?php esc_html_e( 'Loqo seçmək üçün klikləyin', 'fixit' ); ?></span>
				<?php endif; ?>
			</div>
			<div class="fixit-client__btns">
				<button type="button" class="button" id="fixit_client_logo_pick"><?php echo $thumb ? esc_html__( 'Loqonu dəyiş', 'fixit' ) : esc_html__( 'Loqo seç', 'fixit' ); ?></button>
				<button type="button" class="button-link button-link-delete" id="fixit_client_logo_clear"<?php echo $thumb ? '' : ' hidden'; ?>><?php esc_html_e( 'Sil', 'fixit' ); ?></button>
			</div>
			<?php if ( $builtin ) : ?>
				<p class="hint"><?php esc_html_e( 'İndi temanın hazır loqosu göstərilir. Dəyişmək üçün yenisini seçin.', 'fixit' ); ?></p>
			<?php endif; ?>
			<p class="hint"><?php esc_html_e( 'PNG və ya SVG, şəffaf fonlu. Loqo kartda özü ölçülənir.', 'fixit' ); ?></p>
		</div>

		<div>
			<label for="fixit_client_url"><?php esc_html_e( 'Şirkətin saytı', 'fixit' ); ?></label>
			<input type="text" inputmode="url" autocomplete="url" name="fixit_client_url" id="fixit_client_url" value="<?php echo esc_attr( $url ); ?>" placeholder="https://">
			<p class="hint"><?php esc_html_e( 'Yazılsa, ana səhifədə loqoya klikləyəndə şirkətin saytı yeni pəncərədə açılır. Boş qala bilər.', 'fixit' ); ?></p>
		</div>
	</div>
	<script>
	( function () {
		var input = document.getElementById( 'fixit_client_logo' );
		var box   = document.getElementById( 'fixit_client_logo_box' );
		var pick  = document.getElementById( 'fixit_client_logo_pick' );
		var clear = document.getElementById( 'fixit_client_logo_clear' );
		var empty = <?php echo wp_json_encode( '<span>' . esc_html__( 'Loqo seçmək üçün klikləyin', 'fixit' ) . '</span>' ); ?>;
		var txtPick = <?php echo wp_json_encode( __( 'Loqo seç', 'fixit' ) ); ?>;
		var txtChange = <?php echo wp_json_encode( __( 'Loqonu dəyiş', 'fixit' ) ); ?>;
		var frame;

		function open() {
			if ( ! window.wp || ! wp.media ) { return; }
			if ( ! frame ) {
				frame = wp.media( {
					title: <?php echo wp_json_encode( __( 'Müştərinin loqosu', 'fixit' ) ); ?>,
					button: { text: <?php echo wp_json_encode( __( 'Loqo kimi seç', 'fixit' ) ); ?> },
					library: { type: 'image' },
					multiple: false
				} );
				frame.on( 'select', function () {
					var a = frame.state().get( 'selection' ).first().toJSON();
					var src = ( a.sizes && a.sizes.medium ) ? a.sizes.medium.url : a.url;
					input.value = a.id;
					box.innerHTML = '';
					var img = document.createElement( 'img' );
					img.src = src;
					img.alt = '';
					box.appendChild( img );
					pick.textContent = txtChange;
					clear.hidden = false;
				} );
			}
			frame.open();
		}

		box.addEventListener( 'click', open );
		box.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Enter' || e.key === ' ' ) { e.preventDefault(); open(); } } );
		pick.addEventListener( 'click', open );
		clear.addEventListener( 'click', function () {
			input.value = '';
			box.innerHTML = empty;
			pick.textContent = txtPick;
			clear.hidden = true;
		} );
	} )();
	</script>
	<?php
}

/**
 * Loqo və sayt ünvanını saxlayır.
 *
 * @param int $post_id Müştəri.
 */
function fixit_save_client( $post_id ) {
	if ( ! isset( $_POST['fixit_client_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fixit_client_nonce'] ) ), 'fixit_save_client' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['fixit_client_logo'] ) ) {
		$logo = absint( $_POST['fixit_client_logo'] );
		if ( $logo && wp_attachment_is_image( $logo ) ) {
			set_post_thumbnail( $post_id, $logo );
		} else {
			delete_post_thumbnail( $post_id );
		}
	}

	if ( isset( $_POST['fixit_client_url'] ) ) {
		$url = trim( sanitize_text_field( wp_unslash( $_POST['fixit_client_url'] ) ) );
		if ( $url && ! preg_match( '#^https?://#i', $url ) ) {
			$url = 'https://' . $url;
		}
		$url = $url ? esc_url_raw( $url, array( 'http', 'https' ) ) : '';
		if ( $url ) {
			update_post_meta( $post_id, '_fixit_client_url', $url );
		} else {
			delete_post_meta( $post_id, '_fixit_client_url' );
		}
	}
}
add_action( 'save_post_fixit_client', 'fixit_save_client' );

/* Siyahıda sayt sütunu. */
add_filter(
	'manage_fixit_client_posts_columns',
	function ( $columns ) {
		$columns['fixit_site'] = __( 'Sayt', 'fixit' );
		return $columns;
	},
	20
);

add_action(
	'manage_fixit_client_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'fixit_site' !== $column ) {
			return;
		}
		$url = fixit_client_url( $post_id );
		if ( $url ) {
			printf(
				'<a href="%1$s" target="_blank" rel="noopener">%2$s</a>',
				esc_url( $url ),
				esc_html( preg_replace( '#^https?://(www\.)?#i', '', untrailingslashit( $url ) ) )
			);
		} else {
			echo '<span aria-hidden="true">-</span>';
		}
	},
	10,
	2
);
