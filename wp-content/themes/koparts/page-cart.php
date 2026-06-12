<?php
/**
 * Корзина (перенос CartPage.tsx). Содержимое строит JS из localStorage.
 */
get_header();
?>
<section class="bg-bg-light py-10 md:py-14" id="kp-cart-page">
	<div class="max-w-4xl mx-auto px-4">
		<!-- Успешная отправка -->
		<div id="kp-cart-success" class="hidden bg-white py-10 md:py-16 rounded-2xl text-center">
			<div class="text-5xl mb-5">✅</div>
			<h1 class="text-2xl md:text-3xl font-extrabold text-text">Заявка отправлена</h1>
			<p class="text-text-secondary mt-3 text-base">Менеджер свяжется с вами в ближайшее время для уточнения деталей.</p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mt-8 inline-flex items-center gap-2 bg-primary text-white font-semibold px-6 py-3 rounded-xl hover:bg-primary-dark transition">← Вернуться в каталог</a>
		</div>

		<div id="kp-cart-main">
			<h1 class="text-2xl md:text-3xl font-extrabold text-text">Корзина</h1>

			<!-- Пустая корзина -->
			<div id="kp-cart-empty" class="hidden bg-white border border-border rounded-2xl p-10 text-center mt-6">
				<div class="text-4xl mb-4">🛒</div>
				<p class="text-text-secondary text-lg">Корзина пуста</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mt-5 inline-flex items-center gap-2 bg-primary text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-primary-dark transition">← Перейти в каталог</a>
			</div>

			<!-- Товары + оформление -->
			<div id="kp-cart-content" class="hidden grid md:grid-cols-5 gap-6 mt-6">
				<div class="md:col-span-3 space-y-3">
					<div id="kp-cart-items"></div>
					<button type="button" id="kp-cart-clear" class="text-sm text-red-500 hover:underline mt-2 inline-block">Очистить корзину</button>
				</div>

				<div class="md:col-span-2">
					<form id="kp-cart-form" class="bg-white border border-border rounded-2xl p-6 sticky top-24">
						<h2 class="text-lg font-extrabold text-text mb-4">Оформление заказа</h2>

						<div id="kp-cart-error" class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-2.5 hidden"></div>

						<div class="space-y-3">
							<div>
								<label for="cart-name" class="block text-sm font-semibold text-text mb-1">Имя <span class="text-red-500">*</span></label>
								<input id="cart-name" type="text" placeholder="Ваше имя" class="w-full border border-border rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
							</div>

							<div>
								<label for="cart-phone" class="block text-sm font-semibold text-text mb-1">Телефон <span class="text-red-500">*</span></label>
								<input id="cart-phone" type="tel" placeholder="+7 (___) ___-__-__" class="w-full border border-border rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
							</div>

							<div>
								<label for="cart-city" class="block text-sm font-semibold text-text mb-1">Город доставки <span class="text-red-500">*</span></label>
								<input id="cart-city" type="text" placeholder="Москва" class="w-full border border-border rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
							</div>

							<div>
								<label for="cart-delivery" class="block text-sm font-semibold text-text mb-1">Способ доставки</label>
								<select id="cart-delivery" class="w-full border border-border rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary bg-white">
									<option value="tk">ТК (любая)</option>
									<option value="pek">ПЭК</option>
									<option value="delovye">Деловые линии</option>
									<option value="energiya">Энергия</option>
									<option value="pickup">Самовывоз (Москва)</option>
								</select>
							</div>

							<div>
								<label for="cart-extras" class="block text-sm font-semibold text-text mb-1">Комментарий</label>
								<textarea id="cart-extras" placeholder="Марка и модель авто, VIN, пожелания..." rows="3" class="w-full border border-border rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary resize-none"></textarea>
							</div>
						</div>

						<div class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between">
							<span class="text-sm font-semibold text-text">Итого</span>
							<span class="text-xl font-extrabold text-primary" id="kp-cart-total"></span>
						</div>
						<p class="text-xs text-text-secondary mt-1" id="kp-cart-count-note"></p>

						<div class="flex items-start gap-2 mt-4">
							<input id="cart-agree" type="checkbox" class="mt-0.5 w-4 h-4 rounded border-border text-primary focus:ring-primary/30 flex-shrink-0" />
							<label for="cart-agree" class="text-xs text-text-secondary leading-relaxed">
								Я даю согласие на обработку моих персональных данных в соответствии с
								<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" target="_blank" class="text-primary underline hover:text-primary-dark transition">Политикой конфиденциальности</a>
							</label>
						</div>

						<button type="submit" id="kp-cart-submit" disabled class="mt-5 w-full inline-flex items-center justify-center gap-2 bg-primary text-white font-bold px-5 py-3 rounded-xl hover:bg-primary-dark transition disabled:opacity-60">
							<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
							<span id="kp-cart-submit-label">Отправить заявку</span>
						</button>
					</form>
				</div>
			</div>
		</div>

		<!-- Подтверждение очистки -->
		<div id="kp-clear-modal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/40 backdrop-blur-sm">
			<div class="bg-white rounded-2xl shadow-xl p-6 mx-4 max-w-sm w-full">
				<h3 class="text-lg font-extrabold text-text">Очистить корзину?</h3>
				<p class="text-sm text-text-secondary mt-2">Все товары будут удалены из корзины. Это действие нельзя отменить.</p>
				<div class="flex gap-3 mt-5">
					<button type="button" id="kp-clear-cancel" class="flex-1 px-4 py-2.5 rounded-xl border border-border text-text font-semibold text-sm hover:bg-bg-light transition">Отмена</button>
					<button type="button" id="kp-clear-confirm" class="flex-1 px-4 py-2.5 rounded-xl bg-red-500 text-white font-semibold text-sm hover:bg-red-600 transition">Очистить</button>
				</div>
			</div>
		</div>
	</div>

	<!-- Шаблон строки товара -->
	<template id="kp-cart-item-tpl">
		<div class="bg-white border border-border rounded-2xl p-5" data-item>
			<div class="flex items-center gap-4">
				<div class="flex-1 min-w-0">
					<p class="font-bold text-text" data-item-title></p>
					<p class="text-sm text-text-secondary" data-item-meta></p>
				</div>
				<p class="text-lg font-extrabold text-primary flex-shrink-0" data-item-price></p>
				<button type="button" data-item-remove class="w-9 h-9 flex items-center justify-center rounded-full bg-red-50 text-red-500 hover:bg-red-100 transition flex-shrink-0" aria-label="Удалить товар">
					<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
				</button>
			</div>

			<div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100">
				<span class="text-xs text-text-secondary uppercase tracking-wide font-semibold">Количество</span>
				<div class="flex items-center gap-2">
					<button type="button" data-item-minus class="w-8 h-8 flex items-center justify-center rounded-lg border border-border text-text-secondary hover:bg-bg-light transition" aria-label="Уменьшить количество">
						<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
					</button>
					<span class="w-10 text-center font-bold text-text text-sm select-none" data-item-qty></span>
					<button type="button" data-item-plus class="w-8 h-8 flex items-center justify-center rounded-lg border border-border text-text-secondary hover:bg-bg-light transition" aria-label="Увеличить количество">
						<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" /></svg>
					</button>
				</div>
			</div>
		</div>
	</template>
</section>
<?php get_footer(); ?>
