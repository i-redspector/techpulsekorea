<?php
/**
 * Address / email / phone list.
 *
 * @package naejip
 */

$phone = nj_mod( 'phone' );
$email = nj_mod( 'email' );
?>
<dl class="cinfo">
	<div>
		<dt class="label label--muted"><?php nj_the_icon( 'pin', 15 ); ?> Address</dt>
		<dd><?php echo nl2br( esc_html( nj_mod( 'address' ) ) ); ?></dd>
	</div>
	<?php if ( $email ) : ?>
		<div>
			<dt class="label label--muted"><?php nj_the_icon( 'mail', 15 ); ?> Email us</dt>
			<dd><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></dd>
		</div>
	<?php endif; ?>
	<?php if ( $phone ) : ?>
		<div>
			<dt class="label label--muted"><?php nj_the_icon( 'phone', 15 ); ?> Call us</dt>
			<dd><a class="num" href="<?php echo esc_attr( nj_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd>
		</div>
	<?php endif; ?>
</dl>
