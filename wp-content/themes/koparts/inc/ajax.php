<?php
/**
 * KO PARTS — приём заявок и заказов (перенос public/api/*.php на admin-ajax + wp_mail).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * JSON-тело запроса.
 */
function koparts_read_json_body() {
	$body = file_get_contents( 'php://input' );
	$data = json_decode( $body, true );
	return is_array( $data ) ? $data : array();
}

/**
 * Резервная копия в uploads, если письмо не ушло.
 */
function koparts_backup_submission( $filename, $entry ) {
	$uploads = wp_upload_dir();
	$file    = trailingslashit( $uploads['basedir'] ) . $filename;
	$list    = array();
	if ( file_exists( $file ) ) {
		$list = json_decode( file_get_contents( $file ), true );
		if ( ! is_array( $list ) ) {
			$list = array();
		}
	}
	$list[] = $entry;
	@file_put_contents( $file, wp_json_encode( $list, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) );
}

/**
 * Заявка с формы «Оставить заявку» (имя, телефон, комментарий).
 */
function koparts_ajax_send_request() {
	$data = koparts_read_json_body();

	$phone = isset( $data['phone'] ) ? trim( wp_strip_all_tags( $data['phone'] ) ) : '';
	if ( '' === $phone ) {
		wp_send_json( array( 'ok' => false, 'error' => 'Телефон обязателен' ), 400 );
	}
	$name    = isset( $data['name'] ) ? trim( wp_strip_all_tags( $data['name'] ) ) : '';
	$comment = isset( $data['comment'] ) ? trim( wp_strip_all_tags( $data['comment'] ) ) : '';

	$subject = "Заявка с сайта: {$name} — {$phone}";

	$name_safe    = esc_html( $name ? $name : 'Не указано' );
	$phone_safe   = esc_html( $phone );
	$comment_safe = esc_html( $comment ? $comment : 'Нет' );
	$date_now     = date_i18n( 'd.m.Y H:i' );
	$site_url     = home_url( '/' );

	$message = <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"></head>
<body style="margin:0; padding:0; background:#f4f5f7; font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f5f7; padding:30px 0;">
<tr><td align="center">
	<table width="540" cellpadding="0" cellspacing="0" style="background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08);">
		<tr>
			<td style="background:linear-gradient(135deg,#1a1a2e,#16213e); padding:32px 40px; text-align:center;">
				<div style="font-size:26px; font-weight:700; color:#E74C3C; letter-spacing:1px;">KO<span style="color:#fff;">PARTS</span></div>
				<div style="font-size:13px; color:#8899aa; margin-top:6px;">Детали для корейских автомобилей</div>
			</td>
		</tr>
		<tr>
			<td style="padding:36px 40px 0; text-align:center;">
				<div style="width:64px; height:64px; background:#E74C3C; border-radius:50%; display:inline-block; line-height:64px; font-size:32px;">📞</div>
				<h2 style="margin:20px 0 4px; font-size:22px; color:#1a1a2e;">Новая заявка с сайта</h2>
				<p style="margin:0; font-size:13px; color:#999;">{$date_now}</p>
			</td>
		</tr>
		<tr>
			<td style="padding:24px 40px 0;">
				<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fb; border-radius:10px;">
					<tr>
						<td style="padding:16px 20px;" width="50%">
							<div style="font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Имя</div>
							<div style="font-size:16px; font-weight:600; color:#1a1a2e;">{$name_safe}</div>
						</td>
						<td style="padding:16px 20px;" width="50%">
							<div style="font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Телефон</div>
							<div style="font-size:16px; font-weight:600; color:#1a1a2e;">📞 <a href="tel:{$phone_safe}" style="color:#1a1a2e; text-decoration:none;">{$phone_safe}</a></div>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td style="padding:20px 40px 4px;">
				<div style="font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Комментарий</div>
				<table width="100%" cellpadding="0" cellspacing="0" style="background:#FFF9E6; border-radius:8px;">
					<tr><td style="padding:16px 20px; font-size:14px; color:#B8860B; line-height:1.6;">📝 {$comment_safe}</td></tr>
				</table>
			</td>
		</tr>
		<tr>
			<td style="padding:24px 40px 6px; text-align:center;">
				<a href="tel:{$phone_safe}" style="display:inline-block; background:#E74C3C; color:#fff; font-size:16px; font-weight:700; text-decoration:none; padding:14px 40px; border-radius:10px;">📞 Позвонить клиенту</a>
			</td>
		</tr>
		<tr>
			<td style="padding:20px 40px 32px; text-align:center;">
				<div style="font-size:12px; color:#aaa; border-top:1px solid #eee; padding-top:16px;">Заявка отправлена автоматически с сайта<br><a href="{$site_url}" style="color:#E74C3C; text-decoration:none; font-weight:600;">koparts.ru</a></div>
			</td>
		</tr>
	</table>
</td></tr>
</table>
</body>
</html>
HTML;

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	$sent    = wp_mail( KOPARTS_ORDER_EMAIL, $subject, $message, $headers );

	if ( ! $sent ) {
		koparts_backup_submission(
			'koparts-requests-backup.json',
			array(
				'date'    => current_time( 'mysql' ),
				'name'    => $name,
				'phone'   => $phone,
				'comment' => $comment,
			)
		);
	}

	wp_send_json( array( 'ok' => true ) );
}
add_action( 'wp_ajax_koparts_send_request', 'koparts_ajax_send_request' );
add_action( 'wp_ajax_nopriv_koparts_send_request', 'koparts_ajax_send_request' );

/**
 * Заказ из корзины.
 */
function koparts_ajax_send_order() {
	$data = koparts_read_json_body();

	$name  = isset( $data['name'] ) ? trim( wp_strip_all_tags( $data['name'] ) ) : '';
	$phone = isset( $data['phone'] ) ? trim( wp_strip_all_tags( $data['phone'] ) ) : '';
	$city  = isset( $data['city'] ) ? trim( wp_strip_all_tags( $data['city'] ) ) : '';
	if ( '' === $name || '' === $phone || '' === $city ) {
		wp_send_json( array( 'ok' => false, 'error' => 'Заполните обязательные поля' ), 400 );
	}

	$delivery    = isset( $data['delivery'] ) ? trim( wp_strip_all_tags( $data['delivery'] ) ) : 'tk';
	$extras      = isset( $data['extras'] ) ? trim( wp_strip_all_tags( $data['extras'] ) ) : '';
	$items       = ( isset( $data['items'] ) && is_array( $data['items'] ) ) ? $data['items'] : array();
	$item_count  = isset( $data['itemCount'] ) ? (int) $data['itemCount'] : 0;
	$total_price = isset( $data['totalPrice'] ) ? trim( wp_strip_all_tags( $data['totalPrice'] ) ) : '';

	$delivery_labels = array(
		'tk'       => 'ТК (любая)',
		'pek'      => 'ПЭК',
		'delovye'  => 'Деловые линии',
		'energiya' => 'Энергия',
		'pickup'   => 'Самовывоз (Москва)',
	);
	$delivery_label = isset( $delivery_labels[ $delivery ] ) ? $delivery_labels[ $delivery ] : $delivery;

	$items_html = '';
	$clean_items = array();
	foreach ( $items as $i => $item ) {
		$ititle = esc_html( trim( wp_strip_all_tags( isset( $item['title'] ) ? $item['title'] : '' ) ) );
		$icode  = esc_html( trim( wp_strip_all_tags( isset( $item['code'] ) ? $item['code'] : '' ) ) );
		$iqty   = (int) ( isset( $item['quantity'] ) ? $item['quantity'] : 1 );
		$iprice = esc_html( trim( wp_strip_all_tags( isset( $item['price'] ) ? $item['price'] : '' ) ) );
		$clean_items[] = array( 'title' => $ititle, 'code' => $icode, 'quantity' => $iqty, 'price' => $iprice );
		$items_html .= "<tr>
			<td style=\"padding:12px 16px; border-bottom:1px solid #eee; font-size:14px; color:#333;\"><strong>{$ititle}</strong><br><span style=\"color:#888; font-size:12px;\">Код: {$icode}</span></td>
			<td style=\"padding:12px 8px; text-align:center; border-bottom:1px solid #eee; font-size:14px; color:#555;\">×{$iqty}</td>
			<td style=\"padding:12px 16px; text-align:right; border-bottom:1px solid #eee; font-size:14px; font-weight:600; color:#E74C3C;\">{$iprice}</td>
		</tr>";
	}

	$extras_html = '';
	if ( $extras ) {
		$extras_safe = esc_html( $extras );
		$extras_html = "<tr><td colspan=\"3\" style=\"padding:16px; background:#FFF9E6; border-radius:6px;\"><span style=\"font-size:13px; color:#B8860B;\">📝 {$extras_safe}</span></td></tr>";
	}

	$name_safe  = esc_html( $name );
	$phone_safe = esc_html( $phone );
	$city_safe  = esc_html( $city );
	$dl_safe    = esc_html( $delivery_label );
	$total_safe = esc_html( $total_price );
	$date_now   = date_i18n( 'd.m.Y H:i' );
	$site_url   = home_url( '/' );

	$subject = "Новый заказ: {$name} из {$city} — {$total_price}";

	$message = <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"></head>
<body style="margin:0; padding:0; background:#f4f5f7; font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f5f7; padding:30px 0;">
<tr><td align="center">
	<table width="600" cellpadding="0" cellspacing="0" style="background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08);">
		<tr>
			<td style="background:linear-gradient(135deg,#1a1a2e,#16213e); padding:32px 40px; text-align:center;">
				<div style="font-size:26px; font-weight:700; color:#E74C3C; letter-spacing:1px;">KO<span style="color:#fff;">PARTS</span></div>
				<div style="font-size:13px; color:#8899aa; margin-top:6px;">Детали для корейских автомобилей</div>
			</td>
		</tr>
		<tr>
			<td style="padding:36px 40px 0; text-align:center;">
				<div style="width:64px; height:64px; background:#E74C3C; border-radius:50%; display:inline-block; line-height:64px; font-size:32px;">🛒</div>
				<h2 style="margin:20px 0 4px; font-size:22px; color:#1a1a2e;">Новый заказ</h2>
				<p style="margin:0; font-size:13px; color:#999;">{$date_now}</p>
			</td>
		</tr>
		<tr>
			<td style="padding:24px 40px 0;">
				<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fb; border-radius:10px;">
					<tr>
						<td style="padding:16px 20px; width:50%; vertical-align:top;">
							<div style="font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Покупатель</div>
							<div style="font-size:16px; font-weight:600; color:#1a1a2e;">{$name_safe}</div>
						</td>
						<td style="padding:16px 20px; width:50%; vertical-align:top;">
							<div style="font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Телефон</div>
							<div style="font-size:16px; font-weight:600; color:#1a1a2e;">📞 {$phone_safe}</div>
						</td>
					</tr>
					<tr>
						<td style="padding:0 20px 16px;">
							<div style="font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Город</div>
							<div style="font-size:15px; font-weight:600; color:#1a1a2e;">🏙 {$city_safe}</div>
						</td>
						<td style="padding:0 20px 16px;">
							<div style="font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Доставка</div>
							<div style="font-size:15px; font-weight:600; color:#1a1a2e;">🚚 {$dl_safe}</div>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td style="padding:28px 40px 12px;">
				<h3 style="margin:0 0 16px; font-size:16px; color:#1a1a2e;">📦 Товары в заказе ({$item_count})</h3>
				<table width="100%" cellpadding="0" cellspacing="0">
					<thead>
						<tr>
							<td style="padding:10px 16px; font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; background:#f8f9fb; border-radius:6px 0 0 6px;">Товар</td>
							<td style="padding:10px 8px; font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; text-align:center; background:#f8f9fb;">Кол-во</td>
							<td style="padding:10px 16px; font-size:11px; color:#999; text-transform:uppercase; letter-spacing:1px; text-align:right; background:#f8f9fb; border-radius:0 6px 6px 0;">Цена</td>
						</tr>
					</thead>
					<tbody>{$items_html}</tbody>
				</table>
				{$extras_html}
			</td>
		</tr>
		<tr>
			<td style="padding:20px 40px 12px;">
				<table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a2e; border-radius:10px;">
					<tr>
						<td style="padding:18px 24px; text-align:center;">
							<div style="font-size:12px; color:#8899aa; text-transform:uppercase; letter-spacing:1px;">Сумма заказа</div>
							<div style="font-size:28px; font-weight:700; color:#E74C3C; margin-top:4px;">{$total_safe}</div>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td style="padding:20px 40px 32px; text-align:center;">
				<div style="font-size:12px; color:#aaa; border-top:1px solid #eee; padding-top:16px;">Отправлено автоматически с сайта<br><a href="{$site_url}" style="color:#E74C3C; text-decoration:none; font-weight:600;">koparts.ru</a></div>
			</td>
		</tr>
	</table>
</td></tr>
</table>
</body>
</html>
HTML;

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	$sent    = wp_mail( KOPARTS_ORDER_EMAIL, $subject, $message, $headers );

	if ( ! $sent ) {
		koparts_backup_submission(
			'koparts-orders-backup.json',
			array(
				'date'      => current_time( 'mysql' ),
				'name'      => $name,
				'phone'     => $phone,
				'city'      => $city,
				'delivery'  => $delivery_label,
				'extras'    => $extras,
				'total'     => $total_price,
				'items'     => $clean_items,
				'itemCount' => $item_count,
			)
		);
	}

	wp_send_json( array( 'ok' => true ) );
}
add_action( 'wp_ajax_koparts_send_order', 'koparts_ajax_send_order' );
add_action( 'wp_ajax_nopriv_koparts_send_order', 'koparts_ajax_send_order' );
