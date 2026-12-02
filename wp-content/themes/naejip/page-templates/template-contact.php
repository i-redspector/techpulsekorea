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
	<?php nj_page_header( '상담 예약', get_the_title(), wp_strip_all_tags( get_the_content() ) ); ?>
	<section class="wrap section--flush">
		<div class="consult">
			<div class="consult__copy">
				<p class="eyebrow eyebrow--light">연락 방법</p>
				<h2 class="consult__title">편한 방법으로 연락 주세요</h2>
				<p>양식을 남겨주시면 확인 후 담당 에이전트가 직접 연락드립니다. 급한 문의는 전화가 가장 빠릅니다.</p>
				<?php get_template_part( 'template-parts/contact-info' ); ?>
			</div>
			<?php nj_contact_form( 'page' ); ?>
		</div>
	</section>
</main>
<?php
get_footer();
