<?php
/**
 * Customizer (Appearance → Customize): everything the client may want to
 * change without code, grouped in one "The Schneider Team" panel.
 *
 * @package naejip
 */

defined( 'ABSPATH' ) || exit;

/**
 * Available slideshow styles.
 *
 * @return array
 */
function nj_slider_styles() {
	return array(
		'coverflow' => 'A. 커버플로우 (Coverflow — 3D)',
		'cards'     => 'B. 카드 스택 (Card stack)',
		'reader'    => 'C. 리더 + 썸네일 (Reader + thumbnails)',
		'filmstrip' => 'D. 필름 스트립 (Auto-scrolling filmstrip)',
		'flipbook'  => 'E. 플립북 (Page-turn flipbook)',
	);
}

/**
 * Current home slideshow style (preview with ?slider=cards).
 *
 * @return string
 */
function nj_slider_style() {
	$style = get_theme_mod( 'nj_slider_style', 'coverflow' );
	if ( isset( $_GET['slider'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$style = sanitize_key( wp_unslash( $_GET['slider'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	return array_key_exists( $style, nj_slider_styles() ) ? $style : 'coverflow';
}

/**
 * Theme mod with default.
 *
 * @param string $key Key without nj_ prefix.
 * @return mixed
 */
function nj_mod( $key ) {
	$defaults = nj_mod_defaults();
	return get_theme_mod( 'nj_' . $key, $defaults[ $key ] ?? '' );
}

/**
 * Defaults (also used as placeholders in the Customizer).
 *
 * @return array
 */
function nj_mod_defaults() {
	return array(
		'phone'          => '703-928-5990',
		'email'          => 'k@dwellwashington.com',
		'address'        => "7925 Jones Branch Dr #4275\nMcLean, VA 22102",
		'facebook'       => 'https://www.facebook.com/Dwell-Washington-1812718638962932/',
		'notify'         => '',
		'region'         => '버지니아 · 메릴랜드 · 워싱턴 D.C. 한인 부동산',
		'brand_color'    => '#1d6cc5',
		'slider_style'   => 'coverflow',
		'autoplay'       => 4,
		'paper_name'     => '내집장만',
		'paper_kicker'   => '부동산 정보 소식지',
		'paper_line1'    => '부동산 관련 유용하고 실용적인 고급 정보만 가득 모은 신문입니다.',
		'paper_line2'    => '가까운 한인 식품점 앞에서 무료로 배포되고 있습니다.',
		'paper_pub'      => '발행 · The Schneider Team',
		'about_title'    => 'The Schneider Team',
		'about_lead'     => '저희 슈나이더팀은 현재의 이익보다 미래를 더 소중히 여기는 기업 철학 위에 세워진 한인 부동산팀입니다. 오랜 시간의 누적된 긍정적인 고객 평가와 업계 최고의 실적으로 검증되었으며, 부동산 투자, 중개 및 부동산 개발 사업에 중점을 두고 지금도 속도를 늦추지 않고 매일 성실히 노력하며 정진해가고 있습니다.',
		'about_text'     => '모든 이익보다 고객의 재산을 가장 최우선이라고 생각하며, 앞으로도 고객이 만족하실때까지 항상 최선을 다하는 모습을 보여드릴것을 약속드립니다.',
		'years'          => 12,
		'buy_image'      => 0,
		'sell_image'     => 0,
		'cta_title'      => '고객이 만족하실 때까지 항상 최선을 다하겠습니다',
		'show_agents'    => 1,
		'show_contact'   => 1,
	);
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp ) {
		$d = nj_mod_defaults();

		$wp->add_panel(
			'nj_panel',
			array(
				'title'    => 'The Schneider Team 설정',
				'priority' => 10,
			)
		);

		$add = function ( $section, $key, $label, $type = 'text', $extra = array() ) use ( $wp, $d ) {
			$sanitize = array(
				'text'     => 'sanitize_text_field',
				'textarea' => 'sanitize_textarea_field',
				'email'    => 'sanitize_email',
				'url'      => 'esc_url_raw',
				'number'   => 'absint',
				'checkbox' => 'absint',
				'select'   => 'sanitize_key',
			);
			$wp->add_setting(
				'nj_' . $key,
				array(
					'default'           => $d[ $key ] ?? '',
					'sanitize_callback' => $sanitize[ $type ] ?? 'sanitize_text_field',
					'transport'         => 'refresh',
				)
			);
			$wp->add_control(
				'nj_' . $key,
				array_merge(
					array(
						'section' => $section,
						'label'   => $label,
						'type'    => $type,
					),
					$extra
				)
			);
		};

		/* 1. Contact info */
		$wp->add_section(
			'nj_contact',
			array(
				'title' => '연락처 (Contact info)',
				'panel' => 'nj_panel',
			)
		);
		$add( 'nj_contact', 'phone', '대표 전화 (Phone)' );
		$add( 'nj_contact', 'email', '대표 이메일 (Email)', 'email' );
		$add( 'nj_contact', 'address', '주소 (Address)', 'textarea' );
		$add( 'nj_contact', 'facebook', 'Facebook URL', 'url' );
		$add( 'nj_contact', 'region', '상단 지역 문구 (Top bar text)' );
		$add(
			'nj_contact',
			'notify',
			'상담 문의 알림 받을 이메일 (Inquiry notification email)',
			'email',
			array( 'description' => 'Contact-form submissions are emailed here (and always saved under 상담 문의 in the dashboard). Leave empty to use the email above.' )
		);

		/* 2. Newspaper slideshow */
		$wp->add_section(
			'nj_paper',
			array(
				'title'       => '내집장만 슬라이드쇼 (Newspaper slideshow)',
				'panel'       => 'nj_panel',
				'description' => 'New issues are added under 내집장만 소식지 → 새 호 추가. They appear in the slideshow automatically.',
			)
		);
		$add(
			'nj_paper',
			'slider_style',
			'슬라이드쇼 스타일 (Slideshow style)',
			'select',
			array(
				'choices'     => nj_slider_styles(),
				'description' => 'See all styles live on the 슬라이드쇼 샘플 page.',
			)
		);
		$add(
			'nj_paper',
			'autoplay',
			'자동 넘김 초 (Autoplay seconds, 0 = off)',
			'number',
			array(
				'input_attrs' => array(
					'min' => 0,
					'max' => 20,
				),
			)
		);
		$add( 'nj_paper', 'paper_name', '제호 (Masthead title)' );
		$add( 'nj_paper', 'paper_kicker', '제호 위 작은 글씨 (Kicker)' );
		$add( 'nj_paper', 'paper_line1', '소개 문구 1' );
		$add( 'nj_paper', 'paper_line2', '소개 문구 2' );
		$add( 'nj_paper', 'paper_pub', '발행 문구 (Publisher)' );

		/* 3. Home sections */
		$wp->add_section(
			'nj_home',
			array(
				'title' => '홈 화면 섹션 (Home sections)',
				'panel' => 'nj_panel',
			)
		);
		foreach ( array(
			'buy_image'  => '“집을 사실 때” 이미지',
			'sell_image' => '“집을 파실 때” 이미지',
		) as $key => $label ) {
			$wp->add_setting(
				'nj_' . $key,
				array(
					'default'           => 0,
					'sanitize_callback' => 'absint',
				)
			);
			$wp->add_control(
				new WP_Customize_Media_Control(
					$wp,
					'nj_' . $key,
					array(
						'section'   => 'nj_home',
						'label'     => $label,
						'mime_type' => 'image',
					)
				)
			);
		}
		$add( 'nj_home', 'about_title', 'About 제목' );
		$add( 'nj_home', 'about_lead', 'About 본문 1', 'textarea' );
		$add( 'nj_home', 'about_text', 'About 본문 2', 'textarea' );
		$add( 'nj_home', 'years', '업력 (Years in business)', 'number' );
		$add( 'nj_home', 'show_agents', '홈에 에이전트 섹션 표시', 'checkbox' );
		$add( 'nj_home', 'show_contact', '홈에 상담 문의 섹션 표시', 'checkbox' );
		$add( 'nj_home', 'cta_title', '하단 문구 (Footer headline)', 'textarea' );

		/* 4. Brand colour */
		$wp->add_section(
			'nj_brand',
			array(
				'title'       => '브랜드 색상 (Brand color)',
				'panel'       => 'nj_panel',
				'description' => 'The whole site uses one color. All lighter/darker shades are generated from it automatically.',
			)
		);
		$wp->add_setting(
			'nj_brand_color',
			array(
				'default'           => $d['brand_color'],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp->add_control(
			new WP_Customize_Color_Control(
				$wp,
				'nj_brand_color',
				array(
					'section' => 'nj_brand',
					'label'   => '브랜드 색상',
				)
			)
		);
	}
);
