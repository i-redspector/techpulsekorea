<?php
/**
 * Office / email / phone chips.
 *
 * @package naejip
 */

$phone = nj_mod( 'phone' );
$email = nj_mod( 'email' );
?>
<ul class="cinfo">
	<?php if ( $phone ) : ?>
		<li><span class="cinfo__ico"><?php nj_the_icon( 'phone', 18 ); ?></span><span><small>전화</small><a class="num" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></span></li>
	<?php endif; ?>
	<?php if ( $email ) : ?>
		<li><span class="cinfo__ico"><?php nj_the_icon( 'mail', 18 ); ?></span><span><small>이메일</small><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></span></li>
	<?php endif; ?>
	<li><span class="cinfo__ico"><?php nj_the_icon( 'pin', 18 ); ?></span><span><small>사무실</small><?php echo nl2br( esc_html( nj_mod( 'address' ) ) ); ?></span></li>
</ul>
