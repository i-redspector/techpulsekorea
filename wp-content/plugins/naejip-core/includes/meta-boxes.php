<?php
/**
 * Edit screens: simple, labelled fields in Korean + English.
 *
 * @package naejip-core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		$issue_meta = array(
			'_nj_vol'        => 'integer',
			'_nj_issue_date' => 'string',
			'_nj_issuu_url'  => 'string',
			'_nj_pdf_id'     => 'integer',
		);
		foreach ( $issue_meta as $key => $type ) {
			register_post_meta(
				'nj_issue',
				$key,
				array(
					'type'          => $type,
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
		foreach ( array( '_nj_name_ko', '_nj_role', '_nj_phone', '_nj_email' ) as $key ) {
			register_post_meta(
				'nj_agent',
				$key,
				array(
					'type'          => 'string',
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
);

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'nj_issue_box', '소식지 정보 (Issue details)', 'nj_issue_box', 'nj_issue', 'normal', 'high' );
		add_meta_box( 'nj_agent_box', '에이전트 정보 (Agent details)', 'nj_agent_box', 'nj_agent', 'normal', 'high' );
		add_meta_box( 'nj_inquiry_box', '문의 내용 (Inquiry)', 'nj_inquiry_box', 'nj_inquiry', 'normal', 'high' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( $screen && 'nj_issue' === $screen->post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			wp_enqueue_media();
		}
	}
);

/**
 * Issue fields.
 *
 * @param WP_Post $post Post.
 */
function nj_issue_box( $post ) {
	wp_nonce_field( 'nj_save_meta', 'nj_meta_nonce' );
	$vol    = get_post_meta( $post->ID, '_nj_vol', true );
	$date   = get_post_meta( $post->ID, '_nj_issue_date', true );
	$issuu  = get_post_meta( $post->ID, '_nj_issuu_url', true );
	$pdf_id = (int) get_post_meta( $post->ID, '_nj_pdf_id', true );
	if ( '' === $vol && 'auto-draft' === $post->post_status ) {
		$latest = function_exists( 'nj_get_issues' ) ? nj_get_issues( 1 ) : array();
		$vol    = $latest ? (int) get_post_meta( $latest[0]->ID, '_nj_vol', true ) + 1 : 1;
	}
	?>
	<style>
		.nj-fields{display:grid;gap:14px;max-width:720px}
		.nj-fields label{font-weight:600;display:block;margin-bottom:4px}
		.nj-fields .description{margin:4px 0 0}
		.nj-fields input[type=text],.nj-fields input[type=url],.nj-fields input[type=number],.nj-fields input[type=email]{width:100%}
		.nj-help{background:#f0f6fc;border-left:4px solid #1d6cc5;padding:10px 14px;margin:0 0 6px}
	</style>
	<div class="nj-fields">
		<p class="nj-help"><strong>How to add a new issue:</strong> 1) Enter the volume number. 2) Paste the Issuu link <em>or</em> upload a PDF. 3) Set the cover with <em>표지 이미지 (Cover)</em> in the right sidebar. 4) Publish. The home-page slideshow updates automatically.</p>
		<div>
			<label for="nj_vol">VOL. (호수) *</label>
			<input type="number" min="1" id="nj_vol" name="nj_vol" value="<?php echo esc_attr( $vol ); ?>" style="max-width:140px">
		</div>
		<div>
			<label for="nj_issue_date">발행일 (Issue date)</label>
			<input type="text" id="nj_issue_date" name="nj_issue_date" value="<?php echo esc_attr( $date ); ?>" placeholder="2025.02" style="max-width:200px">
			<p class="description">Optional. e.g. 2025.02</p>
		</div>
		<div>
			<label for="nj_issuu_url">Issuu 링크 (Issuu link)</label>
			<input type="url" id="nj_issuu_url" name="nj_issuu_url" value="<?php echo esc_attr( $issuu ); ?>" placeholder="https://issuu.com/myhomeproject/docs/...">
			<p class="description">Readers can flip through this issue inside your website. Copy the address of the issue on issuu.com.</p>
		</div>
		<div>
			<label>PDF 파일 (optional — instead of Issuu)</label>
			<input type="hidden" id="nj_pdf_id" name="nj_pdf_id" value="<?php echo esc_attr( $pdf_id ? $pdf_id : '' ); ?>">
			<span id="nj_pdf_name"><?php echo $pdf_id ? esc_html( basename( (string) get_attached_file( $pdf_id ) ) ) : '선택된 파일 없음'; ?></span>
			<button type="button" class="button" id="nj_pdf_pick">PDF 선택 / 업로드</button>
			<button type="button" class="button-link-delete" id="nj_pdf_clear" <?php echo $pdf_id ? '' : 'hidden'; ?>>제거</button>
			<p class="description">If a PDF is set, it is used for the in-site reader instead of Issuu.</p>
		</div>
	</div>
	<script>
	(function(){
		var pick=document.getElementById('nj_pdf_pick'),clear=document.getElementById('nj_pdf_clear'),
			input=document.getElementById('nj_pdf_id'),name=document.getElementById('nj_pdf_name'),frame;
		pick.addEventListener('click',function(e){
			e.preventDefault();
			if(!frame){frame=wp.media({title:'PDF 선택',library:{type:'application/pdf'},button:{text:'사용하기'},multiple:false});
				frame.on('select',function(){var a=frame.state().get('selection').first().toJSON();input.value=a.id;name.textContent=a.filename;clear.hidden=false;});}
			frame.open();
		});
		clear.addEventListener('click',function(e){e.preventDefault();input.value='';name.textContent='선택된 파일 없음';clear.hidden=true;});
	})();
	</script>
	<?php
}

/**
 * Agent fields.
 *
 * @param WP_Post $post Post.
 */
function nj_agent_box( $post ) {
	wp_nonce_field( 'nj_save_meta', 'nj_meta_nonce' );
	$fields = array(
		'_nj_name_ko' => array( '한글 이름 (Korean name)', 'text', '예: 쥴리엣리' ),
		'_nj_role'    => array( '직함 (Title)', 'text', 'Agent · Realtor' ),
		'_nj_phone'   => array( '전화번호 (Phone)', 'text', '703-000-0000' ),
		'_nj_email'   => array( '이메일 (Email)', 'email', 'name@techpulsekorea.com' ),
	);
	echo '<div class="nj-fields" style="display:grid;gap:12px;max-width:560px">';
	echo '<p style="margin:0">The post title is the English name. Set the profile photo with <em>프로필 사진</em> in the sidebar, and the display order with <em>Order</em> under <em>Page Attributes</em> (lower = first).</p>';
	foreach ( $fields as $key => $f ) {
		printf(
			'<p style="margin:0"><label for="%1$s" style="font-weight:600;display:block">%2$s</label><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s" placeholder="%5$s"></p>',
			esc_attr( $key ),
			esc_html( $f[0] ),
			esc_attr( $f[1] ),
			esc_attr( get_post_meta( $post->ID, $key, true ) ),
			esc_attr( $f[2] )
		);
	}
	echo '</div>';
}

/**
 * Read-only inquiry view.
 *
 * @param WP_Post $post Post.
 */
function nj_inquiry_box( $post ) {
	$rows = array(
		'_nj_name'    => '이름',
		'_nj_phone'   => '전화번호',
		'_nj_email'   => '이메일',
		'_nj_type'    => '문의 유형',
		'_nj_message' => '문의 내용',
		'_nj_page'    => '보낸 페이지',
	);
	echo '<table class="widefat striped" style="max-width:820px"><tbody>';
	foreach ( $rows as $key => $label ) {
		$v = (string) get_post_meta( $post->ID, $key, true );
		if ( '_nj_email' === $key && $v ) {
			$v = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
		} elseif ( '_nj_phone' === $key && $v ) {
			$v = '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $v ) ) . '">' . esc_html( $v ) . '</a>';
		} else {
			$v = nl2br( esc_html( $v ) );
		}
		echo '<tr><th style="width:140px">' . esc_html( $label ) . '</th><td>' . $v . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<tr><th>접수 시간</th><td>' . esc_html( get_the_date( 'Y-m-d H:i', $post ) ) . '</td></tr>';
	echo '</tbody></table>';
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( ! isset( $_POST['nj_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nj_meta_nonce'] ), 'nj_save_meta' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( 'nj_issue' === $post->post_type ) {
			update_post_meta( $post_id, '_nj_vol', absint( $_POST['nj_vol'] ?? 0 ) );
			update_post_meta( $post_id, '_nj_issue_date', sanitize_text_field( wp_unslash( $_POST['nj_issue_date'] ?? '' ) ) );
			update_post_meta( $post_id, '_nj_issuu_url', esc_url_raw( wp_unslash( $_POST['nj_issuu_url'] ?? '' ) ) );
			update_post_meta( $post_id, '_nj_pdf_id', absint( $_POST['nj_pdf_id'] ?? 0 ) );
		}
		if ( 'nj_agent' === $post->post_type ) {
			update_post_meta( $post_id, '_nj_name_ko', sanitize_text_field( wp_unslash( $_POST['_nj_name_ko'] ?? '' ) ) );
			update_post_meta( $post_id, '_nj_role', sanitize_text_field( wp_unslash( $_POST['_nj_role'] ?? '' ) ) );
			update_post_meta( $post_id, '_nj_phone', sanitize_text_field( wp_unslash( $_POST['_nj_phone'] ?? '' ) ) );
			update_post_meta( $post_id, '_nj_email', sanitize_email( wp_unslash( $_POST['_nj_email'] ?? '' ) ) );
		}
	},
	10,
	2
);

/* Auto-fill an empty issue title as "내집장만 VOL. N". */
add_filter(
	'wp_insert_post_data',
	function ( $data, $postarr ) {
		if ( 'nj_issue' === $data['post_type'] && '' === trim( $data['post_title'] ) && ! empty( $postarr['nj_vol'] ) ) {
			$data['post_title'] = '내집장만 VOL. ' . absint( $postarr['nj_vol'] );
		}
		return $data;
	},
	10,
	2
);
