<?php
/**
 * Lightweight SEO: Open Graph / Twitter tags + RealEstateAgent schema.
 * Automatically switches itself off if Yoast SEO or Rank Math is installed.
 *
 * @package naejip
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	function () {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
			return;
		}
		$title = wp_get_document_title();
		$desc  = get_bloginfo( 'description' );
		$url   = home_url( add_query_arg( array() ) );
		$img   = '';

		if ( is_singular() ) {
			$post = get_queried_object();
			$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 40, '…' );
			$url  = get_permalink( $post );
			if ( has_post_thumbnail( $post ) ) {
				$img = get_the_post_thumbnail_url( $post, 'large' );
			}
		} elseif ( is_category() ) {
			$desc = wp_strip_all_tags( term_description() );
		}
		if ( ! $img && function_exists( 'nj_get_issues' ) ) {
			$latest = nj_get_issues( 1 );
			if ( $latest && has_post_thumbnail( $latest[0] ) ) {
				$img = get_the_post_thumbnail_url( $latest[0], 'large' );
			}
		}
		$desc = trim( preg_replace( '/\s+/', ' ', (string) $desc ) );

		echo "\n";
		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:locale" content="ko_KR">' . "\n" );
		printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		if ( $desc ) {
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
		if ( $img ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img ) );
			echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		}

		if ( is_front_page() ) {
			$schema = array(
				'@context'  => 'https://schema.org',
				'@type'     => 'RealEstateAgent',
				'name'      => get_bloginfo( 'name' ),
				'url'       => home_url( '/' ),
				'telephone' => nj_mod( 'phone' ),
				'email'     => nj_mod( 'email' ),
				'address'   => array(
					'@type'         => 'PostalAddress',
					'streetAddress' => strtok( (string) nj_mod( 'address' ), "\n" ),
				),
				'areaServed' => array( 'Virginia', 'Maryland', 'Washington, D.C.' ),
				'sameAs'     => array_filter( array( nj_mod( 'facebook' ) ) ),
			);
			if ( $img ) {
				$schema['image'] = $img;
			}
			echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		}
	},
	2
);
