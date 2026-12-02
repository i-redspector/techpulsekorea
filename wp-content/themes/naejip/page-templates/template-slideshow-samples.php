<?php
/**
 * Template Name: 슬라이드쇼 샘플 (Slideshow samples)
 *
 * "Style studio": one stage, tabs switch between the live slideshow styles
 * so the client can compare them with the real covers and pick one.
 *
 * @package naejip
 */

get_header();
the_post();

$current = nj_slider_style();
$info    = array(
	'rack'      => array(
		'desc'  => '가장 최근 호의 표지를 크게 세워두고, 옆 선반에 지난 호를 세로로 꽂아 둔 진열대입니다. 서점 잡지 코너처럼 원하는 호를 한눈에 고를 수 있습니다.',
		'good'  => array( '지난 호를 고르기 가장 쉬움', '휴대폰에서는 선반이 아래 가로 줄로 바뀜', '첫 화면에 가장 최근 호가 크게 보임' ),
		'limit' => 36,
	),
	'flipbook'  => array(
		'desc'  => '종이 소식지를 손에 든 것처럼 모서리를 잡고 책장을 넘깁니다. 인쇄물의 느낌을 그대로 살리고 싶을 때 잘 어울립니다.',
		'good'  => array( '마우스로 모서리를 끌어 넘기기', '종이 신문 같은 질감', '최근 24개 호를 한 권으로 묶음' ),
		'limit' => 24,
	),
	'coverflow' => array(
		'desc'  => '표지들이 원형 무대 위에 비스듬히 서서 회전합니다. 여러 호를 빠르게 훑어볼 수 있고, 첫 화면이 화려해 보입니다.',
		'good'  => array( '끝없이 이어지는 순환 회전', '키보드 화살표 · 스와이프 지원', '시각적으로 가장 역동적' ),
		'limit' => 36,
	),
	'cards'     => array(
		'desc'  => '카드를 옆으로 튕겨 넘기는 앱 같은 동작입니다. 휴대폰으로 방문하는 독자가 많다면 추천합니다.',
		'good'  => array( '엄지 하나로 넘기기 편함', '한 번에 한 호만 집중', '가장 가벼운 동작' ),
		'limit' => 36,
	),
);
$styles = nj_slider_styles();
?>
<main id="main">
	<?php nj_page_header( '슬라이드쇼', get_the_title(), wp_strip_all_tags( get_the_content() ), count( $info ) . '가지 스타일' ); ?>

	<section class="wrap studio" data-studio>
		<div class="studio__tabs" role="tablist" aria-label="슬라이드쇼 스타일">
			<?php $n = 0; ?>
			<?php foreach ( $info as $key => $s ) : ?>
				<?php $label = preg_replace( '/\s*\(.*\)$/', '', $styles[ $key ] ); ?>
				<button type="button" role="tab" class="studio__tab" id="stab-<?php echo esc_attr( $key ); ?>" aria-controls="spanel-<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $key === $current ? 'true' : 'false'; ?>" data-tab>
					<span class="studio__num num"><?php echo (int) ++$n; ?></span>
					<span class="studio__name"><?php echo esc_html( $label ); ?></span>
					<?php if ( $key === $current ) : ?>
						<span class="studio__now">사용 중</span>
					<?php endif; ?>
				</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $info as $key => $s ) : ?>
			<div class="studio__panel" role="tabpanel" id="spanel-<?php echo esc_attr( $key ); ?>" aria-labelledby="stab-<?php echo esc_attr( $key ); ?>" data-panel <?php echo $key === $current ? 'data-default' : ''; ?>>
				<div class="studio__stage">
					<?php
					get_template_part(
						'template-parts/issue-slider',
						null,
						array(
							'style' => $key,
							'limit' => $s['limit'],
							'id'    => 'studio-' . $key,
						)
					);
					?>
				</div>
				<aside class="studio__info">
					<h2 class="studio__title"><?php echo esc_html( preg_replace( '/\s*\(.*\)$/', '', $styles[ $key ] ) ); ?></h2>
					<p><?php echo esc_html( $s['desc'] ); ?></p>
					<ul class="checks">
						<?php foreach ( $s['good'] as $g ) : ?>
							<li><?php nj_the_icon( 'check', 16 ); ?> <?php echo esc_html( $g ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="studio__actions">
						<a class="btn btn--soft btn--sm" href="<?php echo esc_url( add_query_arg( 'slider', $key, home_url( '/' ) ) ); ?>" target="_blank" rel="noopener">홈 화면에 넣어 보기 <?php nj_the_icon( 'arrow-ne', 14 ); ?></a>
						<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
							<a class="btn btn--primary btn--sm" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[control]=nj_slider_style&url=' . rawurlencode( home_url( '/' ) ) ) ); ?>">이 스타일로 적용</a>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		<?php endforeach; ?>
	</section>

	<section class="section section--tint">
		<div class="wrap">
			<header class="sechead">
				<div>
					<p class="eyebrow">참고 사이트</p>
					<h2 class="sechead__title">다른 웹사이트의 슬라이드쇼 예시</h2>
				</div>
				<p class="sechead__note">마음에 드는 효과가 따로 있다면 링크만 알려주세요. 같은 표지로 바로 만들어 보여드립니다.</p>
			</header>
			<ul class="refs">
				<li><a class="ref" href="https://nodlik.github.io/StPageFlip/" target="_blank" rel="noopener"><span class="ref__tag">책장 넘기기</span><strong>StPageFlip 데모</strong><span>실제 책처럼 페이지가 휘어지며 넘어가는 효과. 플립북 스타일에 사용했습니다.</span><?php nj_the_icon( 'arrow-ne', 18 ); ?></a></li>
				<li><a class="ref" href="https://swiperjs.com/demos" target="_blank" rel="noopener"><span class="ref__tag">효과 모음</span><strong>Swiper 데모 갤러리</strong><span>회전, 카드, 큐브, 패럴랙스 등 수십 가지 넘김 효과를 한 페이지에서 볼 수 있습니다.</span><?php nj_the_icon( 'arrow-ne', 18 ); ?></a></li>
				<li><a class="ref" href="https://issuu.com/myhomeproject" target="_blank" rel="noopener"><span class="ref__tag">원본 보관소</span><strong>내집장만 Issuu 페이지</strong><span>소식지 원본이 있는 곳입니다. 사이트 안 리더도 이 문서를 그대로 불러옵니다.</span><?php nj_the_icon( 'arrow-ne', 18 ); ?></a></li>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
