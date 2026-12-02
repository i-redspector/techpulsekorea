<?php
/**
 * 내집장만 — all issues.
 *
 * @package naejip
 */

get_header();
$issues = array();
while ( have_posts() ) {
	the_post();
	$issues[] = nj_issue_data( get_post() );
}
$total  = count( $issues );
$max    = $total ? max( wp_list_pluck( $issues, 'vol' ) ) : 0;
$ranges = array();
for ( $hi = $max; $hi > 0; $hi -= 20 ) {
	$lo       = max( 1, $hi - 19 );
	$ranges[] = array( $lo, $hi );
}
?>
<main id="main">
	<?php nj_page_header( '부동산 정보 소식지', '내집장만 전체 호', '부동산 관련 유용하고 실용적인 고급 정보만 가득 모은 신문입니다. 표지를 누르면 사이트 안에서 바로 넘겨 볼 수 있습니다.', $total . ' issues' ); ?>

	<section class="wrap issues" data-issues>
		<div class="issues__bar">
			<form class="issues__find" data-issue-find>
				<label class="label label--muted" for="vol-find">호수로 찾기</label>
				<div class="issues__find-row">
					<span class="serif">VOL.</span>
					<input id="vol-find" type="number" min="1" max="<?php echo (int) $max; ?>" inputmode="numeric" placeholder="<?php echo (int) $max; ?>">
					<button class="btn btn--solid btn--sm" type="submit">찾기 <?php nj_the_icon( 'search', 15 ); ?></button>
				</div>
				<p class="issues__msg label" data-issue-msg aria-live="polite"></p>
			</form>
			<div class="chips" role="group" aria-label="호수 범위">
				<button type="button" class="chip" aria-pressed="true" data-range="all">전체</button>
				<?php foreach ( $ranges as $r ) : ?>
					<button type="button" class="chip num" aria-pressed="false" data-range="<?php echo (int) $r[0] . '-' . (int) $r[1]; ?>"><?php echo (int) $r[0] . '–' . (int) $r[1]; ?></button>
				<?php endforeach; ?>
			</div>
		</div>

		<ul class="issues__grid">
			<?php foreach ( $issues as $i => $d ) : ?>
				<li id="vol-<?php echo (int) $d['vol']; ?>" data-vol="<?php echo (int) $d['vol']; ?>">
					<a class="issue" <?php echo nj_reader_attrs( $d ); // phpcs:ignore ?>>
						<span class="issue__cover">
							<?php if ( $d['img'] ) : ?>
								<img src="<?php echo esc_url( $d['img'] ); ?>" alt="<?php echo esc_attr( '내집장만 VOL. ' . $d['vol'] . ' 표지' ); ?>" width="460" height="500" <?php echo $i > 11 ? 'loading="lazy"' : ''; ?> decoding="async">
							<?php else : ?>
								<span class="isl__noimg serif">VOL. <?php echo (int) $d['vol']; ?></span>
							<?php endif; ?>
							<?php if ( 0 === $i ) : ?>
								<span class="isl__badge">최신호</span>
							<?php endif; ?>
							<span class="issue__veil" aria-hidden="true"><?php nj_the_icon( 'book', 22 ); ?><span>바로 읽기</span></span>
						</span>
						<span class="issue__meta">
							<span class="issue__vol serif num">VOL. <?php echo (int) $d['vol']; ?></span>
							<?php if ( $d['date'] ) : ?>
								<span class="label label--muted num"><?php echo esc_html( $d['date'] ); ?></span>
							<?php endif; ?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
</main>
<?php
get_footer();
