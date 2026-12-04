<?php
/**
 * Dark page hero used by blog, archive, search, single and 404 templates.
 *
 * Expects $args: crumbs (array of [label, url|null]), title, intro (optional), meta (optional HTML).
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

$aa_crumbs = isset( $args['crumbs'] ) ? $args['crumbs'] : array();
?>
<section class="aa-tpl-hero">
	<div class="aa-wrap aa-tpl-hero__inner aa-reveal">
		<?php if ( $aa_crumbs ) : ?>
			<nav class="aa-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'al-aseel' ); ?>">
				<?php foreach ( $aa_crumbs as $aa_i => $aa_crumb ) : ?>
					<?php if ( $aa_i ) : ?><span class="aa-crumbs__sep" aria-hidden="true">/</span><?php endif; ?>
					<?php if ( ! empty( $aa_crumb[1] ) ) : ?>
						<a href="<?php echo esc_url( $aa_crumb[1] ); ?>"><?php echo esc_html( $aa_crumb[0] ); ?></a>
					<?php else : ?>
						<span class="aa-crumbs__current" aria-current="page"><?php echo esc_html( $aa_crumb[0] ); ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<h1 class="aa-tpl-hero__title"><?php echo esc_html( $args['title'] ); ?></h1>
		<?php if ( ! empty( $args['meta'] ) ) : ?>
			<div class="aa-tpl-hero__meta"><?php echo wp_kses_post( $args['meta'] ); ?></div>
		<?php endif; ?>
		<?php if ( ! empty( $args['intro'] ) ) : ?>
			<p class="aa-tpl-hero__intro"><?php echo esc_html( $args['intro'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
