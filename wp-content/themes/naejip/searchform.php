<?php
/**
 * Search form.
 *
 * @package naejip
 */

$nj_sid = 's-' . wp_unique_id();
?>
<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="<?php echo esc_attr( $nj_sid ); ?>">검색</label>
	<input id="<?php echo esc_attr( $nj_sid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="검색">
	<button type="submit" aria-label="검색"><?php nj_the_icon( 'search', 18 ); ?></button>
</form>
