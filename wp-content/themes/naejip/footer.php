<?php
/**
 * Footer.
 *
 * @package naejip
 */

$phone = nj_mod( 'phone' );
$email = nj_mod( 'email' );
$fb    = nj_mod( 'facebook' );
?>
<footer class="ftr">
	<div class="wrap">
		<div class="ftr__cta">
			<p class="label"><?php bloginfo( 'name' ); ?></p>
			<h2 class="ftr__h"><?php echo esc_html( nj_mod( 'cta_title' ) ); ?></h2>
			<div class="ftr__btns">
				<a class="btn btn--white" href="<?php echo esc_url( nj_contact_url() ); ?>">상담 문의 <?php nj_the_icon( 'arrow', 16 ); ?></a>
				<?php if ( $phone ) : ?>
					<a class="btn btn--ghost-light num" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php nj_the_icon( 'phone', 16 ); ?> <?php echo esc_html( $phone ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="ftr__grid">
			<div class="ftr__brand">
				<?php nj_logo( 'white' ); ?>
				<address class="ftr__addr"><?php echo nl2br( esc_html( nj_mod( 'address' ) ) ); ?></address>
			</div>
			<nav class="ftr__col" aria-label="푸터 메뉴">
				<p class="label ftr__k">Menu</p>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'nj_menu_fallback',
					)
				);
				?>
			</nav>
			<div class="ftr__col">
				<p class="label ftr__k">Contact</p>
				<ul>
					<?php if ( $phone ) : ?>
						<li><a class="num" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<?php endif; ?>
					<?php if ( $fb ) : ?>
						<li><a href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener">Facebook <?php nj_the_icon( 'arrow-ne', 14 ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
			<div class="ftr__col">
				<p class="label ftr__k">내집장만</p>
				<ul>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'nj_issue' ) ? get_post_type_archive_link( 'nj_issue' ) : home_url( '/newspaper/' ) ); ?>">지난 호 전체 보기</a></li>
					<?php $samples = get_page_by_path( 'slideshow-samples' ); ?>
					<?php if ( $samples ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $samples ) ); ?>">슬라이드쇼 샘플</a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>">사이트 검색</a></li>
				</ul>
			</div>
		</div>

		<div class="ftr__mark" aria-hidden="true">THE SCHNEIDER TEAM</div>

		<div class="ftr__base">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
			<p><?php echo esc_html( preg_replace( '/\s*한인 부동산\s*$/u', '', nj_mod( 'region' ) ) ); ?></p>
		</div>
	</div>
</footer>

<div class="mbar" aria-label="빠른 연락">
	<?php if ( $phone ) : ?>
		<a href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php nj_the_icon( 'phone', 18 ); ?> 전화하기</a>
	<?php endif; ?>
	<a class="mbar__main" href="<?php echo esc_url( nj_contact_url() ); ?>"><?php nj_the_icon( 'mail', 18 ); ?> 상담 문의</a>
</div>

<dialog class="reader" data-reader-dialog aria-label="소식지 읽기">
	<div class="reader__bar">
		<p class="reader__title serif num" data-reader-name>내집장만</p>
		<div class="reader__actions">
			<a class="btn btn--line btn--sm" href="#" target="_blank" rel="noopener" data-reader-ext><?php nj_the_icon( 'external', 15 ); ?> 새 창에서 보기</a>
			<button type="button" class="icon-btn" data-reader-close><?php nj_the_icon( 'close', 24 ); ?><span class="sr-only">닫기</span></button>
		</div>
	</div>
	<div class="reader__stage">
		<div class="reader__loading" aria-hidden="true"><span></span></div>
		<iframe title="내집장만 소식지" data-reader-frame allow="fullscreen" allowfullscreen loading="lazy"></iframe>
	</div>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
