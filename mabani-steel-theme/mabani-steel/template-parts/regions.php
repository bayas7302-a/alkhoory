<?php
/**
 * Region cards (Home + Facilities).
 *
 * @package Mabani
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="mb-gp__regions">
	<div class="mb-regions" data-stagger>
		<?php foreach ( mb_regions() as $r ) : ?>
			<article class="mb-region" data-item>
				<span class="mb-region__bar" aria-hidden="true"></span>
				<h3><?php echo esc_html( $r[0] ); ?></h3>
				<p class="mb-region__countries"><?php echo esc_html( $r[1] ); ?></p>
				<p><?php echo esc_html( $r[2] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
	<p class="mb-gp__note">Countries listed reflect projects supplied and offices in Mabani’s current records.</p>
</div>
