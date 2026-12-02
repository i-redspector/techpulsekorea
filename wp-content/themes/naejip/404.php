<?php
/**
 * 404.
 *
 * @package naejip
 */

get_header();
?>
<main id="main">
	<?php nj_page_header( '404', '페이지를 찾을 수 없습니다', '주소가 바뀌었거나 삭제된 페이지입니다. 아래에서 원하는 내용을 찾아보세요.' ); ?>
	<div class="wrap section--flush notfound">
		<form class="search search--lg" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="sr-only" for="s-404">검색</label>
			<input id="s-404" type="search" name="s" placeholder="검색어를 입력하세요">
			<button type="submit" aria-label="검색"><?php nj_the_icon( 'search', 20 ); ?></button>
		</form>
		<p><a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">홈으로 <?php nj_the_icon( 'arrow', 16 ); ?></a></p>
	</div>
</main>
<?php
get_footer();
