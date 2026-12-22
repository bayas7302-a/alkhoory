<?php
/**
 * Site footer.
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
$c       = mb_contact();
$privacy = mb_opt( 'privacy_url', get_privacy_policy_url() );
$social  = array( 'LinkedIn' => mb_opt( 'linkedin' ), 'YouTube' => mb_opt( 'youtube' ), 'Instagram' => mb_opt( 'instagram' ) );
?>
</main>
<!--mb:region:footer-->

<footer class="mb-footer">
	<div class="mb-container">
		<div class="mb-footer__top">
			<div class="mb-footer__brand" data-anim="fade">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Mabani Steel — Home"><?php echo mb_logo(); // phpcs:ignore ?></a>
				<p><?php echo esc_html( $c['brand'] ); ?></p>
			</div>
			<div class="mb-footer__card" data-anim="fade">
				<p class="mb-footer__card-title">Let’s Talk About Your Project.</p>
				<dl>
					<dt>Email</dt><dd><a href="<?php echo esc_url( mb_url( 'mailto' ) ); ?>"><?php echo esc_html( $c['email'] ); ?></a></dd>
					<dt>Phone</dt><dd><a href="<?php echo esc_url( mb_url( 'tel' ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a></dd>
					<dt>Location</dt><dd><?php echo esc_html( $c['address'] ); ?></dd>
				</dl>
				<?php echo mb_btn( 'Request a Quote', 'quote', 'primary' ); // phpcs:ignore ?>
			</div>
		</div>

		<nav class="mb-footer__cols" aria-label="Footer">
			<?php foreach ( mb_footer_cols() as $heading => $links ) : ?>
				<div class="mb-footer__col">
					<p class="mb-footer__heading"><?php echo esc_html( $heading ); ?></p>
					<ul>
						<?php foreach ( $links as $l ) : ?>
							<li><a href="<?php echo esc_url( mb_url( $l[1] ) ); ?>"><?php echo esc_html( $l[0] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</nav>

		<div class="mb-footer__bottom">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Mabani Steel. All rights reserved.</p>
			<ul>
				<li><?php if ( $privacy ) : ?><a href="<?php echo esc_url( $privacy ); ?>">Privacy</a><?php else : ?><span>Privacy</span><?php echo mb_todo( 'Privacy page content/URL' ); // phpcs:ignore ?><?php endif; ?></li>
				<?php foreach ( $social as $name => $url ) : ?>
					<li><?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $name ); ?></a><?php else : ?><span><?php echo esc_html( $name ); ?></span><?php echo mb_todo( $name . ' URL' ); // phpcs:ignore ?><?php endif; ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<button class="mb-top" type="button" aria-label="Back to top" data-top><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M9 15V3M4.5 7.5 9 3l4.5 4.5" stroke="currentColor" stroke-width="1.6" fill="none"/></svg></button>
</footer>

<!--mb:region:skip-->
<?php wp_footer(); ?>
</body>
</html>
