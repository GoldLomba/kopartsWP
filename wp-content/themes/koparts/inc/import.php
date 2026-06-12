<?php
/**
 * KO PARTS — одноразовый импорт контента при активации темы:
 * двигатели, статьи блога, служебные страницы, настройки.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function koparts_run_import() {
	if ( get_option( 'koparts_imported' ) ) {
		return;
	}

	koparts_import_engines();
	koparts_import_blog();
	koparts_create_pages();
	koparts_cleanup_defaults();

	// ЧПУ: записи блога живут на /blog/{slug}/.
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/blog/%postname%/' );
	flush_rewrite_rules();

	update_option( 'koparts_imported', 1 );
}
add_action( 'after_switch_theme', 'koparts_run_import' );

/**
 * Импорт двигателей из data/engines.json.
 */
function koparts_import_engines() {
	$file = get_template_directory() . '/data/engines.json';
	if ( ! file_exists( $file ) ) {
		return;
	}
	$engines = json_decode( file_get_contents( $file ), true );
	if ( ! is_array( $engines ) ) {
		return;
	}

	$order = 0;
	foreach ( $engines as $e ) {
		$existing = get_posts(
			array(
				'post_type' => 'engine',
				'name'      => $e['slug'],
				'fields'    => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'engine',
				'post_status'  => 'publish',
				'post_title'   => $e['title'],
				'post_name'    => $e['slug'],
				'post_content' => $e['description'],
				'menu_order'   => $order++,
			)
		);
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		update_post_meta( $post_id, '_kp_code', $e['code'] );
		update_post_meta( $post_id, '_kp_brand', $e['brand'] );
		update_post_meta( $post_id, '_kp_brand_color', $e['brandColor'] );
		update_post_meta( $post_id, '_kp_cylinders', $e['cylinders'] );
		update_post_meta( $post_id, '_kp_subtitle', $e['subtitle'] );
		update_post_meta( $post_id, '_kp_price', $e['price'] );
		update_post_meta( $post_id, '_kp_volume_label', isset( $e['volumeLabel'] ) ? $e['volumeLabel'] : '' );
		update_post_meta( $post_id, '_kp_stock_count', isset( $e['stockCount'] ) ? (int) $e['stockCount'] : 0 );
		update_post_meta( $post_id, '_kp_features', implode( "\n", $e['features'] ) );
		update_post_meta( $post_id, '_kp_fits', implode( "\n", $e['fits'] ) );

		$specs = array();
		foreach ( $e['specs'] as $s ) {
			$specs[] = $s['label'] . ' | ' . $s['value'];
		}
		update_post_meta( $post_id, '_kp_specs', implode( "\n", $specs ) );

		$apps = array();
		foreach ( $e['applications'] as $a ) {
			$apps[] = $a['model'] . ' | ' . $a['years'];
		}
		update_post_meta( $post_id, '_kp_applications', implode( "\n", $apps ) );

		if ( ! empty( $e['faq'] ) ) {
			$faq = array();
			foreach ( $e['faq'] as $f ) {
				$faq[] = $f['q'] . ' | ' . $f['a'];
			}
			update_post_meta( $post_id, '_kp_faq', implode( "\n", $faq ) );
		}

		if ( ! empty( $e['variants'] ) ) {
			update_post_meta( $post_id, '_kp_variants', wp_json_encode( $e['variants'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) );
		}
		if ( ! empty( $e['reviews'] ) ) {
			update_post_meta( $post_id, '_kp_reviews', wp_json_encode( $e['reviews'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) );
		}
	}
}

/**
 * Импорт статей блога из data/blog.json в обычные записи WP.
 */
function koparts_import_blog() {
	$file = get_template_directory() . '/data/blog.json';
	if ( ! file_exists( $file ) ) {
		return;
	}
	$posts = json_decode( file_get_contents( $file ), true );
	if ( ! is_array( $posts ) ) {
		return;
	}

	foreach ( $posts as $p ) {
		$existing = get_posts(
			array(
				'post_type' => 'post',
				'name'      => $p['slug'],
				'fields'    => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}

		$content = '';
		foreach ( $p['sections'] as $section ) {
			if ( ! empty( $section['heading'] ) ) {
				$content .= '<h2>' . esc_html( $section['heading'] ) . "</h2>\n";
			}
			$in_list = false;
			foreach ( $section['paragraphs'] as $paragraph ) {
				$is_bullet = 0 === strpos( $paragraph, '•' );
				if ( $is_bullet && ! $in_list ) {
					$content .= "<ul>\n";
					$in_list  = true;
				}
				if ( ! $is_bullet && $in_list ) {
					$content .= "</ul>\n";
					$in_list  = false;
				}
				if ( $is_bullet ) {
					$content .= '<li>' . esc_html( trim( substr( $paragraph, strlen( '•' ) ) ) ) . "</li>\n";
				} else {
					$content .= '<p>' . esc_html( $paragraph ) . "</p>\n";
				}
			}
			if ( $in_list ) {
				$content .= "</ul>\n";
			}
		}

		$post_date = koparts_parse_ru_date( $p['date'] );
		// Дата из будущего не должна отправлять запись в «Запланированные».
		if ( strtotime( $post_date ) > current_time( 'timestamp' ) ) {
			$post_date = current_time( 'mysql' );
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $p['title'],
				'post_name'    => $p['slug'],
				'post_content' => $content,
				'post_excerpt' => $p['description'],
				'post_date'    => $post_date,
			)
		);
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		if ( ! empty( $p['tags'] ) ) {
			wp_set_post_tags( $post_id, $p['tags'] );
		}
		if ( ! empty( $p['engineSlug'] ) ) {
			update_post_meta( $post_id, '_kp_engine_slug', $p['engineSlug'] );
		}
		if ( ! empty( $p['engineCode'] ) ) {
			update_post_meta( $post_id, '_kp_engine_code', $p['engineCode'] );
		}
	}
}

/**
 * «1 июня 2026» → «2026-06-01 10:00:00».
 */
function koparts_parse_ru_date( $date ) {
	$months = array(
		'января' => '01', 'февраля' => '02', 'марта' => '03', 'апреля' => '04',
		'мая' => '05', 'июня' => '06', 'июля' => '07', 'августа' => '08',
		'сентября' => '09', 'октября' => '10', 'ноября' => '11', 'декабря' => '12',
	);
	if ( preg_match( '/^(\d{1,2})\s+(\S+)\s+(\d{4})$/u', trim( $date ), $m ) && isset( $months[ $m[2] ] ) ) {
		return sprintf( '%s-%s-%02d 10:00:00', $m[3], $months[ $m[2] ], (int) $m[1] );
	}
	return current_time( 'mysql' );
}

/**
 * Служебные страницы + настройка главной и страницы блога.
 */
function koparts_create_pages() {
	$home_id = koparts_ensure_page( 'glavnaya', 'Главная', '' );
	$blog_id = koparts_ensure_page( 'blog', 'Блог', '' );
	koparts_ensure_page( 'cart', 'Корзина', '' );
	koparts_ensure_page( 'privacy', 'Политика обработки персональных данных', koparts_privacy_content() );
	koparts_ensure_page( 'oferta', 'Договор публичной оферты', koparts_oferta_content() );

	if ( $home_id && $blog_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
		update_option( 'page_for_posts', $blog_id );
	}
}

function koparts_ensure_page( $slug, $title, $content ) {
	$existing = get_posts(
		array(
			'post_type' => 'page',
			'name'      => $slug,
			'fields'    => 'ids',
		)
	);
	if ( $existing ) {
		return $existing[0];
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		)
	);
	return is_wp_error( $id ) ? 0 : $id;
}

/**
 * Удалить стандартные «Привет, мир!» и «Пример страницы»
 * (в локализованной установке slug кириллический, поэтому сравниваем по заголовку тоже).
 */
function koparts_cleanup_defaults() {
	$default_titles = array( 'Привет, мир!', 'Hello world!', 'Пример страницы', 'Sample Page' );
	$default_slugs  = array( 'hello-world', 'privet-mir', 'привет-мир', 'sample-page', 'primer-stranicy', 'пример-страницы' );

	$items = get_posts(
		array(
			'post_type'      => array( 'post', 'page' ),
			'posts_per_page' => -1,
		)
	);
	foreach ( $items as $item ) {
		$slug = urldecode( $item->post_name );
		if ( in_array( $item->post_title, $default_titles, true ) || in_array( $slug, $default_slugs, true ) ) {
			wp_trash_post( $item->ID );
		}
	}
}

/**
 * Текст политики конфиденциальности (перенос из PrivacyPage.tsx).
 */
function koparts_privacy_content() {
	return <<<'HTML'
<h2>1. Общие положения</h2>
<p>Настоящая Политика обработки персональных данных составлена в соответствии с требованиями Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных» и определяет порядок обработки персональных данных и меры по обеспечению безопасности персональных данных, принимаемые <strong>KO PARTS</strong> (далее — Оператор).</p>
<p>Оператор ставит своей важнейшей целью и условием осуществления своей деятельности соблюдение прав и свобод человека и гражданина при обработке его персональных данных, в том числе защиты прав на неприкосновенность частной жизни, личную и семейную тайну.</p>
<h2>2. Какие данные мы собираем</h2>
<p>Оператор может собирать следующие персональные данные Пользователя:</p>
<ul>
<li>Имя</li>
<li>Номер телефона</li>
<li>Город доставки</li>
<li>Комментарий к заказу (может содержать VIN, марку и модель автомобиля)</li>
</ul>
<p>Сбор данных осуществляется исключительно через формы на сайте koparts.ru при оформлении заявки или заказа.</p>
<h2>3. Цели обработки данных</h2>
<p>Персональные данные Пользователя обрабатываются в следующих целях:</p>
<ul>
<li>Оформление и обработка заказа на приобретение двигателей и сопутствующих товаров</li>
<li>Обратный звонок для консультации и уточнения деталей заказа</li>
<li>Отправка информации о статусе заказа и доставке</li>
</ul>
<h2>4. Способы и сроки обработки</h2>
<p>Обработка персональных данных осуществляется с использованием средств автоматизации и без таковых. Персональные данные хранятся на серверах, расположенных на территории Российской Федерации.</p>
<p>Срок хранения персональных данных ограничивается целью их сбора — данные хранятся в течение периода обработки заказа и до 3 (трёх) лет после его исполнения, если иное не предусмотрено законодательством РФ.</p>
<h2>5. Передача данных третьим лицам</h2>
<p>Оператор не передаёт персональные данные третьим лицам, за исключением случаев, когда это необходимо для исполнения заказа (например, передача контактных данных транспортной компании для организации доставки) или прямо предусмотрено законодательством РФ.</p>
<h2>6. Отзыв согласия</h2>
<p>Пользователь вправе в любой момент отозвать согласие на обработку персональных данных, направив письменное заявление на электронную почту Оператора или через форму обратной связи на сайте. После получения заявления Оператор прекращает обработку данных в течение 10 (десяти) рабочих дней.</p>
<h2>7. Контакты</h2>
<p><strong>KO PARTS</strong><br />Телефон: <a href="tel:+79382060824">+7 (938) 206-08-24</a><br />Сайт: koparts.ru</p>
<h2>8. Заключительные положения</h2>
<p>Настоящая Политика действует бессрочно до замены её новой версией. Актуальная версия всегда доступна на сайте koparts.ru/privacy. Оператор вправе вносить изменения в настоящую Политику без предварительного уведомления пользователей.</p>
HTML;
}

/**
 * Текст договора-оферты (перенос из OfertaPage.tsx).
 */
function koparts_oferta_content() {
	return <<<'HTML'
<h2>1. Термины и определения</h2>
<p><strong>Продавец</strong> — KO PARTS, осуществляющий продажу новых двигателей и сопутствующих товаров через сайт koparts.ru.</p>
<p><strong>Покупатель</strong> — физическое или юридическое лицо, акцептовавшее настоящую оферту путём оформления заказа на сайте.</p>
<p><strong>Товар</strong> — новые двигатели Daewoo, Hyundai, KIA и сопутствующие товары, представленные в каталоге сайта.</p>
<h2>2. Предмет договора</h2>
<p>Продавец обязуется передать в собственность Покупателя Товар, а Покупатель обязуется принять и оплатить Товар на условиях настоящего Договора. Настоящий Договор является публичной офертой в соответствии со ст. 437 ГК РФ. Акцептом оферты является оформление заказа Покупателем на сайте koparts.ru.</p>
<h2>3. Порядок оформления заказа</h2>
<ol>
<li>Покупатель выбирает интересующий Товар в каталоге и добавляет его в корзину.</li>
<li>Покупатель заполняет контактные данные (имя, телефон, город доставки) и отправляет заявку.</li>
<li>Менеджер Продавца связывается с Покупателем для подтверждения заказа, уточнения деталей и согласования окончательной стоимости с учётом доставки.</li>
</ol>
<h2>4. Цена и оплата</h2>
<p>Цены на Товар указаны в каталоге на сайте koparts.ru. Продавец оставляет за собой право изменять цены без предварительного уведомления. Окончательная цена заказа, включая стоимость доставки, согласовывается с менеджером Продавца при подтверждении заказа. Оплата производится в рублях РФ. Способы оплаты обсуждаются индивидуально при подтверждении заказа.</p>
<h2>5. Доставка</h2>
<p>Доставка осуществляется транспортными компаниями (ПЭК, Деловые линии, Энергия и др.) или самовывозом (Москва). Стоимость и сроки доставки рассчитываются индивидуально и согласовываются с Покупателем при подтверждении заказа.</p>
<h2>6. Гарантия и возврат</h2>
<p>На все новые двигатели предоставляется гарантия сроком 12 (двенадцать) месяцев с даты получения Товара. Гарантия распространяется на дефекты производственного характера при условии соблюдения правил установки и эксплуатации. Возврат Товара надлежащего качества возможен в течение 7 (семи) дней с даты получения при условии сохранения товарного вида и заводской упаковки. Возврат бракованного Товара осуществляется в соответствии с законодательством РФ о защите прав потребителей.</p>
<h2>7. Реквизиты продавца</h2>
<p><strong>KO PARTS</strong><br />Телефон: <a href="tel:+79382060824">+7 (938) 206-08-24</a><br />Сайт: koparts.ru</p>
<h2>8. Заключительные положения</h2>
<p>Настоящий Договор вступает в силу с момента акцепта Покупателем и действует до полного исполнения обязательств сторонами. Все споры решаются путём переговоров, а при невозможности урегулирования — в порядке, установленном законодательством РФ.</p>
HTML;
}
