<?php
/**
 * Проверка совместимости (перенос CompatibilityChecker.tsx). Результаты строит JS.
 */
?>
<section class="bg-white py-16 md:py-20">
	<div class="max-w-2xl mx-auto px-4">
		<div class="text-center mb-8">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Проверка совместимости</h2>
			<p class="text-text-secondary mt-3 text-sm md:text-base">
				Введите модель авто или код двигателя — покажем подходящие моторы
			</p>
		</div>

		<form id="kp-compat-form" class="flex gap-3 mb-8">
			<input
				type="text"
				id="kp-compat-input"
				placeholder="Например: Matiz, Nexia или F8CV"
				class="flex-1 px-4 py-3 border border-border rounded-xl bg-bg-light text-text placeholder:text-text-secondary text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
			/>
			<button type="submit" class="bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-dark transition text-sm whitespace-nowrap shadow-md shadow-primary/20">
				Проверить
			</button>
		</form>

		<div id="kp-compat-results" class="hidden"></div>

		<template id="kp-compat-empty-tpl">
			<div class="text-center py-8 bg-bg-light border border-border rounded-xl">
				<p class="text-text-secondary text-base">Двигатели не найдены</p>
				<p class="text-text-secondary text-sm mt-1">Позвоните нам — подберём мотор под ваш авто</p>
				<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center gap-2 mt-4 bg-primary text-white font-bold px-5 py-2.5 rounded-lg hover:bg-primary-dark transition text-sm"><?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?></a>
			</div>
		</template>
	</div>
</section>
