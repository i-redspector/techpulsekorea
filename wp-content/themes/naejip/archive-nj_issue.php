<?php
/**
 * 내집장만 — every issue, with VOL. jump, range filter and sort.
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
for ( $lo = 1; $lo <= $max; $lo += 25 ) {
	$ranges[] = array( $lo, min( $max, $lo + 24 ) );
}
$ranges = array_reverse( $ranges );
?>
<main id="main">
	<?php nj_page_header( nj_mod( 'paper_name' ), nj_mod( 'paper_name' ) . ' 소식지 보관함', '표지를 누르면 사이트 안에서 바로 넘겨볼 수 있습니다. 찾는 호의 번호를 알고 계시면 VOL. 번호로 바로 이동하세요.', $total . '개 호' ); ?>

	<section class="wrap shelf" data-issues>
		<div class="shelf__tools">
			<form class="shelf__find" data-issue-find novalidate>
				<label class="sr-only" for="vol-find">VOL. 번호로 이동</label>
				<span class="shelf__find-pre num">VOL.</span>
				<input id="vol-find" type="number" min="1" max="<?php echo (int) $max; ?>" inputmode="numeric" placeholder="번호 입력 (1–<?php echo (int) $max; ?>)">
				<button class="btn btn--primary btn--sm" type="submit">이동</button>
			</form>
			<div class="shelf__filters">
				<div class="chips" role="group" aria-label="호수 범위">
					<button type="button" class="chip" aria-pressed="true" data-range="all">전체</button>
					<?php foreach ( $ranges as $r ) : ?>
						<button type="button" class="chip num" aria-pressed="false" data-range="<?php echo (int) $r[0] . '-' . (int) $r[1]; ?>"><?php echo (int) $r[0] . '–' . (int) $r[1]; ?>호</button>
					<?php endforeach; ?>
				</div>
				<button type="button" class="chip" data-sort aria-pressed="false"><?php nj_the_icon( 'sort', 15 ); ?> <span data-sort-label>오래된 호부터</span></button>
			</div>
			<p class="shelf__msg" data-issue-msg aria-live="polite"></p>
		</div>

		<ul class="shelf__grid" data-issue-grid>
			<?php foreach ( $issues as $i => $d ) : ?>
				<li id="vol-<?php echo (int) $d['vol']; ?>" data-vol="<?php echo (int) $d['vol']; ?>">
					<a class="mag" <?php echo nj_reader_attrs( $d ); // phpcs:ignore ?>>
						<span class="mag__cover">
							<?php if ( $d['img'] ) : ?>
								<img src="<?php echo esc_url( $d['img'] ); ?>" alt="<?php echo esc_attr( '내집장만 VOL. ' . $d['vol'] . ' 표지' ); ?>" width="460" height="500" <?php echo $i > 9 ? 'loading="lazy"' : ''; ?> decoding="async">
							<?php else : ?>
								<span class="isl__noimg">VOL. <?php echo (int) $d['vol']; ?></span>
							<?php endif; ?>
							<span class="mag__vol num">VOL. <?php echo (int) $d['vol']; ?></span>
							<?php if ( 0 === $i ) : ?>
								<span class="isl__new">NEW</span>
							<?php endif; ?>
						</span>
						<span class="mag__cta"><?php nj_the_icon( 'book', 15 ); ?> 넘겨보기</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
</main>
<?php
get_footer();
