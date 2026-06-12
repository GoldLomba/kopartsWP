<?php
/**
 * KO PARTS — хелперы данных и SVG-иконки.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL ассета темы.
 */
function koparts_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * URL картинки двигателя по коду.
 */
function koparts_engine_image( $code ) {
	$map = array(
		'F8CV'   => 'img/engine-f8cv.webp',
		'A15SMS' => 'img/engine-a15sms.webp',
		'A15MF'  => 'img/engine-a15mf.webp',
		'G4EE'   => 'img/engine-g4ee.webp',
	);
	$file = isset( $map[ $code ] ) ? $map[ $code ] : 'img/engine.webp';
	return koparts_asset( $file );
}

/**
 * Разбор textarea «по строке на элемент».
 */
function koparts_parse_lines( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$out   = array();
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' !== $line ) {
			$out[] = $line;
		}
	}
	return $out;
}

/**
 * Разбор textarea «Метка | Значение» в массив пар.
 */
function koparts_parse_pairs( $raw, $key_a, $key_b ) {
	$out = array();
	foreach ( koparts_parse_lines( $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $parts ) === 2 ) {
			$out[] = array(
				$key_a => $parts[0],
				$key_b => $parts[1],
			);
		}
	}
	return $out;
}

/**
 * Данные двигателя в формате, повторяющем Engine из React-версии.
 */
function koparts_get_engine( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || 'engine' !== $post->post_type ) {
		return null;
	}

	$variants = json_decode( (string) get_post_meta( $post_id, '_kp_variants', true ), true );
	$reviews  = json_decode( (string) get_post_meta( $post_id, '_kp_reviews', true ), true );

	return array(
		'id'          => $post_id,
		'slug'        => $post->post_name,
		'url'         => get_permalink( $post ),
		'code'        => (string) get_post_meta( $post_id, '_kp_code', true ),
		'brand'       => (string) get_post_meta( $post_id, '_kp_brand', true ),
		'brandColor'  => (string) get_post_meta( $post_id, '_kp_brand_color', true ),
		'cylinders'   => (int) get_post_meta( $post_id, '_kp_cylinders', true ),
		'title'       => $post->post_title,
		'subtitle'    => (string) get_post_meta( $post_id, '_kp_subtitle', true ),
		'price'       => (string) get_post_meta( $post_id, '_kp_price', true ),
		'volumeLabel' => (string) get_post_meta( $post_id, '_kp_volume_label', true ),
		'stockCount'  => (int) get_post_meta( $post_id, '_kp_stock_count', true ),
		'description' => trim( wp_strip_all_tags( $post->post_content ) ),
		'features'    => koparts_parse_lines( get_post_meta( $post_id, '_kp_features', true ) ),
		'fits'        => koparts_parse_lines( get_post_meta( $post_id, '_kp_fits', true ) ),
		'specs'       => koparts_parse_pairs( get_post_meta( $post_id, '_kp_specs', true ), 'label', 'value' ),
		'applications' => koparts_parse_pairs( get_post_meta( $post_id, '_kp_applications', true ), 'model', 'years' ),
		'faq'         => koparts_parse_pairs( get_post_meta( $post_id, '_kp_faq', true ), 'q', 'a' ),
		'variants'    => is_array( $variants ) ? $variants : array(),
		'reviews'     => is_array( $reviews ) ? $reviews : array(),
	);
}

/**
 * Все двигатели (в порядке menu_order).
 */
function koparts_engines() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$posts = get_posts(
		array(
			'post_type'      => 'engine',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);
	$cache = array();
	foreach ( $posts as $post ) {
		$cache[] = koparts_get_engine( $post->ID );
	}
	return $cache;
}

/**
 * Двигатель по slug.
 */
function koparts_find_engine( $slug ) {
	foreach ( koparts_engines() as $engine ) {
		if ( $engine['slug'] === $slug ) {
			return $engine;
		}
	}
	return null;
}

/**
 * Компактные данные двигателей для JS (поиск, проверка совместимости, корзина).
 */
function koparts_engines_for_js() {
	$out = array();
	foreach ( koparts_engines() as $e ) {
		$out[] = array(
			'slug'         => $e['slug'],
			'url'          => $e['url'],
			'code'         => $e['code'],
			'title'        => $e['title'],
			'brand'        => $e['brand'],
			'brandColor'   => $e['brandColor'],
			'subtitle'     => $e['subtitle'],
			'price'        => $e['price'],
			'volumeLabel'  => $e['volumeLabel'],
			'fits'         => $e['fits'],
			'applications' => $e['applications'],
		);
	}
	return $out;
}

/* ── SVG-иконки (повторяют React-компоненты) ───────────────────────────── */

function koparts_icon_phone( $class = 'w-5 h-5', $stroke_width = '2' ) {
	return '<svg class="' . esc_attr( $class ) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="' . esc_attr( $stroke_width ) . '"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>';
}

function koparts_icon_telegram( $class = 'w-5 h-5' ) {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.16.16-.295.295-.6.295l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.658-.643.136-.953l11.566-4.458c.538-.196 1.006.128.832.939z" /></svg>';
}

function koparts_max_icon( $class = 'w-5 h-5 rounded' ) {
	return '<img src="' . esc_url( koparts_asset( 'img/max-icon.webp' ) ) . '" alt="MAX" loading="lazy" class="' . esc_attr( $class ) . '" />';
}

function koparts_icon_check( $class = 'w-4 h-4 text-green flex-shrink-0 mt-0.5' ) {
	return '<svg class="' . esc_attr( $class ) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
}

function koparts_icon_chevron_right( $class = 'w-4 h-4' ) {
	return '<svg class="' . esc_attr( $class ) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>';
}

function koparts_icon_cart( $class = 'w-5 h-5', $stroke_width = '1.8' ) {
	return '<svg class="' . esc_attr( $class ) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="' . esc_attr( $stroke_width ) . '"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" /></svg>';
}

/**
 * Звёзды рейтинга (как компонент Stars).
 */
function koparts_stars( $rating, $star_class = 'w-5 h-5' ) {
	$html = '<div class="inline-flex items-center gap-0.5" aria-label="Рейтинг ' . esc_attr( $rating ) . ' из 5">';
	for ( $i = 0; $i < 5; $i++ ) {
		$color = $i < $rating ? 'text-yellow-400' : 'text-border';
		$html .= '<svg class="' . esc_attr( $star_class . ' ' . $color ) . '" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>';
	}
	return $html . '</div>';
}

/**
 * Кнопки «Позвонить / Telegram / MAX» — повторяющийся блок.
 * $variants: массив настроек каждой кнопки не нужен — есть готовые наборы в шаблонах.
 */
function koparts_tel_href() {
	return 'tel:' . KOPARTS_PHONE;
}
