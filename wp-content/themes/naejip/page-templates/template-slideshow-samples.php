<?php
/**
 * Template Name: 슬라이드쇼 샘플 (Slideshow samples)
 *
 * Shows every slideshow style live with the real covers so the client can
 * pick one. The chosen style is applied from Appearance → Customize.
 *
 * @package naejip
 */

get_header();
the_post();

$current = nj_slider_style();
$info    = array(
	'coverflow' => array( 'Coverflow', '커버플로우', '가운데 최신호가 크게 보이고 양옆으로 지난 호가 3D로 겹쳐 보입니다. 자동 넘김, 키보드, 스와이프, 드래그를 지원합니다.' ),
	'cards'     => array( 'Card stack', '카드 스택', '신문을 한 장씩 넘기는 느낌입니다. 모바일에서 손가락으로 넘기기 좋고, 한 번에 한 호에 집중하게 합니다.' ),
	'reader'    => array( 'Reader with thumbnails', '리더 + 썸네일', '큰 표지와 아래 썸네일 줄로 구성됩니다. 원하는 호를 바로 골라 볼 수 있어 지난 호를 자주 찾는 독자에게 편리합니다.' ),
	'filmstrip' => array( 'Filmstrip', '필름 스트립', '표지가 천천히 계속 흘러가는 띠 형태입니다. 페이지 중간이나 하단 장식 섹션으로 쓰기 좋습니다. 마우스를 올리면 멈춥니다.' ),
	'flipbook'  => array( 'Page-turn flipbook', '플립북', '실제 잡지처럼 모서리를 잡아 책장을 넘깁니다. 표지를 클릭하거나 모서리를 드래그해 보세요. (최근 24개 호)' ),
);
$letters = array( 'A', 'B', 'C', 'D', 'E' );
?>
<main id="main" class="samples">
	<?php nj_page_header( 'Review · 슬라이드쇼 샘플', get_the_title(), wp_strip_all_tags( get_the_content() ), '5 styles' ); ?>

	<nav class="wrap samples__toc" aria-label="샘플 목록">
		<?php $n = 0; ?>
		<?php foreach ( $info as $key => $s ) : ?>
			<a href="#sample-<?php echo esc_attr( $key ); ?>" class="chip<?php echo $key === $current ? ' chip--on' : ''; ?>"><b><?php echo esc_html( $letters[ $n++ ] ); ?></b> <?php echo esc_html( $s[1] ); ?><?php echo $key === $current ? ' · 현재 적용' : ''; ?></a>
		<?php endforeach; ?>
	</nav>

	<?php $n = 0; ?>
	<?php foreach ( $info as $key => $s ) : ?>
		<section class="sample" id="sample-<?php echo esc_attr( $key ); ?>" aria-labelledby="h-<?php echo esc_attr( $key ); ?>">
			<div class="wrap sample__head">
				<p class="sample__letter serif" aria-hidden="true"><?php echo esc_html( $letters[ $n ] ); ?></p>
				<div>
					<p class="label label--muted"><?php echo esc_html( $s[0] ); ?></p>
					<h2 class="h2" id="h-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $letters[ $n ] . '. ' . $s[1] ); ?>
						<?php if ( $key === $current ) : ?>
							<span class="tag">현재 홈에 적용됨</span>
						<?php endif; ?>
					</h2>
				</div>
				<div class="sample__side">
					<p><?php echo esc_html( $s[2] ); ?></p>
					<p class="sample__links">
						<a class="tlink" href="<?php echo esc_url( add_query_arg( 'slider', $key, home_url( '/' ) ) ); ?>" target="_blank" rel="noopener">홈 화면에서 미리보기 <?php nj_the_icon( 'arrow-ne', 14 ); ?></a>
						<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
							<a class="tlink" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[control]=nj_slider_style&url=' . rawurlencode( home_url( '/' ) ) ) ); ?>">이 스타일 적용하기 <?php nj_the_icon( 'arrow', 14 ); ?></a>
						<?php endif; ?>
					</p>
				</div>
			</div>
			<?php
			get_template_part(
				'template-parts/issue-slider',
				null,
				array(
					'style' => $key,
					'limit' => 24,
					'id'    => 'sample-slider-' . $key,
				)
			);
			$n++;
			?>
		</section>
	<?php endforeach; ?>

	<section class="section section--tint">
		<div class="wrap">
			<header class="sec-head">
				<div>
					<p class="label label--muted">Reference · 다른 웹사이트 예시</p>
					<h2 class="h2">다른 사이트의 슬라이드쇼 예시</h2>
				</div>
				<p class="sec-head__side">위 샘플들은 아래 오픈소스 라이브러리로 만들었습니다. 다른 효과가 마음에 드시면 알려주세요 — 같은 방식으로 바로 적용할 수 있습니다.</p>
			</header>
			<ul class="refs">
				<li><a class="ref" href="https://swiperjs.com/demos" target="_blank" rel="noopener"><span class="label label--muted">Swiper</span><strong>Swiper 공식 데모 모음</strong><span>커버플로우, 카드, 큐브, 플립, 썸네일 갤러리 등 수십 가지 효과 (A·B·C 스타일의 기반)</span><?php nj_the_icon( 'arrow-ne', 18 ); ?></a></li>
				<li><a class="ref" href="https://nodlik.github.io/StPageFlip/" target="_blank" rel="noopener"><span class="label label--muted">StPageFlip</span><strong>책장 넘기기 데모</strong><span>실제 책처럼 페이지를 넘기는 효과 (E 플립북 스타일의 기반)</span><?php nj_the_icon( 'arrow-ne', 18 ); ?></a></li>
				<li><a class="ref" href="https://issuu.com/myhomeproject" target="_blank" rel="noopener"><span class="label label--muted">Issuu</span><strong>내집장만 Issuu 서재</strong><span>현재 소식지 원본이 올라가 있는 곳. 사이트 안 리더에서도 이 문서를 그대로 넘겨 봅니다.</span><?php nj_the_icon( 'arrow-ne', 18 ); ?></a></li>
				<li><a class="ref" href="https://www.apple.com/newsroom/" target="_blank" rel="noopener"><span class="label label--muted">Apple Newsroom</span><strong>에디토리얼 레이아웃 예시</strong><span>큰 대표 기사 + 칼럼 목록 구성 — 소식과 칼럼 섹션 구성에 참고</span><?php nj_the_icon( 'arrow-ne', 18 ); ?></a></li>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
