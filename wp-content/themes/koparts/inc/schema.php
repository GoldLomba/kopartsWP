<?php
/**
 * KO PARTS — schema.org разметка (перенос SchemaOrg.tsx, рендер на сервере).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function koparts_schema_org() {
	$logo = koparts_asset( 'img/logo.webp' );

	$schema = null;

	if ( is_front_page() ) {
		$schema = array(
			'@graph' => array(
				array(
					'@context'     => 'https://schema.org',
					'@type'        => 'Organization',
					'name'         => 'KO PARTS',
					'url'          => home_url( '/' ),
					'logo'         => $logo,
					'contactPoint' => array(
						'@type'             => 'ContactPoint',
						'telephone'         => '+7-938-206-08-24',
						'contactType'       => 'sales',
						'areaServed'        => 'RU',
						'availableLanguage' => 'Russian',
					),
					'address'      => array(
						'@type'           => 'PostalAddress',
						'addressLocality' => 'Москва',
						'addressCountry'  => 'RU',
					),
				),
				array(
					'@context'  => 'https://schema.org',
					'@type'     => 'LocalBusiness',
					'name'      => 'KO PARTS',
					'image'     => $logo,
					'@id'       => home_url( '/' ),
					'url'       => home_url( '/' ),
					'telephone' => '+7-938-206-08-24',
					'priceRange' => '$$',
					'address'   => array(
						'@type'           => 'PostalAddress',
						'addressLocality' => 'Москва',
						'addressCountry'  => 'RU',
					),
					'openingHoursSpecification' => array(
						array(
							'@type'     => 'OpeningHoursSpecification',
							'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
							'opens'     => '09:00',
							'closes'    => '19:00',
						),
					),
				),
			),
		);
	} elseif ( is_singular( 'engine' ) ) {
		$engine = koparts_get_engine( get_queried_object_id() );
		if ( $engine ) {
			$price  = preg_replace( '/[^\d]/u', '', $engine['price'] );
			$schema = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'Product',
				'name'        => trim( 'Двигатель ' . $engine['code'] . ' ' . $engine['volumeLabel'] ),
				'description' => $engine['description'],
				'brand'       => array(
					'@type' => 'Brand',
					'name'  => $engine['brand'],
				),
				'category'    => 'Двигатели',
				'offers'      => array(
					'@type'         => 'Offer',
					'price'         => $price,
					'priceCurrency' => 'RUB',
					'availability'  => 'https://schema.org/InStock',
					'itemCondition' => 'https://schema.org/NewCondition',
				),
				'image'       => koparts_engine_image( $engine['code'] ),
			);
		}
	}

	if ( $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'koparts_schema_org', 5 );
