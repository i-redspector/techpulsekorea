<?php
/**
 * Small rendering helpers.
 *
 * @package naejip
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icons (stroke, 24px grid).
 *
 * @param string $name Icon.
 * @param int    $size Size.
 * @return string
 */
function nj_icon( $name, $size = 18 ) {
	$paths = array(
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-ne' => '<path d="M7 17L17 7M9 7h8v8"/>',
		'prev'     => '<path d="M15 6l-6 6 6 6"/>',
		'next'     => '<path d="M9 6l6 6-6 6"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'pin'      => '<path d="M12 21s-7-6.1-7-11a7 7 0 0114 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'play'     => '<path d="M8 5v14l11-7z"/>',
		'pause'    => '<path d="M8 5v14M16 5v14"/>',
		'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/>',
		'book'     => '<path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2zM4 5v16M19 19v2H6"/>',
		'link'     => '<path d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1M14 10a4 4 0 00-5.7 0l-3 3a4 4 0 005.7 5.7l1-1"/>',
		'share'    => '<circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="M8.2 10.8l7.6-4.4M8.2 13.2l7.6 4.4"/>',
		'facebook' => '<path d="M14 8h3V4h-3a4 4 0 00-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>',
		'calc'     => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01M16 16h.01"/>',
		'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5"/>',
		'check'    => '<path d="M5 12l5 5 9-10"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="ico ico--%1$s" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="%2$d" height="%2$d" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$paths[ $name ]
	);
}

/**
 * Print an icon.
 *
 * @param string $name Icon.
 * @param int    $size Size.
 */
function nj_the_icon( $name, $size = 18 ) {
	echo nj_icon( $name, $size ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Logo: uploaded custom logo, else the typographic Schneider Team mark.
 *
 * @param string $variant brand|white.
 * @param string $tag     Wrapper tag.
 */
function nj_logo( $variant = 'brand', $tag = 'a' ) {
	if ( 'brand' === $variant && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<%1$s %2$s class="logo logo--%3$s" aria-label="%4$s"><span aria-hidden="true">THE</span><span aria-hidden="true">SCHNEIDER</span><span aria-hidden="true">TEAM</span></%1$s>',
		tag_escape( $tag ),
		'a' === $tag ? 'href="' . esc_url( home_url( '/' ) ) . '"' : '',
		esc_attr( $variant ),
		esc_attr( get_bloginfo( 'name' ) . ' 홈' )
	);
}

/**
 * tel: href.
 *
 * @param string $phone Phone.
 * @return string
 */
function nj_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * Number of published issues.
 *
 * @return int
 */
function nj_issue_count() {
	$c = wp_count_posts( 'nj_issue' );
	return isset( $c->publish ) ? (int) $c->publish : 0;
}

/**
 * Number of agents.
 *
 * @return int
 */
function nj_agent_count() {
	$c = wp_count_posts( 'nj_agent' );
	return isset( $c->publish ) ? (int) $c->publish : 0;
}

/**
 * Data attributes that open an issue in the in-site reader.
 *
 * @param array $d Issue data.
 * @return string
 */
function nj_reader_attrs( $d ) {
	return sprintf(
		'href="%1$s" data-reader="%2$s" data-reader-title="%3$s" data-reader-link="%4$s"',
		esc_url( $d['link'] ),
		esc_attr( $d['embed'] ),
		esc_attr( 'VOL. ' . $d['vol'] ),
		esc_url( $d['issuu'] ? $d['issuu'] : $d['read'] )
	);
}

/**
 * Category label for a post.
 *
 * @param int $post_id Post.
 * @return WP_Term|null
 */
function nj_primary_term( $post_id = 0 ) {
	$terms = get_the_category( $post_id ? $post_id : get_the_ID() );
	return $terms ? $terms[0] : null;
}

/**
 * Page header block.
 *
 * @param string $kicker Small label.
 * @param string $title  Title.
 * @param string $desc   Description.
 * @param string $side   Right label.
 */
function nj_page_header( $kicker, $title, $desc = '', $side = '' ) {
	?>
	<header class="ph">
		<div class="wrap">
			<div class="ph__top">
				<p class="label"><?php echo esc_html( $kicker ); ?></p>
				<p class="label label--muted"><?php echo esc_html( $side ? $side : get_bloginfo( 'name' ) ); ?></p>
			</div>
			<div class="rule rule--double"></div>
			<div class="ph__main">
				<h1 class="ph__title"><?php echo esc_html( $title ); ?></h1>
				<?php if ( $desc ) : ?>
					<p class="lead ph__desc"><?php echo wp_kses_post( $desc ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</header>
	<?php
}

/**
 * Post card.
 *
 * @param WP_Post|int $post    Post.
 * @param string      $variant grid|lead|row.
 */
function nj_post_card( $post, $variant = 'grid' ) {
	$post = get_post( $post );
	$term = nj_primary_term( $post->ID );
	$img  = get_the_post_thumbnail(
		$post,
		'nj-card',
		array(
			'loading' => 'lazy',
			'alt'     => '',
		)
	);
	?>
	<article class="pc pc--<?php echo esc_attr( $variant ); ?>">
		<a class="pc__a" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			<div class="pc__media">
				<?php
				if ( $img ) {
					echo $img; // phpcs:ignore WordPress.Security.EscapeOutput
				} else {
					echo '<span class="pc__ph">' . esc_html( $term ? $term->name : get_bloginfo( 'name' ) ) . '</span>';
				}
				?>
			</div>
			<div class="pc__body">
				<p class="pc__meta label">
					<?php if ( $term ) : ?>
						<span><?php echo esc_html( $term->name ); ?></span>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d', $post ) ); ?></time>
				</p>
				<h3 class="pc__title"><?php echo esc_html( get_the_title( $post ) ); ?></h3>
				<?php if ( 'row' !== $variant ) : ?>
					<p class="pc__ex"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), 'lead' === $variant ? 38 : 26, '…' ) ); ?></p>
				<?php endif; ?>
				<span class="pc__more">자세히 읽기 <?php nj_the_icon( 'arrow', 15 ); ?></span>
			</div>
		</a>
	</article>
	<?php
}

/**
 * Agent card.
 *
 * @param WP_Post $agent Agent post.
 */
function nj_agent_card( $agent ) {
	$ko    = get_post_meta( $agent->ID, '_nj_name_ko', true );
	$role  = get_post_meta( $agent->ID, '_nj_role', true );
	$phone = get_post_meta( $agent->ID, '_nj_phone', true );
	$email = get_post_meta( $agent->ID, '_nj_email', true );
	$name  = get_the_title( $agent );
	?>
	<article class="ag">
		<div class="ag__photo">
			<?php
			if ( has_post_thumbnail( $agent ) ) {
				echo get_the_post_thumbnail(
					$agent,
					'nj-square',
					array(
						'alt'     => trim( $ko . ' ' . $name ) . ' 사진',
						'loading' => 'lazy',
					)
				);
			} else {
				echo '<div class="ag__nophoto">';
				nj_logo( 'brand', 'span' );
				echo '<span class="label label--muted">사진 준비 중</span></div>';
			}
			?>
		</div>
		<div class="ag__body">
			<h3 class="ag__name">
				<?php if ( $ko ) : ?>
					<span class="ag__ko"><?php echo esc_html( $ko ); ?></span>
				<?php endif; ?>
				<span class="ag__en"><?php echo esc_html( $name ); ?></span>
			</h3>
			<?php if ( $role ) : ?>
				<p class="label ag__role"><?php echo esc_html( $role ); ?></p>
			<?php endif; ?>
			<?php if ( $phone || $email ) : ?>
				<ul class="ag__links">
					<?php if ( $phone ) : ?>
						<li><a href="<?php echo esc_attr( nj_tel( $phone ) ); ?>" aria-label="<?php echo esc_attr( $name . ' 전화 ' . $phone ); ?>"><?php nj_the_icon( 'phone', 15 ); ?><span class="num"><?php echo esc_html( $phone ); ?></span></a></li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( $email ); ?>" aria-label="<?php echo esc_attr( $name . ' 이메일' ); ?>"><?php nj_the_icon( 'mail', 15 ); ?><span>이메일</span></a></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Numbered pagination.
 */
function nj_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'list',
			'prev_text' => nj_icon( 'prev', 16 ) . '<span class="sr-only">이전</span>',
			'next_text' => '<span class="sr-only">다음</span>' . nj_icon( 'next', 16 ),
		)
	);
	if ( $links ) {
		echo '<nav class="pager" aria-label="페이지">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/**
 * Category tabs for the columns listing.
 */
function nj_column_tabs() {
	$posts_page = (int) get_option( 'page_for_posts' );
	$all_url    = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
	$current    = is_category() ? get_queried_object_id() : 0;
	echo '<nav class="tabs" aria-label="칼럼 분류"><ul>';
	printf( '<li><a class="tab" href="%s"%s>전체</a></li>', esc_url( $all_url ), $current ? '' : ' aria-current="page"' );
	foreach ( nj_column_terms() as $t ) {
		printf(
			'<li><a class="tab" href="%s"%s>%s</a></li>',
			esc_url( get_term_link( $t ) ),
			$current === $t->term_id ? ' aria-current="page"' : '',
			esc_html( $t->name )
		);
	}
	echo '</ul></nav>';
}

/**
 * Contact form (handled by the Naejip Core plugin).
 *
 * @param string $context Where it is shown.
 */
function nj_contact_form( $context = 'page' ) {
	if ( ! function_exists( 'nj_inquiry_types' ) ) {
		echo '<p>Contact form requires the Naejip Core plugin.</p>';
		return;
	}
	$sent = isset( $_GET['sent'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$err  = isset( $_GET['err'] ) ? sanitize_key( wp_unslash( $_GET['err'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$msgs = array(
		'required' => '이름과 연락처(전화 또는 이메일)를 입력해 주세요.',
		'expired'  => '페이지가 오래되어 전송되지 않았습니다. 다시 시도해 주세요.',
		'busy'     => '잠시 후 다시 시도해 주세요.',
	);
	?>
	<form class="cform" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<?php if ( $sent ) : ?>
			<div class="cform__ok" role="status"><?php nj_the_icon( 'check', 22 ); ?><div><strong>문의가 접수되었습니다.</strong><br>담당 에이전트가 빠르게 연락드리겠습니다. 감사합니다!</div></div>
		<?php elseif ( $err && isset( $msgs[ $err ] ) ) : ?>
			<div class="cform__err" role="alert"><?php echo esc_html( $msgs[ $err ] ); ?></div>
		<?php endif; ?>
		<input type="hidden" name="action" value="nj_contact">
		<input type="hidden" name="nj_t" value="<?php echo esc_attr( (string) time() ); ?>">
		<?php wp_nonce_field( 'nj_contact', 'nj_contact_nonce' ); ?>
		<div class="hp" aria-hidden="true"><label>Website <input type="text" name="nj_website" tabindex="-1" autocomplete="off"></label></div>
		<div class="cform__grid">
			<p class="field">
				<label for="nj_name_<?php echo esc_attr( $context ); ?>">이름 <span aria-hidden="true">*</span></label>
				<input id="nj_name_<?php echo esc_attr( $context ); ?>" name="nj_name" type="text" required autocomplete="name">
			</p>
			<p class="field">
				<label for="nj_phone_<?php echo esc_attr( $context ); ?>">전화번호</label>
				<input id="nj_phone_<?php echo esc_attr( $context ); ?>" name="nj_phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="703-000-0000">
			</p>
			<p class="field field--full">
				<label for="nj_email_<?php echo esc_attr( $context ); ?>">이메일</label>
				<input id="nj_email_<?php echo esc_attr( $context ); ?>" name="nj_email" type="email" autocomplete="email">
			</p>
			<p class="field field--full">
				<label for="nj_type_<?php echo esc_attr( $context ); ?>">문의 유형</label>
				<select id="nj_type_<?php echo esc_attr( $context ); ?>" name="nj_type">
					<?php foreach ( nj_inquiry_types() as $k => $label ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $type, $k ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field field--full">
				<label for="nj_message_<?php echo esc_attr( $context ); ?>">문의 내용</label>
				<textarea id="nj_message_<?php echo esc_attr( $context ); ?>" name="nj_message" rows="5" placeholder="관심 지역, 예산, 일정 등을 적어주시면 더 정확히 안내해 드립니다."></textarea>
			</p>
		</div>
		<div class="cform__foot">
			<button class="btn btn--solid" type="submit">보내기 <?php nj_the_icon( 'arrow', 16 ); ?></button>
			<p class="cform__note">* 이름과 전화 또는 이메일 중 하나는 필수입니다. 입력하신 정보는 상담 목적으로만 사용됩니다.</p>
		</div>
	</form>
	<?php
}

/**
 * URL of the contact page (falls back to the home contact section).
 *
 * @return string
 */
function nj_contact_url() {
	$p = get_page_by_path( 'contact' );
	return $p ? get_permalink( $p ) : home_url( '/#contact' );
}

/**
 * Menu fallback before menus are created.
 *
 * @param array $args Args.
 */
function nj_menu_fallback( $args ) {
	$items = array( home_url( '/newspaper/' ) => '소식지' );
	foreach ( nj_column_terms() as $t ) {
		$items[ get_term_link( $t ) ] = $t->name;
	}
	foreach ( array( 'agents' => '에이전트', 'mortgage-calculator' => '모기지 계산기' ) as $slug => $label ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$items[ get_permalink( $p ) ] = $label;
		}
	}
	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $url => $label ) {
		echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
