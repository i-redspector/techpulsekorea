<?php
/**
 * One issue — full-width in-site reader.
 *
 * @package naejip
 */

get_header();
the_post();
$d = nj_issue_data( get_post() );

$sibling = function ( $dir ) use ( $d ) {
	$q = get_posts(
		array(
			'post_type'      => 'nj_issue',
			'posts_per_page' => 1,
			'meta_key'       => '_nj_vol',
			'orderby'        => 'meta_value_num',
			'order'          => 'prev' === $dir ? 'DESC' : 'ASC',
			'meta_query'     => array(
				array(
					'key'     => '_nj_vol',
					'value'   => $d['vol'],
					'compare' => 'prev' === $dir ? '<' : '>',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
	return $q ? $q[0] : null;
};
$prev = $sibling( 'prev' );
$next = $sibling( 'next' );
?>
<main id="main">
	<?php nj_page_header( nj_mod( 'paper_name' ), nj_mod( 'paper_name' ) . ' VOL. ' . $d['vol'], $d['date'] ? '발행 ' . esc_html( $d['date'] ) : '' ); ?>
	<section class="wrap issue-view">
		<div class="issue-view__frame">
			<?php if ( $d['embed'] ) : ?>
				<iframe src="<?php echo esc_url( $d['embed'] ); ?>" title="<?php echo esc_attr( '내집장만 VOL. ' . $d['vol'] ); ?>" allowfullscreen loading="lazy"></iframe>
			<?php elseif ( $d['img_lg'] ) : ?>
				<img src="<?php echo esc_url( $d['img_lg'] ); ?>" alt="<?php echo esc_attr( '내집장만 VOL. ' . $d['vol'] . ' 표지' ); ?>">
			<?php endif; ?>
		</div>
		<div class="issue-view__bar">
			<?php if ( $prev ) : ?>
				<a class="btn btn--soft btn--sm" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><?php nj_the_icon( 'prev', 15 ); ?> VOL. <?php echo (int) get_post_meta( $prev->ID, '_nj_vol', true ); ?></a>
			<?php endif; ?>
			<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'nj_issue' ) ); ?>"><?php nj_the_icon( 'grid', 15 ); ?> 보관함</a>
			<?php if ( $d['issuu'] ) : ?>
				<a class="link-arrow" href="<?php echo esc_url( $d['issuu'] ); ?>" target="_blank" rel="noopener">Issuu 원본 <?php nj_the_icon( 'arrow-ne', 14 ); ?></a>
			<?php endif; ?>
			<?php if ( $next ) : ?>
				<a class="btn btn--soft btn--sm" href="<?php echo esc_url( get_permalink( $next ) ); ?>">VOL. <?php echo (int) get_post_meta( $next->ID, '_nj_vol', true ); ?> <?php nj_the_icon( 'next', 15 ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( has_excerpt() ) : ?>
			<div class="prose wrap--read"><?php the_excerpt(); ?></div>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
