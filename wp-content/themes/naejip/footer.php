<?php
/**
 * Footer: consult banner + light footer.
 *
 * @package naejip
 */

$phone   = nj_mod( 'phone' );
$email   = nj_mod( 'email' );
$fb      = nj_mod( 'facebook' );
$archive = get_post_type_archive_link( 'nj_issue' );
?>
<?php if ( ! is_front_page() ) : ?>
	<section class="banner" aria-label="상담 안내">
		<div class="wrap">
			<div class="banner__box">
				<div>
					<p class="eyebrow eyebrow--light">무료 상담</p>
					<p class="banner__title"><?php echo esc_html( nj_mod( 'cta_title' ) ); ?></p>
				</div>
				<div class="banner__btns">
					<a class="btn btn--white" href="<?php echo esc_url( nj_contact_url() ); ?>">상담 예약 <?php nj_the_icon( 'arrow', 16 ); ?></a>
					<?php if ( $phone ) : ?>
						<a class="btn btn--glass num" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php nj_the_icon( 'phone', 16 ); ?> <?php echo esc_html( $phone ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<footer class="ftr">
	<div class="wrap">
		<div class="ftr__grid">
			<div class="ftr__brand">
				<?php nj_logo(); ?>
				<p class="ftr__about"><?php bloginfo( 'name' ); ?> · <?php echo esc_html( nj_mod( 'region' ) ); ?> 한인 부동산팀. <?php echo esc_html( nj_mod( 'paper_name' ) ); ?> 소식지를 무료로 발행합니다.</p>
				<?php if ( $archive ) : ?>
					<a class="ftr__paper" href="<?php echo esc_url( $archive ); ?>"><?php nj_the_icon( 'book', 16 ); ?> <?php echo esc_html( nj_mod( 'paper_name' ) ); ?> 전체 호 둘러보기</a>
				<?php endif; ?>
			</div>
			<nav class="ftr__col" aria-label="푸터 메뉴">
				<p class="ftr__k">바로가기</p>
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
				<p class="ftr__k">연락처</p>
				<ul class="ftr__contact">
					<li><?php nj_the_icon( 'pin', 16 ); ?><address><?php echo nl2br( esc_html( nj_mod( 'address' ) ) ); ?></address></li>
					<?php if ( $phone ) : ?>
						<li><?php nj_the_icon( 'phone', 16 ); ?><a class="num" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li><?php nj_the_icon( 'mail', 16 ); ?><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<?php endif; ?>
					<?php if ( $fb ) : ?>
						<li><?php nj_the_icon( 'facebook', 16 ); ?><a href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener">Facebook</a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
		<div class="ftr__base">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
			<?php $samples = get_page_by_path( 'slideshow-samples' ); ?>
			<?php if ( $samples ) : ?>
				<a href="<?php echo esc_url( get_permalink( $samples ) ); ?>">슬라이드쇼 스타일 비교</a>
			<?php endif; ?>
		</div>
	</div>
</footer>

<nav class="mbar" aria-label="빠른 연락">
	<?php if ( $phone ) : ?>
		<a href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php nj_the_icon( 'phone', 18 ); ?> 전화</a>
	<?php endif; ?>
	<?php if ( $archive ) : ?>
		<a href="<?php echo esc_url( $archive ); ?>"><?php nj_the_icon( 'book', 18 ); ?> 소식지</a>
	<?php endif; ?>
	<a class="mbar__main" href="<?php echo esc_url( nj_contact_url() ); ?>"><?php nj_the_icon( 'mail', 18 ); ?> 상담 예약</a>
</nav>

<dialog class="reader" data-reader-dialog aria-label="소식지 읽기">
	<div class="reader__bar">
		<p class="reader__title num" data-reader-name>내집장만</p>
		<div class="reader__actions">
			<a class="btn btn--soft btn--sm" href="#" target="_blank" rel="noopener" data-reader-ext><?php nj_the_icon( 'external', 15 ); ?> 새 창</a>
			<button type="button" class="icon-btn" data-reader-close><?php nj_the_icon( 'close', 22 ); ?><span class="sr-only">닫기</span></button>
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
