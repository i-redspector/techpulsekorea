<?php
/**
 * Template Name: 모기지 계산기 (Mortgage calculator)
 *
 * @package naejip
 */

get_header();
the_post();
?>
<main id="main">
	<?php nj_page_header( 'Mortgage calculator', get_the_title(), wp_strip_all_tags( get_the_content() ) ); ?>
	<section class="wrap section--flush mc" data-mc>
		<form class="mc__form" data-mc-form onsubmit="return false">
			<div class="field">
				<label for="mc-price">집 가격 (Home price)</label>
				<div class="mc__in"><span>$</span><input id="mc-price" name="price" type="text" inputmode="numeric" value="650,000" data-money></div>
			</div>
			<div class="field">
				<label for="mc-down">다운페이 (Down payment)</label>
				<div class="mc__split">
					<div class="mc__in"><span>$</span><input id="mc-down" name="down" type="text" inputmode="numeric" value="130,000" data-money></div>
					<div class="mc__in mc__in--pct"><input id="mc-downpct" name="downpct" type="number" step="0.5" min="0" max="100" value="20" aria-label="다운페이 %"><span>%</span></div>
				</div>
			</div>
			<div class="field">
				<label for="mc-rate">이자율 (Interest rate)</label>
				<div class="mc__in mc__in--pct"><input id="mc-rate" name="rate" type="number" step="0.125" min="0" max="20" value="6.25"><span>%</span></div>
			</div>
			<fieldset class="field">
				<legend>대출 기간 (Loan term)</legend>
				<div class="seg" role="radiogroup">
					<?php foreach ( array( 30, 20, 15, 10 ) as $y ) : ?>
						<label><input type="radio" name="term" value="<?php echo (int) $y; ?>" <?php checked( 30, $y ); ?>><span><?php echo (int) $y; ?>년</span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<details class="mc__more" open>
				<summary>세금 · 보험 · HOA</summary>
				<div class="field">
					<label for="mc-tax">재산세 (Property tax / yr)</label>
					<div class="mc__split">
						<div class="mc__in"><span>$</span><input id="mc-tax" name="tax" type="text" inputmode="numeric" value="6,500" data-money></div>
						<div class="mc__in mc__in--pct"><input id="mc-taxpct" name="taxpct" type="number" step="0.05" min="0" max="5" value="1.00" aria-label="재산세율 %"><span>%</span></div>
					</div>
				</div>
				<div class="field">
					<label for="mc-ins">주택 보험 (Home insurance / yr)</label>
					<div class="mc__in"><span>$</span><input id="mc-ins" name="ins" type="text" inputmode="numeric" value="1,400" data-money></div>
				</div>
				<div class="field">
					<label for="mc-hoa">HOA / 콘도비 (per month)</label>
					<div class="mc__in"><span>$</span><input id="mc-hoa" name="hoa" type="text" inputmode="numeric" value="0" data-money></div>
				</div>
				<div class="field">
					<label for="mc-pmi">PMI (% / yr, 다운 20% 미만 시)</label>
					<div class="mc__in mc__in--pct"><input id="mc-pmi" name="pmi" type="number" step="0.05" min="0" max="3" value="0.5"><span>%</span></div>
				</div>
			</details>
		</form>

		<div class="mc__out" aria-live="polite">
			<p class="label label--muted">예상 월 납부액 (Estimated monthly payment)</p>
			<p class="mc__total serif num" data-mc-total>$0</p>
			<div class="mc__chart">
				<svg viewBox="0 0 42 42" class="mc__donut" aria-hidden="true" data-mc-donut></svg>
				<ul class="mc__legend" data-mc-legend></ul>
			</div>
			<dl class="mc__facts">
				<div><dt>대출 금액</dt><dd class="num" data-mc-loan>—</dd></div>
				<div><dt>총 이자</dt><dd class="num" data-mc-interest>—</dd></div>
				<div><dt>총 상환액</dt><dd class="num" data-mc-paid>—</dd></div>
				<div><dt>상환 완료</dt><dd class="num" data-mc-payoff>—</dd></div>
			</dl>
			<details class="mc__amort">
				<summary>연도별 상환 스케줄 보기</summary>
				<div class="table-scroll"><table><thead><tr><th>년차</th><th>원금</th><th>이자</th><th>잔액</th></tr></thead><tbody data-mc-table></tbody></table></div>
			</details>
			<p class="mc__note">* 참고용 추정치입니다. 정확한 금액은 대출 기관 및 슈나이더 팀과 상담해 주세요.</p>
			<a class="btn btn--solid" href="<?php echo esc_url( add_query_arg( 'type', 'mortgage', nj_contact_url() ) ); ?>">모기지 상담 받기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
