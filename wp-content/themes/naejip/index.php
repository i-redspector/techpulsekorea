<?php
/**
 * Posts listing (소식과 칼럼), category archives, search and fallback.
 *
 * @package naejip
 */

get_header();

if ( is_category() ) {
	$kicker = '칼럼';
	$title  = single_term_title( '', false );
	$desc   = wp_strip_all_tags( term_description() );
} elseif ( is_search() ) {
	$kicker = '검색';
	/* translators: %s: query */
	$title = sprintf( '“%s” 검색 결과', get_search_query() );
	$desc  = '';
} elseif ( is_home() ) {
	$kicker = '칼럼';
	$title  = '부동산 칼럼';
	$desc   = '세미나 일정, 집 사고팔 때 알아둘 정보, 집 관리 요령까지 — 슈나이더 팀이 직접 정리했습니다.';
} else {
	$kicker = '보관함';
	$title  = get_the_archive_title();
	$desc   = wp_strip_all_tags( get_the_archive_description() );
}
?>
<main id="main">
	<?php nj_page_header( $kicker, $title, $desc ); ?>
	<section class="wrap listing">
		<div class="listing__bar">
			<?php if ( ! is_search() ) : ?>
				<?php nj_column_tabs(); ?>
			<?php endif; ?>
			<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="sr-only" for="s-list">검색</label>
				<input id="s-list" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="궁금한 내용을 검색하세요">
				<button type="submit" aria-label="검색"><?php nj_the_icon( 'search', 18 ); ?></button>
			</form>
		</div>
		<?php if ( have_posts() ) : ?>
			<ul class="cards3">
				<?php
				while ( have_posts() ) :
					the_post();
					echo '<li>';
					if ( 'post' === get_post_type() ) {
						nj_post_card( get_post() );
					} else {
						?>
						<article class="card card--plain"><a class="card__a" href="<?php the_permalink(); ?>"><div class="card__body"><p class="card__meta"><span class="pill"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span></p><h3 class="card__title"><?php the_title(); ?></h3><span class="card__more">보기 <?php nj_the_icon( 'arrow', 15 ); ?></span></div></a></article>
						<?php
					}
					echo '</li>';
				endwhile;
				?>
			</ul>
			<?php nj_pagination(); ?>
		<?php else : ?>
			<p class="empty">찾는 글이 없습니다. 다른 단어로 검색해 보세요.</p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
