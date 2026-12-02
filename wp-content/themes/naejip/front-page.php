<?php
/**
 * Home page — "magazine stand" layout.
 *
 * @package naejip
 */

get_header();

$latest_vol = 0;
if ( function_exists( 'nj_get_issues' ) ) {
	$latest = nj_get_issues( 1 );
	if ( $latest ) {
		$latest_vol = (int) get_post_meta( $latest[0]->ID, '_nj_vol', true );
	}
}
$archive = get_post_type_archive_link( 'nj_issue' );
?>
<main id="main">

	<!-- 1. Hero: issue stand -->
	<section class="stand" aria-labelledby="stand-h">
		<div class="wrap">
			<div class="stand__box">
				<div class="stand__copy">
					<p class="eyebrow eyebrow--light"><?php echo esc_html( nj_mod( 'paper_kicker' ) ); ?></p>
					<h1 class="stand__title" id="stand-h">
						<span class="stand__name"><?php echo esc_html( nj_mod( 'paper_name' ) ); ?></span>
						<span class="stand__sub"><?php echo esc_html( nj_mod( 'paper_pub' ) ); ?></span>
					</h1>
					<p class="stand__lead"><?php echo esc_html( nj_mod( 'paper_line1' ) ); ?> <?php echo esc_html( nj_mod( 'paper_line2' ) ); ?></p>
					<ul class="stand__facts">
						<?php if ( $latest_vol ) : ?>
							<li><strong class="num"><?php echo (int) $latest_vol; ?></strong><span>최신 호</span></li>
						<?php endif; ?>
						<li><strong class="num"><?php echo (int) nj_issue_count(); ?></strong><span>발행된 호</span></li>
						<li><strong>무료</strong><span>한인 식품점 배포</span></li>
					</ul>
					<div class="stand__btns">
						<a class="btn btn--white" href="<?php echo esc_url( $archive ); ?>"><?php nj_the_icon( 'book', 17 ); ?> 전체 호 둘러보기</a>
						<a class="btn btn--glass" href="<?php echo esc_url( nj_contact_url() ); ?>">상담 예약 <?php nj_the_icon( 'arrow', 16 ); ?></a>
					</div>
				</div>
				<div class="stand__shelf">
					<?php
					get_template_part(
						'template-parts/issue-slider',
						null,
						array(
							'id'   => 'home-slider',
							'tone' => 'dark',
						)
					);
					?>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. Columns hub (tabs) -->
	<?php
	$terms = nj_column_terms();
	if ( $terms ) :
		?>
		<section class="section hub" aria-labelledby="hub-h">
			<div class="wrap">
				<header class="sechead">
					<div>
						<p class="eyebrow">소식 &amp; 칼럼</p>
						<h2 class="sechead__title" id="hub-h">슈나이더 팀이 전하는 부동산 이야기</h2>
					</div>
					<?php if ( get_option( 'page_for_posts' ) ) : ?>
						<a class="link-arrow" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>">모든 칼럼 <?php nj_the_icon( 'arrow', 16 ); ?></a>
					<?php endif; ?>
				</header>

				<div class="hub__tabs" role="tablist" aria-label="칼럼 분류" data-tabs>
					<?php foreach ( $terms as $n => $t ) : ?>
						<button class="hub__tab" type="button" role="tab" id="tab-<?php echo esc_attr( $t->slug ); ?>" aria-controls="panel-<?php echo esc_attr( $t->slug ); ?>" aria-selected="<?php echo 0 === $n ? 'true' : 'false'; ?>" data-tab>
							<?php echo esc_html( $t->name ); ?>
							<span class="hub__count num"><?php echo (int) $t->count; ?></span>
						</button>
					<?php endforeach; ?>
				</div>

				<?php foreach ( $terms as $n => $t ) : ?>
					<?php
					$q = get_posts(
						array(
							'cat'            => $t->term_id,
							'posts_per_page' => 5,
						)
					);
					?>
					<div class="hub__panel" role="tabpanel" id="panel-<?php echo esc_attr( $t->slug ); ?>" aria-labelledby="tab-<?php echo esc_attr( $t->slug ); ?>" data-panel>
						<?php if ( $t->description ) : ?>
							<p class="hub__desc"><?php echo esc_html( $t->description ); ?></p>
						<?php endif; ?>
						<?php if ( $q ) : ?>
							<div class="hub__grid">
								<div class="hub__feature"><?php nj_post_card( $q[0], 'feature' ); ?></div>
								<ul class="hub__list">
									<?php foreach ( array_slice( $q, 1 ) as $p ) : ?>
										<li><?php nj_post_card( $p, 'mini' ); ?></li>
									<?php endforeach; ?>
									<li class="hub__all">
										<a class="btn btn--soft" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?> 전체 보기 <?php nj_the_icon( 'arrow', 15 ); ?></a>
									</li>
								</ul>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- 3. Services -->
	<section class="section section--tint services" aria-labelledby="svc-h">
		<div class="wrap">
			<header class="sechead">
				<div>
					<p class="eyebrow">무엇을 도와드릴까요?</p>
					<h2 class="sechead__title" id="svc-h">사고, 팔고, 계산하기까지 한 팀이 함께합니다</h2>
				</div>
			</header>
			<div class="services__grid">
				<?php
				$services = array(
					'buy'  => array( '집 구입', '첫 집 장만부터 투자용 주택까지, 예산과 출퇴근 동선에 꼭 맞는 집을 함께 찾습니다.', add_query_arg( 'type', 'buy', nj_contact_url() ), '구입 상담' ),
					'sell' => array( '집 판매', '정확한 시세 분석과 매물 마케팅으로 가장 좋은 조건의 거래를 준비합니다.', add_query_arg( 'type', 'sell', nj_contact_url() ), '판매 상담' ),
				);
				foreach ( $services as $key => $sv ) :
					$img_id = (int) nj_mod( $key . '_image' );
					?>
					<a class="svc" href="<?php echo esc_url( $sv[2] ); ?>">
						<div class="svc__media">
							<?php
							if ( $img_id ) {
								echo wp_get_attachment_image(
									$img_id,
									'nj-card',
									false,
									array(
										'loading' => 'lazy',
										'alt'     => '',
									)
								);
							}
							?>
						</div>
						<div class="svc__body">
							<h3 class="svc__title"><?php echo esc_html( $sv[0] ); ?></h3>
							<p><?php echo esc_html( $sv[1] ); ?></p>
							<span class="svc__go"><?php echo esc_html( $sv[3] ); ?> <?php nj_the_icon( 'arrow', 16 ); ?></span>
						</div>
					</a>
				<?php endforeach; ?>
				<?php $calc = get_page_by_path( 'mortgage-calculator' ); ?>
				<?php if ( $calc ) : ?>
					<a class="svc svc--calc" href="<?php echo esc_url( get_permalink( $calc ) ); ?>">
						<div class="svc__icon"><?php nj_the_icon( 'calc', 34 ); ?></div>
						<div class="svc__body">
							<h3 class="svc__title">월 납부액 계산</h3>
							<p>집값, 다운페이, 이자율만 넣으면 세금·보험·HOA까지 포함한 예상 월 납부액을 바로 보여드립니다.</p>
							<span class="svc__go">계산기 열기 <?php nj_the_icon( 'arrow', 16 ); ?></span>
						</div>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 4. Team intro -->
	<?php
	$lead_agent = function_exists( 'nj_get_agents' ) ? nj_get_agents( 1 ) : array();
	?>
	<section class="section intro" aria-labelledby="intro-h">
		<div class="wrap intro__grid">
			<?php if ( $lead_agent && has_post_thumbnail( $lead_agent[0] ) ) : ?>
				<figure class="intro__figure">
					<?php echo get_the_post_thumbnail( $lead_agent[0], 'nj-square', array( 'loading' => 'lazy' ) ); ?>
					<figcaption>
						<strong><?php echo esc_html( get_the_title( $lead_agent[0] ) ); ?></strong>
						<span><?php echo esc_html( get_post_meta( $lead_agent[0]->ID, '_nj_role', true ) ); ?></span>
					</figcaption>
				</figure>
			<?php endif; ?>
			<div class="intro__body">
				<p class="eyebrow"><?php bloginfo( 'name' ); ?></p>
				<h2 class="sechead__title" id="intro-h"><?php echo esc_html( nj_mod( 'about_title' ) ); ?></h2>
				<p class="intro__lead"><?php echo esc_html( nj_mod( 'about_lead' ) ); ?></p>
				<p><?php echo esc_html( nj_mod( 'about_text' ) ); ?></p>
				<dl class="tiles">
					<div class="tile">
						<dd class="num"><span data-count="<?php echo (int) nj_mod( 'years' ); ?>"><?php echo (int) nj_mod( 'years' ); ?></span><small>년</small></dd>
						<dt>함께해 온 시간</dt>
					</div>
					<div class="tile">
						<dd class="num"><span data-count="<?php echo (int) nj_agent_count(); ?>"><?php echo (int) nj_agent_count(); ?></span><small>명</small></dd>
						<dt>전문 에이전트</dt>
					</div>
					<div class="tile">
						<dd class="num"><span data-count="<?php echo (int) nj_issue_count(); ?>"><?php echo (int) nj_issue_count(); ?></span><small>호</small></dd>
						<dt><?php echo esc_html( nj_mod( 'paper_name' ) ); ?> 발행</dt>
					</div>
				</dl>
			</div>
		</div>
	</section>

	<!-- 5. Agents -->
	<?php
	if ( nj_mod( 'show_agents' ) && function_exists( 'nj_get_agents' ) ) :
		$agents = nj_get_agents( 10 );
		if ( $agents ) :
			$agents_page = get_page_by_path( 'agents' );
			?>
			<section class="section section--tint" aria-labelledby="agents-h">
				<div class="wrap">
					<header class="sechead">
						<div>
							<p class="eyebrow">우리 팀</p>
							<h2 class="sechead__title" id="agents-h">지역과 매물에 맞는 담당 에이전트를 연결해 드립니다</h2>
						</div>
						<?php if ( $agents_page ) : ?>
							<a class="link-arrow" href="<?php echo esc_url( get_permalink( $agents_page ) ); ?>">팀 전체 보기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
						<?php endif; ?>
					</header>
					<ul class="agents">
						<?php foreach ( $agents as $a ) : ?>
							<li><?php nj_agent_card( $a ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
			<?php
		endif;
	endif;
	?>

	<!-- 6. Contact -->
	<?php if ( nj_mod( 'show_contact' ) ) : ?>
		<section class="section" id="contact" aria-labelledby="contact-h">
			<div class="wrap">
				<div class="consult">
					<div class="consult__copy">
						<p class="eyebrow eyebrow--light">무료 상담</p>
						<h2 class="consult__title" id="contact-h"><?php echo esc_html( nj_mod( 'cta_title' ) ); ?></h2>
						<p>구입·판매·모기지 무엇이든 편하게 남겨주세요. 확인 후 담당 에이전트가 직접 연락드립니다.</p>
						<?php get_template_part( 'template-parts/contact-info' ); ?>
					</div>
					<?php nj_contact_form( 'home' ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</main>
<?php
get_footer();
