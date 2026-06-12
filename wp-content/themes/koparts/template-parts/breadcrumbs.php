<?php
/**
 * Хлебные крошки (перенос Breadcrumbs.tsx) — на всех страницах, кроме главной.
 */
if ( is_front_page() ) {
	return;
}

$crumbs = array();

if ( is_singular( 'engine' ) ) {
	$crumbs[] = array( 'label' => 'Двигатели', 'url' => home_url( '/#products' ) );
	$crumbs[] = array( 'label' => get_post_field( 'post_name', get_queried_object_id() ) );
} elseif ( is_home() ) {
	$crumbs[] = array( 'label' => 'Блог' );
} elseif ( is_singular( 'post' ) ) {
	$crumbs[] = array( 'label' => 'Блог', 'url' => home_url( '/blog/' ) );
	$crumbs[] = array( 'label' => get_the_title() );
} elseif ( is_page() ) {
	$slug   = get_post_field( 'post_name', get_queried_object_id() );
	$labels = array(
		'cart'    => 'Корзина',
		'privacy' => 'Политика конфиденциальности',
		'oferta'  => 'Договор-оферта',
	);
	$crumbs[] = array( 'label' => isset( $labels[ $slug ] ) ? $labels[ $slug ] : get_the_title() );
} else {
	return;
}
?>
<nav aria-label="Хлебные крошки" class="max-w-6xl mx-auto px-4 py-3 text-sm">
	<ol class="flex flex-wrap items-center gap-1.5">
		<li>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-text-secondary hover:text-primary transition">Главная</a>
		</li>
		<?php foreach ( $crumbs as $i => $crumb ) : ?>
			<li class="flex items-center gap-1.5">
				<svg class="w-3 h-3 text-text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
				<?php if ( isset( $crumb['url'] ) ) : ?>
					<a href="<?php echo esc_url( $crumb['url'] ); ?>" class="text-text-secondary hover:text-primary transition"><?php echo esc_html( $crumb['label'] ); ?></a>
				<?php else : ?>
					<span class="text-text font-semibold"><?php echo esc_html( $crumb['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
