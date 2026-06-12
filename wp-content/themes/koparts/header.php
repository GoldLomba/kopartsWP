<?php
/**
 * Шапка сайта: мобильная полоса с телефоном, хедер, мобильное меню, хлебные крошки.
 */
$nav_items = array(
	array( 'id' => 'brands', 'label' => 'Бренды' ),
	array( 'id' => 'products', 'label' => 'Двигатели' ),
	array( 'id' => 'specs', 'label' => 'Характеристики' ),
	array( 'id' => 'delivery', 'label' => 'Доставка' ),
	array( 'id' => 'contact', 'label' => 'Контакты' ),
	array( 'id' => 'blog', 'label' => 'Блог', 'route' => home_url( '/blog/' ) ),
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Мобильная sticky-полоса с телефоном -->
<div class="md:hidden sticky top-0 z-50 bg-primary px-4 py-1.5 flex items-center justify-center gap-2">
	<?php echo koparts_icon_phone( 'w-3.5 h-3.5 text-white flex-shrink-0' ); ?>
	<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="text-white font-bold text-sm tracking-wide"><?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?></a>
</div>

<header class="bg-white border-b border-border md:sticky md:top-0 z-50">
	<div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
		<!-- Логотип -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center">
			<img src="<?php echo esc_url( koparts_asset( 'img/logo.webp' ) ); ?>" alt="KO PARTS" class="h-10 w-auto object-contain" />
		</a>

		<!-- Меню (десктоп) -->
		<nav class="hidden md:flex items-center gap-6 text-sm font-medium text-text-secondary">
			<?php foreach ( $nav_items as $n ) : ?>
				<?php if ( isset( $n['route'] ) ) : ?>
					<a href="<?php echo esc_url( $n['route'] ); ?>" class="hover:text-primary transition cursor-pointer"><?php echo esc_html( $n['label'] ); ?></a>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/#' . $n['id'] ) ); ?>" class="hover:text-primary transition cursor-pointer"><?php echo esc_html( $n['label'] ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>

		<!-- Корзина + телефон (десктоп) -->
		<div class="hidden md:flex items-center gap-3">
			<a href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" class="relative w-10 h-10 rounded-full bg-bg-light border border-border flex items-center justify-center hover:border-primary transition" aria-label="Корзина" data-cart-link>
				<?php echo koparts_icon_cart( 'w-5 h-5 text-text-secondary' ); ?>
				<span class="absolute -top-1.5 -right-1.5 bg-primary text-white text-xs font-bold w-5 h-5 hidden items-center justify-center rounded-full" data-cart-badge></span>
			</a>
			<div class="text-right">
				<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="text-base font-bold text-text hover:text-primary transition"><?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?></a>
				<p class="text-xs text-text-secondary">Пн–Сб: 9:00–19:00</p>
			</div>
			<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="w-10 h-10 rounded-full bg-green text-white flex items-center justify-center hover:bg-green-light transition">
				<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
			</a>
		</div>

		<!-- Корзина + бургер (мобайл) -->
		<div class="flex md:hidden items-center gap-2">
			<a href="<?php echo esc_url( home_url( '/cart/' ) ); ?>" class="relative w-10 h-10 rounded-full bg-bg-light border border-border flex items-center justify-center" aria-label="Корзина" data-cart-link>
				<?php echo koparts_icon_cart( 'w-5 h-5 text-text-secondary' ); ?>
				<span class="absolute -top-1.5 -right-1.5 bg-primary text-white text-xs font-bold w-5 h-5 hidden items-center justify-center rounded-full" data-cart-badge></span>
			</a>
			<button id="kp-burger" class="md:hidden w-10 h-10 flex items-center justify-center text-text" aria-label="Открыть меню" aria-expanded="false">
				<svg class="w-6 h-6 transition-transform duration-300 rotate-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
					<path class="kp-burger-open" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
					<path class="kp-burger-close hidden" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
				</svg>
			</button>
		</div>
	</div>

	<!-- Мобильное меню -->
	<div id="kp-mobile-menu" class="md:hidden bg-white border-t border-border overflow-hidden transition-all duration-300 ease-in-out max-h-0 opacity-0">
		<nav class="flex flex-col gap-3 px-4 pt-3 pb-4 text-sm font-medium text-text-secondary">
			<?php foreach ( $nav_items as $n ) : ?>
				<?php $href = isset( $n['route'] ) ? $n['route'] : home_url( '/#' . $n['id'] ); ?>
				<a href="<?php echo esc_url( $href ); ?>" class="hover:text-primary py-1 text-left transition-colors kp-menu-link"><?php echo esc_html( $n['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="px-4 pb-4 pt-3 border-t border-border">
			<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="text-base font-bold text-text"><?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?></a>
			<p class="text-xs text-text-secondary mt-1">Пн–Сб: 9:00–19:00</p>
		</div>
	</div>
</header>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
<main>
