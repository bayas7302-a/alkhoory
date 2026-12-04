<?php
/**
 * Blog index (the page set as "Posts page"), also used for category and search results.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

get_header();

$aa_blog_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
$aa_title    = __( 'Bird Control & Pest Control Tips', 'al-aseel' );
$aa_intro    = __( 'Practical advice from our team on keeping pigeons and pests away from your home or business in Dubai.', 'al-aseel' );
$aa_crumbs   = array( array( __( 'Home', 'al-aseel' ), home_url( '/' ) ), array( __( 'Blog', 'al-aseel' ), null ) );

if ( is_category() ) {
	$aa_title  = single_cat_title( '', false );
	$aa_intro  = wp_strip_all_tags( category_description() );
	$aa_crumbs = array( array( __( 'Home', 'al-aseel' ), home_url( '/' ) ), array( __( 'Blog', 'al-aseel' ), $aa_blog_url ), array( $aa_title, null ) );
} elseif ( is_search() ) {
	/* translators: %s: search term. */
	$aa_title  = sprintf( __( 'Search: %s', 'al-aseel' ), get_search_query() );
	$aa_intro  = '';
	$aa_crumbs = array( array( __( 'Home', 'al-aseel' ), home_url( '/' ) ), array( __( 'Blog', 'al-aseel' ), $aa_blog_url ), array( __( 'Search', 'al-aseel' ), null ) );
} elseif ( is_archive() ) {
	$aa_title  = wp_strip_all_tags( get_the_archive_title() );
	$aa_intro  = '';
	$aa_crumbs = array( array( __( 'Home', 'al-aseel' ), home_url( '/' ) ), array( __( 'Blog', 'al-aseel' ), $aa_blog_url ), array( $aa_title, null ) );
}
?>
<main id="content" class="aa-blog">
	<?php get_template_part( 'template-parts/blog/page-hero', null, array( 'crumbs' => $aa_crumbs, 'title' => $aa_title, 'intro' => $aa_intro ) ); ?>

	<section class="aa-blog__body">
		<div class="aa-wrap">
			<div class="aa-blog__toolbar">
				<nav class="aa-chips" aria-label="<?php esc_attr_e( 'Blog categories', 'al-aseel' ); ?>">
					<a class="aa-chip<?php echo ( ! is_category() && ! is_search() ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( $aa_blog_url ); ?>"><?php esc_html_e( 'All articles', 'al-aseel' ); ?></a>
					<?php
					foreach ( get_categories( array( 'hide_empty' => true, 'exclude' => get_option( 'default_category' ) ) ) as $aa_term ) {
						printf(
							'<a class="aa-chip%s" href="%s">%s</a>',
							is_category( $aa_term->term_id ) ? ' is-active' : '',
							esc_url( get_category_link( $aa_term ) ),
							esc_html( $aa_term->name )
						);
					}
					?>
				</nav>
				<form class="aa-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="aa-blog-search"><?php esc_html_e( 'Search articles', 'al-aseel' ); ?></label>
					<input id="aa-blog-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles', 'al-aseel' ); ?>">
					<input type="hidden" name="post_type" value="post">
				</form>
			</div>

			<?php if ( have_posts() ) : ?>
				<?php
				$aa_first = ! is_paged() && ! is_search();
				if ( $aa_first ) {
					the_post();
					get_template_part( 'template-parts/blog/card', null, array( 'featured' => true ) );
				}
				?>
				<div class="aa-post-grid">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/blog/card' );
					}
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'class'     => 'aa-pagination',
						'mid_size'  => 1,
						'prev_text' => '←<span class="screen-reader-text">' . esc_html__( 'Previous page', 'al-aseel' ) . '</span>',
						'next_text' => '→<span class="screen-reader-text">' . esc_html__( 'Next page', 'al-aseel' ) . '</span>',
					)
				);
				?>
			<?php else : ?>
				<div class="aa-empty">
					<h2><?php esc_html_e( 'No articles found', 'al-aseel' ); ?></h2>
					<p><?php esc_html_e( 'Try another search, or browse all articles.', 'al-aseel' ); ?></p>
					<a class="aa-btn aa-btn--primary" href="<?php echo esc_url( $aa_blog_url ); ?>"><?php esc_html_e( 'All articles', 'al-aseel' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/blog/cta-band', null, array( 'title' => __( 'Have a bird or pest problem now?', 'al-aseel' ) ) ); ?>
</main>
<?php
get_footer();
