<?php
/**
 * Generic page.
 *
 * @package naejip
 */

get_header();
the_post();
?>
<main id="main">
	<?php nj_page_header( 'Page', get_the_title() ); ?>
	<div class="wrap wrap--read section--flush">
		<div class="prose"><?php the_content(); ?></div>
	</div>
</main>
<?php
get_footer();
