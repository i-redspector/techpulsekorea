<?php
/**
 * Template Name: 상담 문의 (Contact)
 *
 * @package naejip
 */

get_header();
the_post();
?>
<main id="main">
	<?php nj_page_header( "Let's chat about your goals", get_the_title(), wp_strip_all_tags( get_the_content() ) ); ?>
	<section class="wrap contact__grid section--flush">
		<div class="contact__info">
			<?php get_template_part( 'template-parts/contact-info' ); ?>
		</div>
		<?php nj_contact_form( 'page' ); ?>
	</section>
</main>
<?php
get_footer();
