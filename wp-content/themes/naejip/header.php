<?php
/**
 * Header.
 *
 * @package naejip
 */

$phone = nj_mod( 'phone' );
$email = nj_mod( 'email' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="<?php echo esc_attr( get_theme_mod( 'nj_brand_color', '#1d6cc5' ) ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">본문으로 바로가기</a>

<div class="topbar">
	<div class="wrap topbar__in">
		<p><?php echo esc_html( nj_mod( 'region' ) ); ?></p>
		<?php if ( $email ) : ?>
			<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
		<?php endif; ?>
	</div>
</div>

<header class="hdr" data-hdr>
	<div class="wrap hdr__in">
		<?php nj_logo(); ?>
		<nav class="nav" aria-label="메인 메뉴">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav__list',
					'depth'          => 2,
					'fallback_cb'    => 'nj_menu_fallback',
				)
			);
			?>
		</nav>
		<div class="hdr__actions">
			<?php if ( $phone ) : ?>
				<a class="hdr__tel num" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php nj_the_icon( 'phone', 16 ); ?><span><?php echo esc_html( $phone ); ?></span></a>
			<?php endif; ?>
			<a class="btn btn--solid btn--sm" href="<?php echo esc_url( nj_contact_url() ); ?>">상담 문의</a>
			<button class="hdr__burger" type="button" aria-expanded="false" aria-controls="drawer" data-drawer-open>
				<?php nj_the_icon( 'menu', 24 ); ?><span class="sr-only">메뉴 열기</span>
			</button>
		</div>
	</div>
</header>

<div class="drawer" id="drawer" hidden data-drawer>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="메뉴">
		<div class="drawer__top">
			<?php nj_logo(); ?>
			<button type="button" class="icon-btn" data-drawer-close><?php nj_the_icon( 'close', 24 ); ?><span class="sr-only">메뉴 닫기</span></button>
		</div>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'drawer__list',
				'depth'          => 1,
				'fallback_cb'    => 'nj_menu_fallback',
			)
		);
		?>
		<div class="drawer__foot">
			<?php if ( $phone ) : ?>
				<a class="btn btn--line" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php nj_the_icon( 'phone', 16 ); ?> <?php echo esc_html( $phone ); ?></a>
			<?php endif; ?>
			<a class="btn btn--solid" href="<?php echo esc_url( nj_contact_url() ); ?>">상담 문의 <?php nj_the_icon( 'arrow', 16 ); ?></a>
		</div>
	</div>
</div>
