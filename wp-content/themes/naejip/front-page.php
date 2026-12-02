<?php
/**
 * Home page.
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
?>
<main id="main">

	<section class="hero" aria-labelledby="nameplate">
		<div class="wrap">
			<div class="np-top">
				<p class="label"><?php echo esc_html( nj_mod( 'paper_kicker' ) ); ?></p>
				<p class="label np-top__mid">Washington Metro Korean Real Estate</p>
				<p class="label num"><?php echo $latest_vol ? esc_html( 'VOL. ' . $latest_vol . ' · ' ) : ''; ?>무료 배포</p>
			</div>
			<div class="rule rule--double"></div>
			<h1 class="nameplate serif" id="nameplate"><?php echo esc_html( nj_mod( 'paper_name' ) ); ?></h1>
			<div class="rule"></div>
			<div class="dateline">
				<p><?php echo esc_html( nj_mod( 'paper_line1' ) ); ?></p>
				<p><?php echo esc_html( nj_mod( 'paper_line2' ) ); ?></p>
				<p><?php echo esc_html( nj_mod( 'paper_pub' ) ); ?></p>
			</div>
		</div>
		<?php get_template_part( 'template-parts/issue-slider', null, array( 'id' => 'home-slider' ) ); ?>
	</section>

	<?php
	$terms = nj_column_terms();
	if ( $terms ) :
		$labels = array(
			'seminar'   => 'Seminars',
			'info'      => 'Real Estate News',
			'home-care' => 'Home Care',
		);
		?>
		<section class="section cols" aria-labelledby="cols-h">
			<div class="wrap">
				<header class="sec-head">
					<div>
						<p class="label label--muted">Columns · 연재</p>
						<h2 class="h2" id="cols-h">소식과 칼럼</h2>
					</div>
					<?php if ( get_option( 'page_for_posts' ) ) : ?>
						<a class="tlink" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>">전체 칼럼 보기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
					<?php endif; ?>
				</header>
				<div class="cols__grid">
					<?php foreach ( $terms as $n => $t ) : ?>
						<?php
						$q = get_posts(
							array(
								'cat'            => $t->term_id,
								'posts_per_page' => 4,
							)
						);
						?>
						<section class="col" aria-labelledby="col-<?php echo esc_attr( $t->slug ); ?>" data-reveal>
							<header class="col__head">
								<p class="label col__no num"><?php echo esc_html( sprintf( '%02d — %s', $n + 1, $labels[ $t->slug ] ?? 'Column' ) ); ?></p>
								<h3 class="col__title serif" id="col-<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></h3>
								<?php if ( $t->description ) : ?>
									<p class="col__desc"><?php echo esc_html( $t->description ); ?></p>
								<?php endif; ?>
							</header>
							<?php if ( $q ) : ?>
								<?php nj_post_card( $q[0], 'lead' ); ?>
								<ul class="col__list">
									<?php foreach ( array_slice( $q, 1 ) as $p ) : ?>
										<li>
											<a class="col__item" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
												<span class="col__item-t"><?php echo esc_html( get_the_title( $p ) ); ?></span>
												<time class="label label--muted num" datetime="<?php echo esc_attr( get_the_date( 'c', $p ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d', $p ) ); ?></time>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a class="btn btn--line btn--sm col__more" href="<?php echo esc_url( get_term_link( $t ) ); ?>">더보기 <?php nj_the_icon( 'arrow', 15 ); ?></a>
						</section>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="bs" aria-label="집 구매와 판매">
		<?php
		$panels = array(
			'buy'  => array( '01 — Buying', '집을 사실 때', '첫 집 장만부터 투자용 주택까지, 예산과 동선에 꼭 맞는 집을 찾아드립니다.' ),
			'sell' => array( '02 — Selling', '집을 파실 때', '정확한 시세 분석과 전문 마케팅으로 최고의 조건에 판매해 드립니다.' ),
		);
		foreach ( $panels as $key => $p ) :
			$img_id = (int) nj_mod( $key . '_image' );
			?>
			<a class="bs__panel" href="<?php echo esc_url( add_query_arg( 'type', $key, nj_contact_url() ) ); ?>">
				<div class="bs__media">
					<?php
					if ( $img_id ) {
						echo wp_get_attachment_image(
							$img_id,
							'large',
							false,
							array(
								'loading' => 'lazy',
								'alt'     => '',
							)
						);
					}
					?>
				</div>
				<div class="bs__body">
					<p class="label num"><?php echo esc_html( $p[0] ); ?></p>
					<p class="bs__title serif"><?php echo esc_html( $p[1] ); ?></p>
					<p class="bs__desc"><?php echo esc_html( $p[2] ); ?></p>
					<span class="bs__cta">상담 신청 <?php nj_the_icon( 'arrow', 16 ); ?></span>
				</div>
			</a>
		<?php endforeach; ?>
	</section>

	<section class="section about" aria-labelledby="about-h">
		<div class="wrap about__grid">
			<div>
				<p class="label label--muted">About</p>
				<h2 class="about__h serif" id="about-h"><?php echo esc_html( nj_mod( 'about_title' ) ); ?></h2>
			</div>
			<div class="about__body" data-reveal>
				<p class="lead"><?php echo esc_html( nj_mod( 'about_lead' ) ); ?></p>
				<p><?php echo esc_html( nj_mod( 'about_text' ) ); ?></p>
				<dl class="stats">
					<div class="stat">
						<dt class="label label--muted">Years in business</dt>
						<dd class="stat__n serif num"><span data-count="<?php echo (int) nj_mod( 'years' ); ?>"><?php echo (int) nj_mod( 'years' ); ?></span></dd>
					</div>
					<div class="stat">
						<dt class="label label--muted">Agents</dt>
						<dd class="stat__n serif num"><span data-count="<?php echo (int) nj_agent_count(); ?>"><?php echo (int) nj_agent_count(); ?></span></dd>
					</div>
					<div class="stat">
						<dt class="label label--muted">내집장만 발행</dt>
						<dd class="stat__n serif num"><span data-count="<?php echo (int) nj_issue_count(); ?>"><?php echo (int) nj_issue_count(); ?></span><small>호</small></dd>
					</div>
				</dl>
			</div>
		</div>
	</section>

	<?php
	if ( nj_mod( 'show_agents' ) && function_exists( 'nj_get_agents' ) ) :
		$agents = nj_get_agents( 10 );
		if ( $agents ) :
			$agents_page = get_page_by_path( 'agents' );
			?>
			<section class="section section--tint agents" aria-labelledby="agents-h">
				<div class="wrap">
					<header class="sec-head">
						<div>
							<p class="label label--muted">Meet our agents</p>
							<h2 class="h2" id="agents-h">에이전트 소개</h2>
						</div>
						<div class="sec-head__side">
							<p>버지니아 · 메릴랜드 · 워싱턴 D.C. 한인 부동산 전문가들이 직접 상담해 드립니다.</p>
							<?php if ( $agents_page ) : ?>
								<a class="tlink" href="<?php echo esc_url( get_permalink( $agents_page ) ); ?>">전체 에이전트 보기 <?php nj_the_icon( 'arrow', 16 ); ?></a>
							<?php endif; ?>
						</div>
					</header>
					<ul class="agents__grid">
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

	<?php if ( nj_mod( 'show_contact' ) ) : ?>
		<section class="section contact" id="contact" aria-labelledby="contact-h">
			<div class="wrap contact__grid">
				<div class="contact__info">
					<p class="label label--muted">Let's chat about your goals</p>
					<h2 class="h2" id="contact-h">상담 문의</h2>
					<p class="lead">집을 사실 때도, 파실 때도 — 궁금한 점을 남겨주시면 담당 에이전트가 빠르게 연락드립니다.</p>
					<?php get_template_part( 'template-parts/contact-info' ); ?>
				</div>
				<?php nj_contact_form( 'home' ); ?>
			</div>
		</section>
	<?php endif; ?>

</main>
<?php
get_footer();
