<?php
/**
 * Single article: article + sticky sidebar.
 *
 * @package naejip
 */

get_header();
the_post();
$term       = nj_primary_term();
$posts_page = (int) get_option( 'page_for_posts' );
$latest     = function_exists( 'nj_get_issues' ) ? nj_get_issues( 1 ) : array();
$latest_d   = $latest ? nj_issue_data( $latest[0] ) : null;
?>
<div class="progress" aria-hidden="true"><span data-progress></span></div>
<main id="main">
	<article <?php post_class( 'post' ); ?>>
		<header class="wrap post__head">
			<nav class="pagehead__crumbs" aria-label="위치">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">홈</a><span aria-hidden="true">›</span>
				<?php if ( $posts_page ) : ?>
					<a href="<?php echo esc_url( get_permalink( $posts_page ) ); ?>">칼럼</a><span aria-hidden="true">›</span>
				<?php endif; ?>
				<?php if ( $term ) : ?>
					<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endif; ?>
			</nav>
			<?php if ( $term ) : ?>
				<a class="pill pill--lg" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
			<?php endif; ?>
			<h1 class="post__title"><?php the_title(); ?></h1>
			<ul class="post__meta">
				<li><?php nj_the_icon( 'calendar', 15 ); ?><time class="num" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y년 n월 j일' ) ); ?></time></li>
				<li><?php nj_the_icon( 'clock', 15 ); ?><?php echo esc_html( max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 + mb_strlen( preg_replace( '/[^\x{AC00}-\x{D7A3}]/u', '', wp_strip_all_tags( get_the_content() ) ) ) / 500 ) ) ); ?>분 분량</li>
				<li><?php bloginfo( 'name' ); ?></li>
			</ul>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="wrap post__hero">
				<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="wrap post__layout">
			<div class="post__main">
				<div class="prose"><?php the_content(); ?></div>

				<div class="share" data-share>
					<span class="share__label">이 글 공유하기</span>
					<button type="button" class="chip" data-share-native><?php nj_the_icon( 'share', 16 ); ?> 공유</button>
					<button type="button" class="chip" data-share-copy data-url="<?php the_permalink(); ?>"><?php nj_the_icon( 'link', 16 ); ?> <span data-share-label>링크 복사</span></button>
					<a class="chip" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" rel="noopener"><?php nj_the_icon( 'facebook', 16 ); ?> Facebook</a>
				</div>

				<?php
				$prev = get_previous_post( true );
				$next = get_next_post( true );
				if ( $prev || $next ) :
					?>
					<nav class="pn" aria-label="이전/다음 글">
						<?php if ( $prev ) : ?>
							<a class="pn__a" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><small><?php nj_the_icon( 'prev', 14 ); ?> 이전 글</small><span><?php echo esc_html( get_the_title( $prev ) ); ?></span></a>
						<?php else : ?>
							<span></span>
						<?php endif; ?>
						<?php if ( $next ) : ?>
							<a class="pn__a pn__a--next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><small>다음 글 <?php nj_the_icon( 'next', 14 ); ?></small><span><?php echo esc_html( get_the_title( $next ) ); ?></span></a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</div>

			<aside class="post__side">
				<div class="sidecard sidecard--brand">
					<p class="sidecard__title">이 글과 관련해 궁금한 점이 있으신가요?</p>
					<p>담당 에이전트가 직접 답변해 드립니다.</p>
					<a class="btn btn--white btn--block" href="<?php echo esc_url( nj_contact_url() ); ?>">상담 예약 <?php nj_the_icon( 'arrow', 16 ); ?></a>
					<?php if ( nj_mod( 'phone' ) ) : ?>
						<a class="sidecard__tel num" href="<?php echo esc_attr( nj_tel( nj_mod( 'phone' ) ) ); ?>"><?php nj_the_icon( 'phone', 16 ); ?> <?php echo esc_html( nj_mod( 'phone' ) ); ?></a>
					<?php endif; ?>
				</div>
				<?php if ( $latest_d && $latest_d['img'] ) : ?>
					<a class="sidecard sidecard--issue" <?php echo nj_reader_attrs( $latest_d ); // phpcs:ignore ?>>
						<img src="<?php echo esc_url( $latest_d['img'] ); ?>" alt="<?php echo esc_attr( '내집장만 VOL. ' . $latest_d['vol'] . ' 표지' ); ?>" loading="lazy" width="460" height="500">
						<span><small><?php echo esc_html( nj_mod( 'paper_name' ) ); ?> 최신 호</small><strong class="num">VOL. <?php echo (int) $latest_d['vol']; ?> 넘겨보기</strong></span>
					</a>
				<?php endif; ?>
			</aside>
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
				<header class="sechead">
					<div>
						<p class="eyebrow"><?php echo esc_html( $term->name ); ?></p>
						<h2 class="sechead__title">이어서 읽어볼 만한 글</h2>
					</div>
					<a class="link-arrow" href="<?php echo esc_url( get_term_link( $term ) ); ?>">전체 보기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
				</header>
				<ul class="cards3">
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
