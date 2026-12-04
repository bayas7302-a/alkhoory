<?php
/**
 * Post card for blog grids.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

$aa_featured = ! empty( $args['featured'] );
$aa_cat      = get_the_category();
$aa_cat      = $aa_cat ? $aa_cat[0] : null;
?>
<article <?php post_class( $aa_featured ? 'aa-post-card aa-post-card--featured aa-reveal' : 'aa-post-card aa-reveal' ); ?>>
	<a class="aa-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( $aa_featured ? 'large' : 'medium_large', array( 'loading' => $aa_featured ? 'eager' : 'lazy' ) );
		} else {
			echo '<span class="aa-post-card__placeholder"></span>';
		}
		?>
	</a>
	<div class="aa-post-card__body">
		<?php if ( $aa_featured ) : ?>
			<span class="aa-post-card__kicker"><?php esc_html_e( 'Featured', 'al-aseel' ); ?></span>
		<?php endif; ?>
		<div class="aa-post-card__meta">
			<?php if ( $aa_cat ) : ?>
				<a class="aa-badge" href="<?php echo esc_url( get_category_link( $aa_cat ) ); ?>"><?php echo esc_html( $aa_cat->name ); ?></a>
			<?php endif; ?>
			<span><?php echo esc_html( get_the_date( $aa_featured ? 'j M Y' : 'M Y' ) ); ?> · <?php echo esc_html( aa_reading_time() ); ?></span>
		</div>
		<h2 class="aa-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="aa-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), $aa_featured ? 32 : 18 ) ); ?></p>
		<a class="aa-post-card__more" href="<?php the_permalink(); ?>"><?php echo $aa_featured ? esc_html__( 'Read article', 'al-aseel' ) : esc_html__( 'Read more', 'al-aseel' ); ?> <span aria-hidden="true">→</span></a>
	</div>
</article>
