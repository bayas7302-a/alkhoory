<?php
/**
 * Blog article.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$aa_cat      = get_the_category();
	$aa_cat      = $aa_cat ? $aa_cat[0] : null;
	$aa_blog_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
	$aa_crumbs   = array( array( __( 'Home', 'al-aseel' ), home_url( '/' ) ), array( __( 'Blog', 'al-aseel' ), $aa_blog_url ) );
	if ( $aa_cat ) {
		$aa_crumbs[] = array( $aa_cat->name, null );
	}
	$aa_meta = ( $aa_cat ? '<a class="aa-badge" href="' . esc_url( get_category_link( $aa_cat ) ) . '">' . esc_html( $aa_cat->name ) . '</a> ' : '' )
		. '<span>' . esc_html(
			sprintf(
				/* translators: 1: author, 2: date, 3: reading time. */
				__( 'By %1$s · %2$s · %3$s', 'al-aseel' ),
				get_the_author(),
				get_the_date( 'j M Y' ),
				aa_reading_time()
			)
		) . '</span>';
	?>
	<main id="content" class="aa-article">
		<?php get_template_part( 'template-parts/blog/page-hero', null, array( 'crumbs' => $aa_crumbs, 'title' => get_the_title(), 'meta' => $aa_meta ) ); ?>

		<div class="aa-wrap aa-article__layout">
			<article <?php post_class( 'aa-article__main' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="aa-article__image aa-reveal"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="aa-article__content">
					<?php the_content(); ?>
				</div>
				<div class="aa-share">
					<span><?php esc_html_e( 'Share this article:', 'al-aseel' ); ?></span>
					<?php
					$aa_url   = rawurlencode( get_permalink() );
					$aa_title = rawurlencode( get_the_title() );
					?>
					<a href="https://wa.me/?text=<?php echo esc_attr( $aa_title . '%20' . $aa_url ); ?>" target="_blank" rel="noopener">WhatsApp</a>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $aa_url ); ?>" target="_blank" rel="noopener">Facebook</a>
					<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( $aa_url ); ?>" target="_blank" rel="noopener">LinkedIn</a>
					<button type="button" class="aa-share__copy" data-aa-copy="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Copy link', 'al-aseel' ); ?></button>
				</div>
			</article>

			<aside class="aa-article__sidebar">
				<div class="aa-side-cta aa-reveal">
					<h2><?php esc_html_e( 'Pigeon problem?', 'al-aseel' ); ?></h2>
					<p><?php esc_html_e( 'Book a free inspection. We clean, sanitize and install the right protection for your property.', 'al-aseel' ); ?></p>
					<a class="aa-btn aa-btn--primary" href="<?php echo esc_url( aa_contact( 'inspection_url' ) ); ?>"><?php esc_html_e( 'Book free inspection', 'al-aseel' ); ?> <span aria-hidden="true">→</span></a>
					<a class="aa-side-cta__wa" href="https://wa.me/<?php echo esc_attr( aa_contact( 'whatsapp_raw' ) ); ?>" target="_blank" rel="noopener">
						<?php
						/* translators: %s: phone number. */
						printf( esc_html__( 'or WhatsApp %s', 'al-aseel' ), esc_html( aa_contact( 'mobile' ) ) );
						?>
					</a>
				</div>
				<div class="aa-side-box aa-reveal">
					<h2 class="aa-side-box__title"><?php esc_html_e( 'Our bird control services', 'al-aseel' ); ?></h2>
					<ul class="aa-side-links">
						<?php
						$aa_services = array(
							__( 'Bird Net Installation', 'al-aseel' )    => '/bird-net-installation/',
							__( 'Bird Spikes Installation', 'al-aseel' ) => '/bird-spikes-installation/',
							__( 'Bird Repellent Gel', 'al-aseel' )       => '/bird-repellent-gel/',
							__( 'Bird Wire System', 'al-aseel' )         => '/bird-wire-system/',
						);
						foreach ( $aa_services as $aa_label => $aa_path ) {
							printf( '<li><a href="%s">%s <span aria-hidden="true">→</span></a></li>', esc_url( home_url( $aa_path ) ), esc_html( $aa_label ) );
						}
						?>
					</ul>
				</div>
				<?php
				$aa_related = new WP_Query(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => 3,
						'post__not_in'        => array( get_the_ID() ),
						'category__in'        => $aa_cat ? array( $aa_cat->term_id ) : array(),
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
				if ( $aa_related->have_posts() ) :
					?>
					<div class="aa-side-related aa-reveal">
						<h2 class="aa-side-box__title"><?php esc_html_e( 'Related articles', 'al-aseel' ); ?></h2>
						<ul>
							<?php
							while ( $aa_related->have_posts() ) :
								$aa_related->the_post();
								?>
								<li>
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'thumbnail' ); ?>
										<span><?php the_title(); ?></span>
									</a>
								</li>
							<?php endwhile; ?>
						</ul>
					</div>
					<?php
					wp_reset_postdata();
				endif;
				?>
			</aside>
		</div>

		<?php get_template_part( 'template-parts/blog/cta-band' ); ?>
	</main>
	<?php
endwhile;

get_footer();
