<?php
/**
 * Posts listing (소식과 칼럼), category archives, search and fallback.
 *
 * @package naejip
 */

get_header();

if ( is_category() ) {
	$kicker = single_term_title( '', false ) . ' · 칼럼';
	$title  = single_term_title( '', false );
	$desc   = wp_strip_all_tags( term_description() );
} elseif ( is_search() ) {
	$kicker = 'Search';
	/* translators: %s: query */
	$title = sprintf( '“%s” 검색 결과', get_search_query() );
	$desc  = '';
} elseif ( is_home() ) {
	$kicker = 'Columns · 연재';
	$title  = '소식과 칼럼';
	$desc   = '세미나 소식, 부동산 생생 정보, 내집관리 노하우를 한곳에 모았습니다.';
} else {
	$kicker = 'Archive';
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
				<input id="s-list" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="칼럼 검색">
				<button type="submit" aria-label="검색"><?php nj_the_icon( 'search', 18 ); ?></button>
			</form>
		</div>
		<?php if ( have_posts() ) : ?>
			<ul class="grid3">
				<?php
				while ( have_posts() ) :
					the_post();
					echo '<li>';
					if ( 'post' === get_post_type() ) {
						nj_post_card( get_post() );
					} else {
						?>
						<article class="pc pc--grid pc--plain"><a class="pc__a" href="<?php the_permalink(); ?>"><div class="pc__body"><p class="pc__meta label"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p><h3 class="pc__title"><?php the_title(); ?></h3><span class="pc__more">보기 <?php nj_the_icon( 'arrow', 15 ); ?></span></div></a></article>
						<?php
					}
					echo '</li>';
				endwhile;
				?>
			</ul>
			<?php nj_pagination(); ?>
		<?php else : ?>
			<p class="empty">검색 결과가 없습니다. 다른 단어로 검색해 보세요.</p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
