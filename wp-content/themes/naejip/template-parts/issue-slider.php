<?php
/**
 * 내집장만 issue slideshow. One markup, four styles (see nj_slider_styles()).
 *
 * Args: style, limit, id, autoplay (seconds), tone (light|dark).
 *
 * @package naejip
 */

if ( ! function_exists( 'nj_get_issues' ) ) {
	return;
}

$style    = $args['style'] ?? nj_slider_style();
$limit    = (int) ( $args['limit'] ?? -1 );
$uid      = $args['id'] ?? 'isl-' . wp_rand( 100, 999 );
$tone     = $args['tone'] ?? 'light';
$autoplay = isset( $args['autoplay'] ) ? (int) $args['autoplay'] : (int) nj_mod( 'autoplay' );

if ( 'flipbook' === $style && ( $limit < 0 || $limit > 24 ) ) {
	$limit = 24; // Page-turn renders every page — keep it light.
}

$issues = array_map( 'nj_issue_data', nj_get_issues( $limit ) );
if ( ! $issues ) {
	echo '<p class="empty">아직 등록된 소식지가 없습니다. 대시보드 → 내집장만 소식지 → 새 호 추가.</p>';
	return;
}
$total = count( $issues );
$first = $issues[0];

/**
 * Cover image markup.
 *
 * @param array  $d    Issue.
 * @param int    $i    Index.
 * @param string $size normal|small.
 * @return string
 */
$cover = function ( $d, $i, $size = 'normal' ) {
	$src = 'small' === $size ? $d['img_sm'] : $d['img'];
	if ( ! $src ) {
		return '<span class="isl__noimg">VOL. ' . (int) $d['vol'] . '</span>';
	}
	return sprintf(
		'<img src="%1$s" alt="%2$s" width="460" height="500" %3$s decoding="async" draggable="false">',
		esc_url( $src ),
		esc_attr( '내집장만 VOL. ' . $d['vol'] . ' 표지' ),
		$i < 4 ? '' : 'loading="lazy"'
	);
};

/**
 * Data attributes shared by every slide / page.
 *
 * @param array $d Issue.
 * @return string
 */
$data = function ( $d ) {
	return sprintf(
		'data-vol="%1$d" data-link="%2$s" data-embed="%3$s" data-ext="%4$s"',
		(int) $d['vol'],
		esc_url( $d['link'] ),
		esc_attr( $d['embed'] ),
		esc_url( $d['issuu'] ? $d['issuu'] : $d['read'] )
	);
};
?>
<div class="isl isl--<?php echo esc_attr( $style ); ?> isl--<?php echo esc_attr( $tone ); ?>" id="<?php echo esc_attr( $uid ); ?>" data-isl data-style="<?php echo esc_attr( $style ); ?>" data-autoplay="<?php echo esc_attr( (string) ( $autoplay * 1000 ) ); ?>" data-total="<?php echo esc_attr( (string) $total ); ?>">

	<div class="isl__stage">
		<?php if ( 'flipbook' === $style ) : ?>
			<div class="isl__book" data-book>
				<?php foreach ( $issues as $i => $d ) : ?>
					<div class="isl__page" data-density="hard" <?php echo $data( $d ); // phpcs:ignore ?>>
						<?php echo $cover( $d, $i ); // phpcs:ignore ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="isl__main">
				<div class="swiper isl__swiper" data-swiper aria-roledescription="carousel" aria-label="내집장만 소식지">
					<div class="swiper-wrapper">
						<?php foreach ( $issues as $i => $d ) : ?>
							<div class="swiper-slide isl__slide" <?php echo $data( $d ); // phpcs:ignore ?> role="group" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' / ' . $total ); ?>">
								<a class="isl__cover" <?php echo nj_reader_attrs( $d ); // phpcs:ignore ?>>
									<?php echo $cover( $d, $i ); // phpcs:ignore ?>
									<?php if ( 0 === $i ) : ?>
										<span class="isl__new">NEW</span>
									<?php endif; ?>
									<span class="isl__hint" aria-hidden="true"><?php nj_the_icon( 'book', 16 ); ?> 넘겨보기</span>
								</a>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<?php if ( 'rack' === $style ) : ?>
				<div class="swiper isl__rail" data-rail aria-label="지난 호 선반">
					<div class="swiper-wrapper">
						<?php foreach ( $issues as $i => $d ) : ?>
							<div class="swiper-slide isl__spine">
								<?php echo $cover( $d, $i + 6, 'small' ); // phpcs:ignore ?>
								<span class="num"><?php echo (int) $d['vol']; ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>

	<div class="isl__tools">
		<div class="isl__nav">
			<button class="isl__btn" type="button" data-isl-prev><?php nj_the_icon( 'prev', 20 ); ?><span class="sr-only">이전 호</span></button>
			<p class="isl__count" aria-live="polite">
				<strong class="num" data-isl-vol>VOL. <?php echo (int) $first['vol']; ?></strong>
				<span class="num"><span data-isl-index>1</span> / <?php echo (int) $total; ?></span>
			</p>
			<button class="isl__btn" type="button" data-isl-next><?php nj_the_icon( 'next', 20 ); ?><span class="sr-only">다음 호</span></button>
			<?php if ( $autoplay > 0 ) : ?>
				<button class="isl__btn isl__btn--play" type="button" data-isl-toggle aria-pressed="false">
					<span class="isl__ico-pause"><?php nj_the_icon( 'pause', 18 ); ?></span>
					<span class="isl__ico-play"><?php nj_the_icon( 'play', 18 ); ?></span>
					<span class="sr-only" data-isl-toggle-label>자동 넘김 멈춤</span>
				</button>
			<?php endif; ?>
		</div>
		<a class="btn btn--primary isl__read" data-isl-read <?php echo nj_reader_attrs( $first ); // phpcs:ignore ?>><?php nj_the_icon( 'book', 17 ); ?> <span data-isl-readlabel>넘겨보기</span></a>
		<form class="isl__jump" data-isl-jump>
			<label class="sr-only" for="<?php echo esc_attr( $uid ); ?>-jump">VOL. 번호로 이동</label>
			<input id="<?php echo esc_attr( $uid ); ?>-jump" type="number" inputmode="numeric" min="1" placeholder="VOL. 번호">
			<button type="submit">이동</button>
		</form>
		<span class="isl__timer" aria-hidden="true"><span data-isl-timer></span></span>
	</div>
</div>
