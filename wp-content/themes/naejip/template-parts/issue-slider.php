<?php
/**
 * 내집장만 issue slideshow. One markup, five styles (see nj_slider_styles()).
 *
 * Args: style, limit, id, autoplay (seconds).
 *
 * @package naejip
 */

if ( ! function_exists( 'nj_get_issues' ) ) {
	return;
}

$style    = $args['style'] ?? nj_slider_style();
$limit    = (int) ( $args['limit'] ?? -1 );
$uid      = $args['id'] ?? 'isl-' . wp_rand( 100, 999 );
$autoplay = isset( $args['autoplay'] ) ? (int) $args['autoplay'] : (int) nj_mod( 'autoplay' );

if ( 'flipbook' === $style && ( $limit < 0 || $limit > 24 ) ) {
	$limit = 24; // Page-turn renders every page — keep it light.
}

$issues = array_map( 'nj_issue_data', nj_get_issues( $limit ) );
if ( ! $issues ) {
	echo '<p class="wrap empty">아직 등록된 소식지가 없습니다. 대시보드 → 내집장만 소식지 → 새 호 추가.</p>';
	return;
}
$total   = count( $issues );
$first   = $issues[0];
$archive = get_post_type_archive_link( 'nj_issue' );

/**
 * Render a cover image.
 *
 * @param array  $d    Issue.
 * @param int    $i    Index.
 * @param string $size small|normal.
 */
$cover = function ( $d, $i, $size = 'normal' ) {
	$src = 'small' === $size ? $d['img_sm'] : $d['img'];
	if ( ! $src ) {
		return '<span class="isl__noimg serif">VOL. ' . (int) $d['vol'] . '</span>';
	}
	return sprintf(
		'<img src="%1$s" alt="%2$s" width="460" height="500" %3$s decoding="async" draggable="false">',
		esc_url( $src ),
		esc_attr( '내집장만 VOL. ' . $d['vol'] . ' 표지' ),
		$i < 6 ? '' : 'loading="lazy"'
	);
};
?>
<div class="isl isl--<?php echo esc_attr( $style ); ?>" id="<?php echo esc_attr( $uid ); ?>" data-isl data-style="<?php echo esc_attr( $style ); ?>" data-autoplay="<?php echo esc_attr( (string) ( $autoplay * 1000 ) ); ?>" data-total="<?php echo esc_attr( (string) $total ); ?>">

	<?php if ( 'filmstrip' === $style ) : ?>
		<div class="isl__film" data-film>
			<div class="isl__track" data-film-track>
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<?php foreach ( $issues as $i => $d ) : ?>
						<a class="isl__item" <?php echo nj_reader_attrs( $d ); // phpcs:ignore ?> <?php echo $loop ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
							<?php echo $cover( $d, $i + $loop * 99, 'normal' ); // phpcs:ignore ?>
							<span class="isl__cap serif num">VOL. <?php echo (int) $d['vol']; ?></span>
						</a>
					<?php endforeach; ?>
				<?php endfor; ?>
			</div>
		</div>
		<div class="wrap isl__bar isl__bar--film">
			<button class="btn btn--line btn--sm" type="button" data-film-toggle aria-pressed="false"><?php nj_the_icon( 'pause', 15 ); ?><span data-film-label>일시정지</span></button>
			<p class="label label--muted">표지를 누르면 바로 읽을 수 있습니다 · 마우스를 올리면 멈춥니다</p>
			<a class="tlink" href="<?php echo esc_url( $archive ); ?>">지난 호 전체 보기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
		</div>

	<?php else : ?>

		<div class="isl__stage">
			<?php if ( 'flipbook' === $style ) : ?>
				<div class="isl__bookwrap">
					<div class="isl__book" data-book>
						<?php foreach ( $issues as $i => $d ) : ?>
							<div class="isl__page" data-density="hard" data-vol="<?php echo (int) $d['vol']; ?>" data-link="<?php echo esc_url( $d['link'] ); ?>" data-embed="<?php echo esc_attr( $d['embed'] ); ?>" data-read="<?php echo esc_url( $d['read'] ); ?>" data-ext="<?php echo esc_url( $d['issuu'] ? $d['issuu'] : $d['read'] ); ?>">
								<?php echo $cover( $d, $i ); // phpcs:ignore ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php else : ?>
				<div class="swiper isl__swiper" data-swiper aria-roledescription="carousel" aria-label="내집장만 소식지">
					<div class="swiper-wrapper">
						<?php foreach ( $issues as $i => $d ) : ?>
							<div class="swiper-slide isl__slide" data-vol="<?php echo (int) $d['vol']; ?>" data-embed="<?php echo esc_attr( $d['embed'] ); ?>" data-read="<?php echo esc_url( $d['read'] ); ?>" data-ext="<?php echo esc_url( $d['issuu'] ? $d['issuu'] : $d['read'] ); ?>" role="group" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' / ' . $total ); ?>">
								<a class="isl__cover" <?php echo nj_reader_attrs( $d ); // phpcs:ignore ?>>
									<?php echo $cover( $d, $i ); // phpcs:ignore ?>
									<?php if ( 0 === $i ) : ?>
										<span class="isl__badge">최신호</span>
									<?php endif; ?>
								</a>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<?php if ( 'reader' === $style ) : ?>
					<div class="swiper isl__thumbs" data-thumbs>
						<div class="swiper-wrapper">
							<?php foreach ( $issues as $i => $d ) : ?>
								<div class="swiper-slide isl__thumb">
									<?php echo $cover( $d, $i + 10, 'small' ); // phpcs:ignore ?>
									<span class="num"><?php echo (int) $d['vol']; ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div class="wrap isl__bar">
			<div class="isl__now">
				<p class="label label--muted">Now reading</p>
				<p class="isl__vol serif num" aria-live="polite"><span data-isl-vol>VOL. <?php echo (int) $first['vol']; ?></span></p>
			</div>
			<div class="isl__ctrls">
				<button class="isl__btn" type="button" data-isl-prev><?php nj_the_icon( 'prev', 20 ); ?><span class="sr-only">이전 호</span></button>
				<a class="btn btn--solid isl__read" data-isl-read <?php echo nj_reader_attrs( $first ); // phpcs:ignore ?>><?php nj_the_icon( 'book', 17 ); ?> 이번 호 읽기</a>
				<button class="isl__btn" type="button" data-isl-next><?php nj_the_icon( 'next', 20 ); ?><span class="sr-only">다음 호</span></button>
				<?php if ( $autoplay > 0 ) : ?>
					<button class="isl__btn isl__btn--ghost" type="button" data-isl-toggle aria-pressed="false">
						<span class="isl__ico-pause"><?php nj_the_icon( 'pause', 18 ); ?></span>
						<span class="isl__ico-play"><?php nj_the_icon( 'play', 18 ); ?></span>
						<span class="sr-only" data-isl-toggle-label>자동 넘김 일시정지</span>
					</button>
				<?php endif; ?>
			</div>
			<div class="isl__meta">
				<div class="isl__progress" aria-hidden="true"><span data-isl-progress></span></div>
				<p class="label label--muted num"><span data-isl-index>01</span> / <?php echo esc_html( sprintf( '%02d', $total ) ); ?></p>
				<form class="isl__jump" data-isl-jump>
					<label class="sr-only" for="<?php echo esc_attr( $uid ); ?>-jump">호수로 이동</label>
					<input id="<?php echo esc_attr( $uid ); ?>-jump" type="number" inputmode="numeric" min="1" placeholder="호수" aria-label="호수로 이동">
					<button type="submit" aria-label="이동"><?php nj_the_icon( 'arrow', 15 ); ?></button>
				</form>
				<a class="tlink" href="<?php echo esc_url( $archive ); ?>">지난 호 전체 보기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
			</div>
		</div>
	<?php endif; ?>
</div>
