<?php
/**
 * Single article.
 *
 * @package naejip
 */

get_header();
the_post();
$term       = nj_primary_term();
$posts_page = (int) get_option( 'page_for_posts' );
?>
<div class="progress" aria-hidden="true"><span data-progress></span></div>
<main id="main">
	<article <?php post_class( 'art' ); ?>>
		<header class="wrap art__head">
			<nav class="crumbs label" aria-label="위치">
				<?php if ( $posts_page ) : ?>
					<a href="<?php echo esc_url( get_permalink( $posts_page ) ); ?>">소식과 칼럼</a><span aria-hidden="true">/</span>
				<?php endif; ?>
				<?php if ( $term ) : ?>
					<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endif; ?>
			</nav>
			<div class="rule rule--double"></div>
			<h1 class="art__title serif"><?php the_title(); ?></h1>
			<p class="art__meta label label--muted">
				<?php if ( $term ) : ?>
					<span class="art__col"><?php echo esc_html( $term->name ); ?></span>
				<?php endif; ?>
				<time class="num" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
				<span><?php bloginfo( 'name' ); ?></span>
				<span><?php echo esc_html( max( 1, (int) round( mb_strlen( wp_strip_all_tags( get_the_content() ) ) / 700 ) ) ); ?>분 읽기</span>
			</p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="wrap art__hero">
				<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high' ) ); ?>
			</figure>
		<?php endif; ?>
		<div class="wrap wrap--read">
			<div class="prose">
				<?php the_content(); ?>
			</div>
			<footer class="art__foot">
				<div class="share" data-share>
					<p class="label label--muted">공유하기</p>
					<button type="button" class="share__btn" data-share-native><?php nj_the_icon( 'share', 16 ); ?> 공유</button>
					<button type="button" class="share__btn" data-share-copy data-url="<?php the_permalink(); ?>"><?php nj_the_icon( 'link', 16 ); ?> <span data-share-label>링크 복사</span></button>
					<a class="share__btn" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" rel="noopener"><?php nj_the_icon( 'facebook', 16 ); ?> Facebook</a>
				</div>
				<aside class="art__cta">
					<div>
						<p class="label">상담이 필요하신가요?</p>
						<p class="art__cta-t serif">이 글과 관련해 궁금한 점은 슈나이더 팀에 편하게 물어보세요.</p>
					</div>
					<a class="btn btn--solid" href="<?php echo esc_url( nj_contact_url() ); ?>">상담 문의 <?php nj_the_icon( 'arrow', 16 ); ?></a>
				</aside>
				<?php
				$prev = get_previous_post( true );
				$next = get_next_post( true );
				if ( $prev || $next ) :
					?>
					<nav class="pn" aria-label="이전/다음 글">
						<?php if ( $prev ) : ?>
							<a class="pn__a" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><span class="label label--muted"><?php nj_the_icon( 'prev', 14 ); ?> 이전 글</span><span class="pn__t"><?php echo esc_html( get_the_title( $prev ) ); ?></span></a>
						<?php else : ?>
							<span></span>
						<?php endif; ?>
						<?php if ( $next ) : ?>
							<a class="pn__a pn__a--next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span class="label label--muted">다음 글 <?php nj_the_icon( 'next', 14 ); ?></span><span class="pn__t"><?php echo esc_html( get_the_title( $next ) ); ?></span></a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</footer>
		</div>
	</article>

	<?php
	$related = $term ? get_posts(
		array(
			'cat'            => $term->term_id,
			'post__not_in'   => array( get_the_ID() ),
			'posts_per_page' => 3,
		)
	) : array();
	if ( $related ) :
		?>
		<section class="section section--tint">
			<div class="wrap">
				<header class="sec-head">
					<div>
						<p class="label label--muted">More in <?php echo esc_html( $term->name ); ?></p>
						<h2 class="h2">함께 읽으면 좋은 글</h2>
					</div>
					<a class="tlink" href="<?php echo esc_url( get_term_link( $term ) ); ?>">더보기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
				</header>
				<ul class="grid3">
					<?php foreach ( $related as $r ) : ?>
						<li><?php nj_post_card( $r ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
