<?php
/**
 * KO PARTS — поля двигателя в админке (без сторонних плагинов).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function koparts_engine_meta_fields() {
	return array(
		'_kp_code'         => array( 'label' => 'Код двигателя (например F8CV)', 'type' => 'text' ),
		'_kp_brand'        => array( 'label' => 'Бренд (Daewoo / Hyundai / KIA)', 'type' => 'text' ),
		'_kp_brand_color'  => array( 'label' => 'Цвет бренда (HEX, например #0f2c63)', 'type' => 'text' ),
		'_kp_cylinders'    => array( 'label' => 'Кол-во цилиндров', 'type' => 'text' ),
		'_kp_subtitle'     => array( 'label' => 'Подзаголовок (например «Бензиновый, 3 цилиндра, 51 л.с.»)', 'type' => 'text' ),
		'_kp_price'        => array( 'label' => 'Цена (строкой, например «65 000 ₽»)', 'type' => 'text' ),
		'_kp_volume_label' => array( 'label' => 'Объём для заголовка (например «0.8 литров», можно пусто)', 'type' => 'text' ),
		'_kp_stock_count'  => array( 'label' => 'Остаток на складе (число, 0 — не показывать)', 'type' => 'text' ),
		'_kp_features'     => array( 'label' => 'Особенности — по одной на строку', 'type' => 'textarea', 'rows' => 4 ),
		'_kp_fits'         => array( 'label' => 'Подходит на — по одной модели на строку', 'type' => 'textarea', 'rows' => 4 ),
		'_kp_specs'        => array( 'label' => 'Характеристики — строка вида «Метка | Значение»', 'type' => 'textarea', 'rows' => 10 ),
		'_kp_applications' => array( 'label' => 'Применяется на — строка вида «Модель | Годы»', 'type' => 'textarea', 'rows' => 5 ),
		'_kp_faq'          => array( 'label' => 'FAQ — строка вида «Вопрос | Ответ»', 'type' => 'textarea', 'rows' => 6 ),
		'_kp_variants'     => array( 'label' => 'Варианты исполнения (JSON, можно пусто)', 'type' => 'textarea', 'rows' => 8 ),
		'_kp_reviews'      => array( 'label' => 'Отзывы (JSON, можно пусто)', 'type' => 'textarea', 'rows' => 8 ),
	);
}

function koparts_add_engine_meta_box() {
	add_meta_box( 'koparts_engine_data', 'Данные двигателя', 'koparts_render_engine_meta_box', 'engine', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'koparts_add_engine_meta_box' );

function koparts_render_engine_meta_box( $post ) {
	wp_nonce_field( 'koparts_engine_save', 'koparts_engine_nonce' );
	echo '<style>.kp-field{margin-bottom:14px}.kp-field label{display:block;font-weight:600;margin-bottom:4px}.kp-field input[type=text],.kp-field textarea{width:100%}</style>';
	foreach ( koparts_engine_meta_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<div class="kp-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label>';
		if ( 'textarea' === $field['type'] ) {
			$rows = isset( $field['rows'] ) ? (int) $field['rows'] : 4;
			echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="' . $rows . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" />';
		}
		echo '</div>';
	}
	echo '<p style="color:#666">Описание двигателя редактируется в основном поле контента выше. Slug записи = адрес страницы /engines/{slug}/.</p>';
}

function koparts_save_engine_meta( $post_id ) {
	if ( ! isset( $_POST['koparts_engine_nonce'] ) || ! wp_verify_nonce( $_POST['koparts_engine_nonce'], 'koparts_engine_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( koparts_engine_meta_fields() as $key => $field ) {
		if ( isset( $_POST[ $key ] ) ) {
			$raw = wp_unslash( $_POST[ $key ] );
			if ( 'textarea' === $field['type'] ) {
				update_post_meta( $post_id, $key, sanitize_textarea_field( $raw ) );
			} else {
				update_post_meta( $post_id, $key, sanitize_text_field( $raw ) );
			}
		}
	}
}
add_action( 'save_post_engine', 'koparts_save_engine_meta' );
