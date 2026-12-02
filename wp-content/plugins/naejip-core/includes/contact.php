<?php
/**
 * Contact form: every submission is saved under "상담 문의" in the dashboard
 * AND emailed, so no lead is lost even if email delivery fails.
 *
 * @package naejip-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inquiry type options.
 *
 * @return array
 */
function nj_inquiry_types() {
	return array(
		'buy'      => '집 구입 (Buying)',
		'sell'     => '집 판매 (Selling)',
		'seminar'  => '세미나 참가 (Seminar)',
		'paper'    => '소식지 / 광고 (Newspaper & Ads)',
		'mortgage' => '모기지 상담 (Mortgage)',
		'other'    => '기타 (Other)',
	);
}

add_action( 'admin_post_nopriv_nj_contact', 'nj_handle_contact' );
add_action( 'admin_post_nj_contact', 'nj_handle_contact' );

/**
 * Handle a contact form POST.
 */
function nj_handle_contact() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'sent', 'err' ), $back );

	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'err', $code, $back ) . '#contact-form' );
		exit;
	};

	if ( ! isset( $_POST['nj_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nj_contact_nonce'] ), 'nj_contact' ) ) {
		$fail( 'expired' );
	}

	// Honeypot + minimum fill time (bots submit instantly).
	$started = isset( $_POST['nj_t'] ) ? (int) $_POST['nj_t'] : 0;
	if ( ! empty( $_POST['nj_website'] ) || ( $started && time() - $started < 3 ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['nj_name'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['nj_phone'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['nj_email'] ?? '' ) );
	$type    = sanitize_key( wp_unslash( $_POST['nj_type'] ?? 'other' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['nj_message'] ?? '' ) );
	$types   = nj_inquiry_types();
	$type    = isset( $types[ $type ] ) ? $type : 'other';

	if ( '' === $name || ( '' === $phone && ! is_email( $email ) ) ) {
		$fail( 'required' );
	}

	// Simple per-IP throttle: max 5 submissions / 10 minutes.
	$ip_key = 'nj_contact_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$fail( 'busy' );
	}
	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$id = wp_insert_post(
		array(
			'post_type'   => 'nj_inquiry',
			'post_status' => 'private',
			'post_title'  => sprintf( '%s — %s', $name, $types[ $type ] ),
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_nj_name', $name );
		update_post_meta( $id, '_nj_phone', $phone );
		update_post_meta( $id, '_nj_email', $email );
		update_post_meta( $id, '_nj_type', $types[ $type ] );
		update_post_meta( $id, '_nj_message', $message );
		update_post_meta( $id, '_nj_page', esc_url_raw( $back ) );
	}

	$to = nj_setting( 'notify' );
	$to = is_email( $to ) ? $to : nj_setting( 'email' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	$body  = "새 상담 문의가 접수되었습니다.\n\n";
	$body .= "이름: {$name}\n전화: {$phone}\n이메일: {$email}\n유형: {$types[ $type ]}\n\n{$message}\n\n";
	$body .= '대시보드에서 보기: ' . admin_url( 'edit.php?post_type=nj_inquiry' );
	$headers = array();
	if ( is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}
	wp_mail( $to, '[웹사이트 상담 문의] ' . $name . ' — ' . $types[ $type ], $body, $headers );

	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
	exit;
}

/* Unread-count bubble on the admin menu. */
add_action(
	'admin_menu',
	function () {
		global $menu;
		$new = get_posts(
			array(
				'post_type'      => 'nj_inquiry',
				'post_status'    => 'private',
				'date_query'     => array( array( 'after' => '7 days ago' ) ),
				'fields'         => 'ids',
				'posts_per_page' => 99,
			)
		);
		if ( ! $new ) {
			return;
		}
		foreach ( (array) $menu as $i => $item ) {
			if ( isset( $item[2] ) && 'edit.php?post_type=nj_inquiry' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . count( $new ) . '</span></span>'; // phpcs:ignore
			}
		}
	},
	99
);

add_filter(
	'manage_nj_inquiry_posts_columns',
	function () {
		return array(
			'cb'       => '<input type="checkbox">',
			'title'    => '이름 / 유형',
			'nj_phone' => '전화',
			'nj_email' => '이메일',
			'date'     => '접수일',
		);
	}
);
add_action(
	'manage_nj_inquiry_posts_custom_column',
	function ( $col, $id ) {
		if ( 'nj_phone' === $col ) {
			echo esc_html( get_post_meta( $id, '_nj_phone', true ) );
		} elseif ( 'nj_email' === $col ) {
			echo esc_html( get_post_meta( $id, '_nj_email', true ) );
		}
	},
	10,
	2
);
