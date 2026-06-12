<?php
/**
 * KO PARTS — функции темы.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KOPARTS_VERSION', '1.0.0' );
define( 'KOPARTS_PHONE', '+79382060824' );
define( 'KOPARTS_PHONE_DISPLAY', '+7 (938) 206-08-24' );
define( 'KOPARTS_TELEGRAM_URL', 'https://t.me/+79382060824' );
define( 'KOPARTS_MAX_URL', 'https://max.ru/u/f9LHodD0cOLqAXpgA53WqMtakiGF0eK1GAp67QiTkmHbtmUjt9s7_BVCaEo' );
define( 'KOPARTS_ORDER_EMAIL', 'zakaz@koautoparts.ru' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/meta-boxes.php';
require_once get_template_directory() . '/inc/import.php';
require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/schema.php';

/**
 * Поддержка возможностей темы.
 */
function koparts_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'koparts_setup' );

/**
 * Тип записи «Двигатель» — URL вида /engines/{slug}/.
 */
function koparts_register_engine_cpt() {
	register_post_type(
		'engine',
		array(
			'labels'       => array(
				'name'          => 'Двигатели',
				'singular_name' => 'Двигатель',
				'add_new'       => 'Добавить двигатель',
				'add_new_item'  => 'Новый двигатель',
				'edit_item'     => 'Редактировать двигатель',
				'menu_name'     => 'Двигатели',
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'engines',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-car',
			'supports'     => array( 'title', 'editor' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'koparts_register_engine_cpt' );

/**
 * Подключение стилей и скриптов.
 */
function koparts_enqueue_assets() {
	wp_enqueue_style(
		'koparts-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'koparts-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		KOPARTS_VERSION
	);
	wp_enqueue_script(
		'koparts-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		KOPARTS_VERSION,
		true
	);
	wp_localize_script(
		'koparts-main',
		'KOPARTS',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'homeUrl'    => home_url( '/' ),
			'cartUrl'    => home_url( '/cart/' ),
			'engines'    => koparts_engines_for_js(),
			'isEngine'   => is_singular( 'engine' ),
			'engineSlug' => is_singular( 'engine' ) ? get_post_field( 'post_name', get_queried_object_id() ) : '',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'koparts_enqueue_assets' );

/**
 * Яндекс.Метрика в <head>.
 */
function koparts_yandex_metrika() {
	?>
	<!-- Yandex.Metrika counter -->
	<script type="text/javascript">
		(function(m,e,t,r,i,k,a){
			m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
			m[i].l=1*new Date();
			for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
			k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
		})(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=109129811', 'ym');

		ym(109129811, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
	</script>
	<!-- /Yandex.Metrika counter -->
	<?php
}
add_action( 'wp_head', 'koparts_yandex_metrika', 1 );

/**
 * Meta description на главной.
 */
function koparts_meta_description() {
	if ( is_front_page() ) {
		echo '<meta name="description" content="Продажа новых двигателей Daewoo, Hyundai, KIA с заводской гарантией. Daewoo Matiz/Nexia/Lanos, Hyundai Solaris/Accent, KIA Rio/Cerato/Sportage. Проверка перед отправкой, доставка по всей России." />' . "\n";
	} elseif ( is_singular( 'engine' ) ) {
		$engine = koparts_get_engine( get_queried_object_id() );
		if ( $engine && ! empty( $engine['description'] ) ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $engine['description'] ) ) . '" />' . "\n";
		}
	} elseif ( is_singular( 'post' ) ) {
		$excerpt = get_the_excerpt( get_queried_object_id() );
		if ( $excerpt ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $excerpt ) ) . '" />' . "\n";
		}
	}
}
add_action( 'wp_head', 'koparts_meta_description', 2 );

/**
 * Заголовок документа как в React-версии.
 */
function koparts_document_title( $title ) {
	if ( is_front_page() ) {
		return 'КорПартс — Новые двигатели Daewoo, Hyundai, KIA | Доставка по России';
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'koparts_document_title' );

/**
 * Ссылка на карту сайта в robots.txt (карту WP генерирует сам: /wp-sitemap.xml).
 */
function koparts_robots_txt( $output ) {
	return $output . "\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
}
add_filter( 'robots_txt', 'koparts_robots_txt' );
