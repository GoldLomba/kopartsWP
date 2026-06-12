<?php
/**
 * Главная страница (перенос HomePage.tsx).
 */
get_header();

get_template_part( 'template-parts/hero-home' );
get_template_part( 'template-parts/compatibility' );
get_template_part( 'template-parts/brands' );
get_template_part( 'template-parts/products' );
get_template_part( 'template-parts/specs-home' );
get_template_part( 'template-parts/delivery' );
get_template_part( 'template-parts/request-form' );
get_template_part( 'template-parts/contact' );

get_footer();
