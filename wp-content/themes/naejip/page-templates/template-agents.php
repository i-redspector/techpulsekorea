<?php
/**
 * Template Name: 에이전트 소개 (Agents)
 *
 * @package naejip
 */

get_header();
the_post();
?>
<main id="main">
	<?php nj_page_header( 'Meet our team', get_the_title(), wp_strip_all_tags( get_the_content() ) ); ?>
	<section class="wrap section--flush">
		<?php if ( function_exists( 'nj_get_agents' ) ) : ?>
			<ul class="agents__grid agents__grid--page">
				<?php foreach ( nj_get_agents() as $a ) : ?>
					<li><?php nj_agent_card( $a ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
