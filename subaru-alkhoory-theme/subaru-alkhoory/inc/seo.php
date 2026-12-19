<?php
/**
 * SEO: per-page title / description / share image / "hide from search engines" (edited in Elementor →
 * Page Settings → SEO), robots rules, canonical links, sitemap clean-up, Open Graph and structured data.
 * Steps aside for description / Open Graph / canonical when a dedicated SEO plugin is active.
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function subaru_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

// Hello outputs its own description tag; ours replaces it (richer fallback chain).
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );

/* -------------------------------------------------------------------------
 * Per-page SEO fields (Elementor → Page Settings → SEO)
 * ---------------------------------------------------------------------- */

/**
 * Add the "SEO" section to the Elementor Page Settings of pages and posts.
 *
 * @param \Elementor\Core\Base\Document $document Document.
 */
function subaru_seo_document_controls( $document ) {
	if ( ! $document instanceof \Elementor\Core\DocumentTypes\PageBase ) {
		return;
	}
	$document->start_controls_section(
		'subaru_seo_section',
		array(
			'label' => __( 'SEO (Google & sharing)', 'subaru-alkhoory' ),
			'tab'   => \Elementor\Controls_Manager::TAB_SETTINGS,
		)
	);
	$document->add_control(
		'subaru_seo_title',
		array(
			'label'       => __( 'SEO title', 'subaru-alkhoory' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'description' => __( 'The blue headline in Google results and the browser tab. Aim for 50–60 characters. Leave empty for "Page name – Subaru UAE | Al Khoory Automobiles".', 'subaru-alkhoory' ),
		)
	);
	$document->add_control(
		'subaru_seo_description',
		array(
			'label'       => __( 'Meta description', 'subaru-alkhoory' ),
			'type'        => \Elementor\Controls_Manager::TEXTAREA,
			'rows'        => 4,
			'description' => __( 'The grey text under the headline in Google results. Aim for 140–160 characters that describe the page and invite the click.', 'subaru-alkhoory' ),
		)
	);
	$document->add_control(
		'subaru_seo_image',
		array(
			'label'       => __( 'Share image', 'subaru-alkhoory' ),
			'type'        => \Elementor\Controls_Manager::MEDIA,
			'description' => __( 'Shown when the page is shared on WhatsApp, Facebook, LinkedIn etc. Best size 1200 × 630 px. Leave empty to use the Featured Image.', 'subaru-alkhoory' ),
		)
	);
	$document->add_control(
		'subaru_seo_noindex',
		array(
			'label'        => __( 'Hide from search engines', 'subaru-alkhoory' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'description'  => __( 'Turn on only for pages that should not appear in Google (e.g. thank-you or test pages).', 'subaru-alkhoory' ),
		)
	);
	$document->end_controls_section();
}
add_action( 'elementor/documents/register_controls', 'subaru_seo_document_controls' );

/**
 * One SEO field for a post (from Elementor page settings).
 *
 * @param string   $key     subaru_seo_title | subaru_seo_description | subaru_seo_image | subaru_seo_noindex.
 * @param int|null $post_id Post ID (default: queried object).
 * @return mixed
 */
function subaru_seo_field( $key, $post_id = null ) {
	if ( null === $post_id ) {
		if ( ! is_singular() && ! ( is_home() && get_option( 'page_for_posts' ) ) ) {
			return '';
		}
		$post_id = is_home() ? (int) get_option( 'page_for_posts' ) : get_queried_object_id();
	}
	$settings = get_post_meta( (int) $post_id, '_elementor_page_settings', true );
	return is_array( $settings ) && isset( $settings[ $key ] ) ? $settings[ $key ] : '';
}

/* -------------------------------------------------------------------------
 * Title
 * ---------------------------------------------------------------------- */

/**
 * Use the page's own SEO title when one is set.
 *
 * @param string $title Title.
 * @return string
 */
function subaru_seo_document_title( $title ) {
	$custom = trim( (string) subaru_seo_field( 'subaru_seo_title' ) );
	return '' !== $custom ? $custom : $title;
}
add_filter( 'pre_get_document_title', 'subaru_seo_document_title', 20 );

/**
 * News posts have long headlines: use the short brand "Subaru UAE" after them so the title fits in Google.
 *
 * @param array $parts Title parts.
 * @return array
 */
function subaru_seo_title_parts( $parts ) {
	if ( is_singular( 'post' ) ) {
		$parts['site'] = 'Subaru UAE';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'subaru_seo_title_parts' );

/* -------------------------------------------------------------------------
 * Description
 * ---------------------------------------------------------------------- */

/**
 * Description for the current view.
 *
 * @return string
 */
function subaru_meta_description() {
	$desc = trim( (string) subaru_seo_field( 'subaru_seo_description' ) );
	if ( '' === $desc && is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$desc = has_excerpt( $post ) ? $post->post_excerpt : '';
			if ( ! $desc && is_front_page() ) {
				$desc = get_bloginfo( 'description' );
			}
			if ( ! $desc ) {
				$desc = subaru_seo_elementor_intro( $post->ID );
				if ( ! $desc ) {
					$desc = subaru_seo_strip_breadcrumb( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), get_the_title( $post ) );
				}
				$desc = wp_trim_words( $desc, 28, '…' );
			}
		}
	} elseif ( '' === $desc && ( is_category() || is_tax() ) ) {
		$desc = term_description();
	} elseif ( '' === $desc && is_home() ) {
		$id   = (int) get_option( 'page_for_posts' );
		$desc = $id && has_excerpt( $id ) ? get_the_excerpt( $id ) : __( 'The latest Subaru UAE news, model spotlights, driving tips, technology insights and adventure guides.', 'subaru-alkhoory' );
	}
	if ( ! $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $desc ) ) );
	return apply_filters( 'subaru_meta_description', $desc );
}

/**
 * First real paragraph of an Elementor page (80+ characters), skipping the breadcrumb, small
 * labels and headings at the top. Used when the page has no SEO description or excerpt.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function subaru_seo_elementor_intro( $post_id ) {
	$data = json_decode( (string) get_post_meta( $post_id, '_elementor_data', true ), true );
	if ( ! is_array( $data ) ) {
		return '';
	}
	$stack = $data;
	while ( $stack ) {
		$el = array_shift( $stack );
		if ( ! is_array( $el ) ) {
			continue;
		}
		$type = isset( $el['widgetType'] ) ? $el['widgetType'] : ( isset( $el['elType'] ) ? $el['elType'] : '' );
		if ( in_array( $type, array( 'e-paragraph', 'text-editor' ), true ) && ! empty( $el['settings'] ) ) {
			$val = isset( $el['settings']['paragraph'] ) ? $el['settings']['paragraph'] : ( isset( $el['settings']['editor'] ) ? $el['settings']['editor'] : '' );
			while ( is_array( $val ) && isset( $val['value'] ) ) {
				$val = $val['value'];
			}
			$text = is_string( $val ) ? trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $val ), ENT_QUOTES, 'UTF-8' ) ) ) : '';
			if ( strlen( $text ) >= 80 && false === strpos( $text, ' / ' ) ) {
				return $text;
			}
		}
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			$stack = array_merge( $el['elements'], $stack ); // Depth-first, in page order.
		}
	}
	return '';
}

/**
 * Last resort for non-Elementor content: drop a leading "Home / … /" breadcrumb trail.
 *
 * @param string $text  Plain page text.
 * @param string $title Page title.
 * @return string
 */
function subaru_seo_strip_breadcrumb( $text, $title ) {
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );
	if ( 0 !== stripos( $text, 'Home' ) ) {
		return $text;
	}
	$title = trim( wp_strip_all_tags( (string) $title ) );
	$text  = trim( preg_replace( '#^Home(\s*/\s*[^/]{1,40}?)*\s*/\s*#u', '', $text ) );
	if ( '' !== $title && 0 === stripos( $text, $title ) ) {
		$text = trim( substr( $text, strlen( $title ) ) );
	}
	return $text;
}

/* -------------------------------------------------------------------------
 * Robots: keep thin / duplicate views out of Google
 * ---------------------------------------------------------------------- */

/**
 * Should the current view be kept out of search results?
 *
 * @return bool
 */
function subaru_seo_is_noindex() {
	if ( is_search() || is_404() || is_tag() || is_author() || is_date() || is_attachment() ) {
		return true; // Thin or duplicate listings: tag/author/date archives, search results, media pages.
	}
	return 'yes' === subaru_seo_field( 'subaru_seo_noindex' );
}

/**
 * Add noindex,follow where needed (links on those pages are still followed).
 *
 * @param array $robots Robots directives.
 * @return array
 */
function subaru_seo_robots( $robots ) {
	if ( subaru_seo_is_noindex() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'subaru_seo_robots', 20 );

/**
 * Author archives would reveal login usernames (e.g. /author/admin/) and duplicate the Newsroom:
 * answer them with a real 404.
 */
function subaru_seo_disable_author_archives() {
	if ( is_author() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'subaru_seo_disable_author_archives', 0 );

/* -------------------------------------------------------------------------
 * Canonical links for listing pages (WordPress only prints them for single pages)
 * ---------------------------------------------------------------------- */

/**
 * Canonical URL of the current view.
 *
 * @return string
 */
function subaru_seo_canonical_url() {
	if ( is_singular() ) {
		return (string) wp_get_canonical_url();
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( is_home() || is_category() || is_tax() ) {
		return $paged > 1 ? get_pagenum_link( $paged ) : ( is_home() ? get_permalink( (int) get_option( 'page_for_posts' ) ) : get_term_link( get_queried_object() ) );
	}
	return '';
}

/**
 * Print the canonical link on listing pages.
 */
function subaru_seo_archive_canonical() {
	if ( subaru_has_seo_plugin() || is_singular() || subaru_seo_is_noindex() ) {
		return;
	}
	$url = subaru_seo_canonical_url();
	if ( $url && ! is_wp_error( $url ) ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'subaru_seo_archive_canonical', 3 );

/* -------------------------------------------------------------------------
 * XML sitemap: only pages that should be found in Google
 * ---------------------------------------------------------------------- */

/**
 * Drop the user (author) sitemap.
 *
 * @param \WP_Sitemaps_Provider $provider Provider.
 * @param string                $name     Name.
 * @return \WP_Sitemaps_Provider|false
 */
function subaru_seo_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'subaru_seo_sitemap_providers', 10, 2 );

/**
 * Drop tag archives from the sitemap (they are noindex).
 *
 * @param array $taxonomies Taxonomies.
 * @return array
 */
function subaru_seo_sitemap_taxonomies( $taxonomies ) {
	unset( $taxonomies['post_tag'] );
	return $taxonomies;
}
add_filter( 'wp_sitemaps_taxonomies', 'subaru_seo_sitemap_taxonomies' );

/**
 * Leave pages/posts switched to "Hide from search engines" out of the sitemap.
 *
 * @param array $args Query args.
 * @return array
 */
function subaru_seo_sitemap_exclude( $args ) {
	$hidden = get_posts(
		array(
			'post_type'      => array( 'page', 'post' ),
			'post_status'    => 'publish',
			'fields'         => 'ids',
			'posts_per_page' => 200,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_elementor_page_settings',
					'value'   => '"subaru_seo_noindex";s:3:"yes"',
					'compare' => 'LIKE',
				),
			),
		)
	);
	if ( $hidden ) {
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), $hidden );
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'subaru_seo_sitemap_exclude' );

/* -------------------------------------------------------------------------
 * Description + Open Graph / Twitter tags
 * ---------------------------------------------------------------------- */

/**
 * Share image for the current view: SEO share image → featured image → home page's image.
 *
 * @return string URL or ''.
 */
function subaru_seo_share_image() {
	$img = subaru_seo_field( 'subaru_seo_image' );
	if ( is_array( $img ) && ! empty( $img['id'] ) ) {
		$url = wp_get_attachment_image_url( (int) $img['id'], 'large' );
		if ( $url ) {
			return $url;
		}
	}
	if ( is_array( $img ) && ! empty( $img['url'] ) ) {
		return $img['url'];
	}
	if ( is_singular() && has_post_thumbnail() ) {
		return (string) get_the_post_thumbnail_url( null, 'large' );
	}
	$front = (int) get_option( 'page_on_front' );
	if ( $front ) {
		$fimg = subaru_seo_field( 'subaru_seo_image', $front );
		if ( is_array( $fimg ) && ! empty( $fimg['id'] ) && wp_get_attachment_image_url( (int) $fimg['id'], 'large' ) ) {
			return wp_get_attachment_image_url( (int) $fimg['id'], 'large' );
		}
		if ( has_post_thumbnail( $front ) ) {
			return (string) get_the_post_thumbnail_url( $front, 'large' );
		}
	}
	return '';
}

/**
 * Print description + OG tags when no SEO plugin handles them.
 */
function subaru_head_meta() {
	if ( subaru_has_seo_plugin() ) {
		return;
	}
	$desc = subaru_meta_description();
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	$title = wp_get_document_title();
	$url   = subaru_seo_canonical_url();
	$url   = $url && ! is_wp_error( $url ) ? $url : home_url( add_query_arg( array() ) );
	$image = subaru_seo_share_image();
	echo '<meta property="og:locale" content="en_AE">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'subaru_head_meta', 2 );

/* -------------------------------------------------------------------------
 * Structured data (schema.org)
 * ---------------------------------------------------------------------- */

/**
 * Structured data graph: WebSite, AutoDealer, BreadcrumbList (inner pages), BlogPosting (news posts).
 */
function subaru_jsonld() {
	$home  = home_url( '/' );
	$phone = subaru_setting( 'phone' );
	$email = subaru_setting( 'email' );
	$same  = array_values( array_filter( array( subaru_setting( 'social_instagram' ), subaru_setting( 'social_facebook' ), subaru_setting( 'social_linkedin' ), subaru_setting( 'social_youtube' ) ) ) );

	$dealer = array(
		'@type'                     => 'AutoDealer',
		'@id'                       => $home . '#dealer',
		'name'                      => 'Al Khoory Automobiles – Subaru',
		'alternateName'             => 'Subaru UAE',
		'description'               => get_bloginfo( 'description' ),
		'url'                       => $home,
		'logo'                      => subaru_logo_url( 'dark' ),
		'image'                     => subaru_logo_url( 'dark' ),
		'telephone'                 => $phone ? $phone : '+971 4 314 6218',
		'email'                     => $email ? $email : 'info@subaru-uae.com',
		'brand'                     => array(
			'@type' => 'Brand',
			'name'  => 'Subaru',
		),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Dubai',
			'addressCountry'  => 'AE',
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => '09:30',
				'closes'    => '20:00',
			),
		),
		'areaServed'                => array(
			array(
				'@type' => 'City',
				'name'  => 'Dubai',
			),
			array(
				'@type' => 'AdministrativeArea',
				'name'  => 'Northern Emirates',
			),
		),
		'department'                => array(
			array(
				'@type'     => 'AutoRepair',
				'name'      => 'Subaru Service & Parts Centre – Dubai',
				'telephone' => '+971 4 314 6228',
				'email'     => 'servicedxb@alkhoory.com',
				'address'   => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => 'Dubai',
					'addressCountry'  => 'AE',
				),
			),
			array(
				'@type'     => 'AutoPartsStore',
				'name'      => 'Subaru Parts Centre – Sharjah',
				'telephone' => '+971 6 539 1014',
				'email'     => 'parts-shj@alkhoory.com',
				'address'   => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => 'Sharjah',
					'addressCountry'  => 'AE',
				),
			),
		),
	);
	if ( $same ) {
		$dealer['sameAs'] = $same;
	}

	$graph = array(
		array(
			'@type'     => 'WebSite',
			'@id'       => $home . '#website',
			'url'       => $home,
			'name'      => get_bloginfo( 'name' ),
			'publisher' => array( '@id' => $home . '#dealer' ),
		),
		$dealer,
	);

	// Breadcrumbs: Home › (parent pages) › this page.
	if ( is_singular() && ! is_front_page() ) {
		$post  = get_queried_object();
		$items = array(
			array(
				'name' => __( 'Home', 'subaru-alkhoory' ),
				'item' => $home,
			),
		);
		if ( 'post' === $post->post_type && get_option( 'page_for_posts' ) ) {
			$items[] = array(
				'name' => get_the_title( (int) get_option( 'page_for_posts' ) ),
				'item' => get_permalink( (int) get_option( 'page_for_posts' ) ),
			);
		}
		foreach ( array_reverse( get_post_ancestors( $post ) ) as $anc ) {
			$items[] = array(
				'name' => get_the_title( $anc ),
				'item' => get_permalink( $anc ),
			);
		}
		$items[] = array(
			'name' => get_the_title( $post ),
			'item' => get_permalink( $post ),
		);
		$list = array();
		foreach ( $items as $i => $it ) {
			$list[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => wp_strip_all_tags( $it['name'] ),
				'item'     => $it['item'],
			);
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list,
		);

		if ( 'post' === $post->post_type ) {
			$article = array(
				'@type'            => 'BlogPosting',
				'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
				'description'      => subaru_meta_description(),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'mainEntityOfPage' => get_permalink( $post ),
				'author'           => array( '@id' => $home . '#dealer' ),
				'publisher'        => array( '@id' => $home . '#dealer' ),
			);
			$img = subaru_seo_share_image();
			if ( $img ) {
				$article['image'] = $img;
			}
			$graph[] = $article;
		}
	}

	$data = apply_filters(
		'subaru_jsonld',
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		)
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'subaru_jsonld', 30 );
