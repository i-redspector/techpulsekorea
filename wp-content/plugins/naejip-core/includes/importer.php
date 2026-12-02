<?php
/**
 * One-click demo import: Tools → 내집장만 Demo Import (or `wp naejip import`).
 *
 * Imports all 96 newspaper issues with their covers, every column/article,
 * the agents, the standard pages and the menus — using the original images
 * bundled in /demo/images. Safe to run more than once: existing items are
 * skipped, not duplicated.
 *
 * @package naejip-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ordered import steps. Each step processes a slice so shared hosting
 * time limits are never hit.
 *
 * @return array [ step => batch size ]
 */
function nj_import_steps() {
	return array(
		'setup'  => 1,
		'issues' => 8,
		'posts'  => 3,
		'agents' => 5,
		'pages'  => 1,
		'finish' => 1,
	);
}

/**
 * Load demo data.
 *
 * @return array
 */
function nj_demo_data() {
	static $data = null;
	if ( null === $data ) {
		$file = NJ_CORE_DIR . 'demo/data.json';
		$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$data = is_array( $data ) ? $data : array();
	}
	return $data;
}

/**
 * Import a bundled image into the Media Library (once) and return its ID.
 *
 * @param string $file   File name inside demo/images.
 * @param int    $parent Parent post.
 * @param string $alt    Alt text.
 * @return int Attachment ID or 0.
 */
function nj_import_image( $file, $parent = 0, $alt = '' ) {
	if ( ! $file ) {
		return 0;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'meta_key'       => '_nj_demo_file',
			'meta_value'     => $file,
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}
	$path = NJ_CORE_DIR . 'demo/images/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	copy( $path, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		$parent
	);
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return 0;
	}
	update_post_meta( $id, '_nj_demo_file', $file );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

/**
 * Find a previously imported item.
 *
 * @param string $type Post type.
 * @param string $key  Demo key.
 * @return int
 */
function nj_demo_find( $type, $key ) {
	$ids = get_posts(
		array(
			'post_type'      => $type,
			'post_status'    => 'any',
			'meta_key'       => '_nj_demo_key',
			'meta_value'     => $key,
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Run one slice of one step.
 *
 * @param string $step   Step name.
 * @param int    $offset Offset.
 * @return array { done:int, total:int }
 */
function nj_import_run( $step, $offset ) {
	$data  = nj_demo_data();
	$sizes = nj_import_steps();
	$batch = $sizes[ $step ] ?? 1;
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore
	}

	switch ( $step ) {
		case 'setup':
			$cats = array(
				'seminar'   => array( '부동산 세미나', '슈나이더 팀이 정성을 다해 준비한 부동산 오케스트라에 여러분을 초대합니다.' ),
				'info'      => array( '부동산 생생 정보', '부동산 관련 소식을 담아 보았습니다.' ),
				'home-care' => array( '내집관리', '내집은 내가 지킨다! 주택 관리에 대한 모든 정보를 한곳에 모았습니다.' ),
			);
			$order = 1;
			foreach ( $cats as $slug => $c ) {
				$term = get_term_by( 'slug', $slug, 'category' );
				if ( ! $term ) {
					$r = wp_insert_term(
						$c[0],
						'category',
						array(
							'slug'        => $slug,
							'description' => $c[1],
						)
					);
					$term_id = is_wp_error( $r ) ? 0 : $r['term_id'];
				} else {
					$term_id = $term->term_id;
				}
				if ( $term_id ) {
					update_term_meta( $term_id, 'nj_order', $order++ );
				}
			}
			update_option( 'permalink_structure', '/%postname%/' );
			update_option( 'category_base', 'news' );
			update_option( 'posts_per_page', 12 );
			update_option( 'timezone_string', 'America/New_York' );
			update_option( 'date_format', 'Y.m.d' );
			update_option( 'blogdescription', '버지니아 · 메릴랜드 · 워싱턴 D.C. 한인 부동산 — 내집장만 소식지' );
			$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
			if ( $hello ) {
				wp_delete_post( $hello->ID, true );
			}
			$sample = get_page_by_path( 'sample-page' );
			if ( $sample ) {
				wp_delete_post( $sample->ID, true );
			}
			return array(
				'done'  => 1,
				'total' => 1,
			);

		case 'issues':
			$items = $data['issues'] ?? array();
			foreach ( array_slice( $items, $offset, $batch ) as $it ) {
				$key = 'issue-' . $it['vol'];
				if ( nj_demo_find( 'nj_issue', $key ) ) {
					continue;
				}
				$id = wp_insert_post(
					array(
						'post_type'   => 'nj_issue',
						'post_status' => 'publish',
						'post_title'  => '내집장만 VOL. ' . $it['vol'],
						'post_name'   => 'vol-' . $it['vol'],
						// Older issues get older dates so default WP ordering also works.
						'post_date'   => gmdate( 'Y-m-d H:i:s', strtotime( '2019-10-01' ) + (int) $it['vol'] * 86400 ),
					)
				);
				if ( ! $id || is_wp_error( $id ) ) {
					continue;
				}
				update_post_meta( $id, '_nj_demo_key', $key );
				update_post_meta( $id, '_nj_vol', (int) $it['vol'] );
				update_post_meta( $id, '_nj_issuu_url', esc_url_raw( $it['issuu'] ) );
				$img = nj_import_image( $it['image'], $id, '내집장만 VOL. ' . $it['vol'] . ' 표지' );
				if ( $img ) {
					set_post_thumbnail( $id, $img );
				}
			}
			return array(
				'done'  => min( $offset + $batch, count( $items ) ),
				'total' => count( $items ),
			);

		case 'posts':
			$items = $data['posts'] ?? array();
			foreach ( array_slice( $items, $offset, $batch ) as $it ) {
				$key = 'post-' . $it['src_id'];
				if ( nj_demo_find( 'post', $key ) ) {
					continue;
				}
				$term    = get_term_by( 'slug', $it['cat'], 'category' );
				$is_ko   = (bool) preg_match( '/[\x{AC00}-\x{D7A3}]/u', $it['title'] );
				$content = $it['content'];
				$id      = wp_insert_post(
					array(
						'post_type'     => 'post',
						'post_status'   => 'publish',
						'post_title'    => $it['title'],
						'post_name'     => $is_ko ? 'column-' . $it['src_id'] : sanitize_title( $it['title'] ),
						'post_date'     => $it['date'],
						'post_content'  => '',
						'post_category' => $term ? array( $term->term_id ) : array(),
					)
				);
				if ( ! $id || is_wp_error( $id ) ) {
					continue;
				}
				update_post_meta( $id, '_nj_demo_key', $key );
				$content = preg_replace_callback(
					'/\{\{img:([^}]+)\}\}/',
					function ( $m ) use ( $id ) {
						$att = nj_import_image( $m[1], $id );
						$url = $att ? wp_get_attachment_image_url( $att, 'large' ) : '';
						return $url ? $url : '';
					},
					$content
				);
				wp_update_post(
					array(
						'ID'           => $id,
						'post_content' => $content,
					)
				);
				$img = nj_import_image( $it['image'], $id, $it['title'] );
				if ( $img ) {
					set_post_thumbnail( $id, $img );
				}
			}
			return array(
				'done'  => min( $offset + $batch, count( $items ) ),
				'total' => count( $items ),
			);

		case 'agents':
			$items = $data['agents'] ?? array();
			foreach ( array_slice( $items, $offset, $batch ) as $it ) {
				$key = 'agent-' . sanitize_title( $it['name'] );
				if ( nj_demo_find( 'nj_agent', $key ) ) {
					continue;
				}
				$id = wp_insert_post(
					array(
						'post_type'   => 'nj_agent',
						'post_status' => 'publish',
						'post_title'  => $it['name'],
						'menu_order'  => (int) $it['order'],
					)
				);
				if ( ! $id || is_wp_error( $id ) ) {
					continue;
				}
				update_post_meta( $id, '_nj_demo_key', $key );
				update_post_meta( $id, '_nj_name_ko', $it['ko'] );
				update_post_meta( $id, '_nj_role', $it['role'] );
				update_post_meta( $id, '_nj_phone', $it['phone'] );
				update_post_meta( $id, '_nj_email', $it['email'] );
				$img = nj_import_image( $it['image'], $id, trim( $it['ko'] . ' ' . $it['name'] ) );
				if ( $img ) {
					set_post_thumbnail( $id, $img );
				}
			}
			return array(
				'done'  => min( $offset + $batch, count( $items ) ),
				'total' => count( $items ),
			);

		case 'pages':
			$pages = array(
				'home'              => array( '홈', '', '' ),
				'news'              => array( '소식과 칼럼', '', '' ),
				'agents'            => array( '에이전트 소개', 'page-templates/template-agents.php', '버지니아 · 메릴랜드 · 워싱턴 D.C. 한인 부동산 전문가들이 직접 상담해 드립니다.' ),
				'contact'           => array( '상담 문의', 'page-templates/template-contact.php', '집을 사실 때, 파실 때 — 무엇이든 편하게 물어보세요. 담당 에이전트가 빠르게 연락드립니다.' ),
				'mortgage-calculator' => array( '모기지 계산기', 'page-templates/template-mortgage.php', '집 가격, 다운페이, 이자율을 입력하면 예상 월 납부액을 바로 계산해 드립니다.' ),
				'slideshow-samples' => array( '슬라이드쇼 샘플', 'page-templates/template-slideshow-samples.php', '내집장만 표지로 만든 슬라이드쇼 5가지입니다. 마음에 드는 방식을 고르시면 [외모 → 사용자 정의하기]에서 바로 바꿀 수 있습니다.' ),
			);
			$ids = array();
			foreach ( $pages as $slug => $p ) {
				$page = get_page_by_path( $slug );
				if ( $page ) {
					$ids[ $slug ] = $page->ID;
					continue;
				}
				$ids[ $slug ] = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => $p[0],
						'post_name'    => $slug,
						'post_content' => $p[2] ? '<!-- wp:paragraph --><p>' . $p[2] . '</p><!-- /wp:paragraph -->' : '',
					)
				);
				if ( $p[1] ) {
					update_post_meta( $ids[ $slug ], '_wp_page_template', $p[1] );
				}
			}
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $ids['home'] );
			update_option( 'page_for_posts', $ids['news'] );

			nj_import_menus( $ids );
			return array(
				'done'  => 1,
				'total' => 1,
			);

		case 'finish':
			$imgs = $data['images'] ?? array();
			foreach ( array( 'buy', 'sell' ) as $k ) {
				if ( ! empty( $imgs[ $k ] ) ) {
					$id = nj_import_image( $imgs[ $k ] );
					if ( $id && ! get_theme_mod( 'nj_' . $k . '_image' ) ) {
						set_theme_mod( 'nj_' . $k . '_image', $id );
					}
				}
			}
			update_option( 'nj_demo_imported', time() );
			flush_rewrite_rules();
			return array(
				'done'  => 1,
				'total' => 1,
			);
	}
	return array(
		'done'  => 1,
		'total' => 1,
	);
}

/**
 * Create the header + footer menus.
 *
 * @param array $ids Page IDs by slug.
 */
function nj_import_menus( $ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$build = function ( $name, $with_contact ) use ( $ids ) {
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			return $menu->term_id;
		}
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return 0;
		}
		$i   = 1;
		$add = function ( $args ) use ( $menu_id, &$i ) {
			wp_update_nav_menu_item( $menu_id, 0, array_merge( array( 'menu-item-status' => 'publish', 'menu-item-position' => $i++ ), $args ) );
		};
		$add(
			array(
				'menu-item-title' => '소식지',
				'menu-item-url'   => home_url( '/newspaper/' ),
				'menu-item-type'  => 'custom',
			)
		);
		$labels = array(
			'seminar'   => '세미나',
			'info'      => '생생 정보',
			'home-care' => '내집관리',
		);
		foreach ( $labels as $slug => $label ) {
			$t = get_term_by( 'slug', $slug, 'category' );
			if ( $t ) {
				$add(
					array(
						'menu-item-title'     => $label,
						'menu-item-object'    => 'category',
						'menu-item-object-id' => $t->term_id,
						'menu-item-type'      => 'taxonomy',
					)
				);
			}
		}
		foreach ( array( 'agents' => '에이전트', 'mortgage-calculator' => '모기지 계산기' ) as $slug => $label ) {
			$add(
				array(
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-type'      => 'post_type',
				)
			);
		}
		if ( $with_contact ) {
			$add(
				array(
					'menu-item-title'     => '상담 문의',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids['contact'],
					'menu-item-type'      => 'post_type',
				)
			);
		}
		return $menu_id;
	};

	$locations['primary'] = $build( '메인 메뉴 (Main)', false );
	$locations['footer']  = $build( '푸터 메뉴 (Footer)', true );
	set_theme_mod( 'nav_menu_locations', $locations );
}

/* ------------------------------------------------------------------------
 * Admin screen (Tools → 내집장만 Demo Import)
 * --------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_management_page( '내집장만 Demo Import', '내집장만 Demo Import', 'manage_options', 'nj-import', 'nj_import_screen' );
	}
);

add_action(
	'admin_notices',
	function () {
		if ( get_option( 'nj_demo_imported' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && 'tools_page_nj-import' === $screen->id ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>The Schneider Team:</strong> 사이트 콘텐츠(소식지 96호, 칼럼, 에이전트, 메뉴)를 한 번에 불러오세요 → <a class="button button-primary" href="' . esc_url( admin_url( 'tools.php?page=nj-import' ) ) . '">Demo Import 실행</a></p></div>';
	}
);

/**
 * Render import screen.
 */
function nj_import_screen() {
	$data  = nj_demo_data();
	$steps = nj_import_steps();
	?>
	<div class="wrap">
		<h1>내집장만 Demo Import</h1>
		<p style="max-width:720px">This imports your website content in one go: <strong><?php echo count( $data['issues'] ?? array() ); ?> newspaper issues</strong> with covers, <strong><?php echo count( $data['posts'] ?? array() ); ?> columns/articles</strong>, <strong><?php echo count( $data['agents'] ?? array() ); ?> agents</strong>, the pages (홈, 에이전트, 상담 문의, 모기지 계산기, 슬라이드쇼 샘플) and menus. It uses the original images bundled with this plugin. Running it again will not create duplicates.</p>
		<?php if ( get_option( 'nj_demo_imported' ) ) : ?>
			<div class="notice notice-success inline"><p>✅ Imported on <?php echo esc_html( wp_date( 'Y-m-d H:i', (int) get_option( 'nj_demo_imported' ) ) ); ?>. <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">View site →</a></p></div>
		<?php endif; ?>
		<p><button class="button button-primary button-hero" id="nj-run">Import content / 콘텐츠 불러오기</button></p>
		<div id="nj-progress" hidden style="max-width:640px">
			<div style="height:12px;background:#e5e7eb;border-radius:6px;overflow:hidden"><div id="nj-bar" style="height:100%;width:0;background:#1d6cc5;transition:width .3s"></div></div>
			<p id="nj-status">Starting…</p>
		</div>
	</div>
	<script>
	(function(){
		var steps=<?php echo wp_json_encode( array_keys( $steps ) ); ?>,nonce=<?php echo wp_json_encode( wp_create_nonce( 'nj_import' ) ); ?>,
			labels={setup:'Categories & settings',issues:'Newspaper issues + covers',posts:'Columns & articles',agents:'Agents',pages:'Pages & menus',finish:'Finishing'};
		var btn=document.getElementById('nj-run'),bar=document.getElementById('nj-bar'),st=document.getElementById('nj-status');
		function run(si,off){
			if(si>=steps.length){bar.style.width='100%';st.innerHTML='✅ Done! <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">View your site →</a>';return;}
			var fd=new FormData();fd.append('action','nj_import_step');fd.append('step',steps[si]);fd.append('offset',off);fd.append('_ajax_nonce',nonce);
			fetch(ajaxurl,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json();}).then(function(r){
				if(!r.success){throw new Error(r.data||'error');}
				var d=r.data;st.textContent=labels[steps[si]]+' — '+d.done+' / '+d.total;
				bar.style.width=Math.round(((si+(d.done/d.total))/steps.length)*100)+'%';
				if(d.done<d.total){run(si,d.done);}else{run(si+1,0);}
			}).catch(function(e){st.textContent='Error: '+e.message+' — click the button again to resume.';btn.disabled=false;});
		}
		btn.addEventListener('click',function(){btn.disabled=true;document.getElementById('nj-progress').hidden=false;run(0,0);});
	})();
	</script>
	<?php
}

add_action(
	'wp_ajax_nj_import_step',
	function () {
		check_ajax_referer( 'nj_import' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'permission' );
		}
		$step = sanitize_key( wp_unslash( $_POST['step'] ?? '' ) );
		if ( ! isset( nj_import_steps()[ $step ] ) ) {
			wp_send_json_error( 'bad step' );
		}
		wp_send_json_success( nj_import_run( $step, absint( $_POST['offset'] ?? 0 ) ) );
	}
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Import all demo content: `wp naejip import`.
	 */
	WP_CLI::add_command(
		'naejip import',
		function () {
			foreach ( nj_import_steps() as $step => $size ) {
				$off = 0;
				do {
					$r   = nj_import_run( $step, $off );
					$off = $r['done'];
					WP_CLI::log( sprintf( '%s %d/%d', $step, $r['done'], $r['total'] ) );
				} while ( $r['done'] < $r['total'] );
			}
			WP_CLI::success( 'Demo content imported.' );
		}
	);
}
