<?php
/**
 * Custom post types: newspaper issues, agents, inquiries.
 *
 * @package naejip-core
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'nj_register_post_types' );

/**
 * Register post types.
 */
function nj_register_post_types() {
	// 내집장만 소식지 — one post per printed issue. Featured image = cover.
	register_post_type(
		'nj_issue',
		array(
			'labels'        => array(
				'name'               => '내집장만 소식지',
				'singular_name'      => '소식지 호',
				'menu_name'          => '내집장만 소식지',
				'add_new'            => '새 호 추가',
				'add_new_item'       => '새 호 추가 (Add new issue)',
				'edit_item'          => '호 편집',
				'new_item'           => '새 호',
				'view_item'          => '호 보기',
				'search_items'       => '호 검색',
				'not_found'          => '등록된 호가 없습니다.',
				'all_items'          => '전체 호 (All issues)',
				'featured_image'     => '표지 이미지 (Cover)',
				'set_featured_image' => '표지 이미지 설정',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-media-document',
			'menu_position' => 5,
			'supports'      => array( 'title', 'thumbnail', 'excerpt' ),
			'has_archive'   => 'newspaper',
			'rewrite'       => array(
				'slug'       => 'newspaper',
				'with_front' => false,
			),
		)
	);

	// Agents.
	register_post_type(
		'nj_agent',
		array(
			'labels'             => array(
				'name'               => '에이전트',
				'singular_name'      => '에이전트',
				'menu_name'          => '에이전트 (Agents)',
				'add_new'            => '에이전트 추가',
				'add_new_item'       => '에이전트 추가',
				'edit_item'          => '에이전트 편집',
				'all_items'          => '전체 에이전트',
				'featured_image'     => '프로필 사진',
				'set_featured_image' => '프로필 사진 설정',
			),
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'menu_icon'          => 'dashicons-groups',
			'menu_position'      => 6,
			'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	// Contact form submissions — private, admin only.
	register_post_type(
		'nj_inquiry',
		array(
			'labels'          => array(
				'name'          => '상담 문의',
				'singular_name' => '상담 문의',
				'menu_name'     => '상담 문의 (Inquiries)',
				'edit_item'     => '문의 내용',
				'all_items'     => '전체 문의',
				'not_found'     => '아직 접수된 문의가 없습니다.',
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 7,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}

/* ------------------------------------------------------------------------
 * Issue helpers (used by the theme)
 * --------------------------------------------------------------------- */

/**
 * Get issues ordered newest first.
 *
 * @param int $limit -1 for all.
 * @return WP_Post[]
 */
function nj_get_issues( $limit = -1 ) {
	return get_posts(
		array(
			'post_type'      => 'nj_issue',
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
			'meta_key'       => '_nj_vol',
			'orderby'        => array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Normalised data for one issue.
 *
 * @param WP_Post|int $post Issue.
 * @return array
 */
function nj_issue_data( $post ) {
	$post   = get_post( $post );
	$vol    = (int) get_post_meta( $post->ID, '_nj_vol', true );
	$issuu  = (string) get_post_meta( $post->ID, '_nj_issuu_url', true );
	$pdf_id = (int) get_post_meta( $post->ID, '_nj_pdf_id', true );
	$pdf    = $pdf_id ? wp_get_attachment_url( $pdf_id ) : '';
	$thumb  = get_post_thumbnail_id( $post->ID );

	return array(
		'id'     => $post->ID,
		'vol'    => $vol,
		'title'  => get_the_title( $post ),
		'date'   => (string) get_post_meta( $post->ID, '_nj_issue_date', true ),
		'issuu'  => $issuu,
		'pdf'    => $pdf ? $pdf : '',
		'embed'  => nj_issue_embed_url( $issuu, $pdf ),
		'read'   => $pdf ? $pdf : ( $issuu ? $issuu : get_permalink( $post ) ),
		'link'   => get_permalink( $post ),
		'img'    => $thumb ? wp_get_attachment_image_url( $thumb, 'nj-cover' ) : '',
		'img_lg' => $thumb ? wp_get_attachment_image_url( $thumb, 'large' ) : '',
		'img_sm' => $thumb ? wp_get_attachment_image_url( $thumb, 'nj-cover-sm' ) : '',
	);
}

/**
 * Build an embeddable viewer URL from an Issuu link or an uploaded PDF.
 *
 * Issuu document links look like https://issuu.com/{user}/docs/{doc}; the
 * official embed player lives at https://e.issuu.com/embed.html?d={doc}&u={user}.
 *
 * @param string $issuu Issuu URL.
 * @param string $pdf   PDF URL.
 * @return string
 */
function nj_issue_embed_url( $issuu, $pdf = '' ) {
	if ( $pdf ) {
		return $pdf . '#view=FitH';
	}
	if ( $issuu && preg_match( '#issuu\.com/([^/]+)/docs/([^/?\#]+)#', $issuu, $m ) ) {
		return 'https://e.issuu.com/embed.html?d=' . rawurlencode( $m[2] ) . '&u=' . rawurlencode( $m[1] ) . '&hideIssuuLogo=true';
	}
	return '';
}

/* Admin list columns for issues. */
add_filter(
	'manage_nj_issue_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			if ( 'title' === $k ) {
				$new['nj_cover'] = '표지';
				$new['nj_vol']   = 'VOL.';
			}
			$new[ $k ] = $v;
		}
		$new['nj_link'] = '읽기 링크';
		return $new;
	}
);

add_action(
	'manage_nj_issue_posts_custom_column',
	function ( $col, $id ) {
		if ( 'nj_cover' === $col ) {
			echo get_the_post_thumbnail( $id, array( 46, 50 ), array( 'style' => 'width:46px;height:auto;border-radius:2px' ) );
		} elseif ( 'nj_vol' === $col ) {
			echo '<strong>' . esc_html( get_post_meta( $id, '_nj_vol', true ) ) . '</strong>';
		} elseif ( 'nj_link' === $col ) {
			$u = get_post_meta( $id, '_nj_issuu_url', true );
			echo $u ? '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener">Issuu ↗</a>' : '—';
			if ( get_post_meta( $id, '_nj_pdf_id', true ) ) {
				echo ' · PDF';
			}
		}
	},
	10,
	2
);

add_filter(
	'manage_edit-nj_issue_sortable_columns',
	function ( $cols ) {
		$cols['nj_vol'] = 'nj_vol';
		return $cols;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! $q->is_main_query() ) {
			return;
		}
		$is_issue_list = ( is_admin() && 'nj_issue' === $q->get( 'post_type' ) && ( ! $q->get( 'orderby' ) || 'nj_vol' === $q->get( 'orderby' ) ) )
			|| ( ! is_admin() && $q->is_post_type_archive( 'nj_issue' ) );
		if ( $is_issue_list ) {
			$q->set( 'meta_key', '_nj_vol' );
			$q->set( 'orderby', 'meta_value_num' );
			if ( ! is_admin() || ! $q->get( 'order' ) ) {
				$q->set( 'order', 'DESC' );
			}
			if ( ! is_admin() ) {
				$q->set( 'posts_per_page', -1 );
			}
		}
		if ( is_admin() && 'nj_agent' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'orderby', 'menu_order' );
			$q->set( 'order', 'ASC' );
		}
	}
);

/* Agent list columns. */
add_filter(
	'manage_nj_agent_posts_columns',
	function ( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'nj_photo' => '사진',
			'title'    => '이름 (영문)',
			'nj_ko'    => '한글 이름',
			'nj_role'  => '직함',
			'nj_phone' => '전화',
			'nj_order' => '순서',
		);
	}
);

add_action(
	'manage_nj_agent_posts_custom_column',
	function ( $col, $id ) {
		switch ( $col ) {
			case 'nj_photo':
				echo get_the_post_thumbnail( $id, array( 48, 48 ), array( 'style' => 'width:48px;height:48px;object-fit:cover;border-radius:50%' ) );
				break;
			case 'nj_ko':
				echo esc_html( get_post_meta( $id, '_nj_name_ko', true ) );
				break;
			case 'nj_role':
				echo esc_html( get_post_meta( $id, '_nj_role', true ) );
				break;
			case 'nj_phone':
				echo esc_html( get_post_meta( $id, '_nj_phone', true ) );
				break;
			case 'nj_order':
				echo (int) get_post_field( 'menu_order', $id );
				break;
		}
	},
	10,
	2
);

/**
 * Agents ordered by "Order" (menu_order).
 *
 * @param int $limit Limit.
 * @return WP_Post[]
 */
function nj_get_agents( $limit = -1 ) {
	return get_posts(
		array(
			'post_type'      => 'nj_agent',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
}

/*
 * The columns page (/news/) shares its slug with the category base
 * (/news/seminar/). Make sure /news/page/2/ paginates the columns page
 * instead of being read as a category called "page".
 */
add_action(
	'init',
	function () {
		$posts_page = (int) get_option( 'page_for_posts' );
		if ( ! $posts_page ) {
			return;
		}
		$slug = get_post_field( 'post_name', $posts_page );
		if ( $slug && trim( (string) get_option( 'category_base' ), '/' ) === $slug ) {
			add_rewrite_rule( '^' . preg_quote( $slug, '#' ) . '/page/?([0-9]{1,})/?$', 'index.php?pagename=' . $slug . '&paged=$matches[1]', 'top' );
		}
	},
	20
);

/* If the columns page changes, rebuild URL rules on the next request. */
add_action(
	'update_option_page_for_posts',
	function () {
		delete_option( 'rewrite_rules' );
	}
);
