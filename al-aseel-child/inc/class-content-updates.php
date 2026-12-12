<?php
/**
 * One-time updates to content the theme created (the global header/footer site parts).
 *
 * The footer is built with classic Elementor widgets, so changes to its service lists are made
 * here, once, the first time an administrator opens wp-admin after the theme is updated.
 *
 * Update 1 (Dec 2026):
 * - Bird Repellent Gel is no longer offered: its links are removed.
 * - Services moved back to the old site's URLs: /anti-termite-control-dubai/ and
 *   /pigeon-net-for-balcony-in-dubai-uae/ (labelled "Bird Net Installation").
 * - Sanitization & Disinfectant is added to the "Our services" list.
 *
 * @package AlAseel
 */

defined( 'ABSPATH' ) || exit;

/**
 * Versioned content updates.
 */
final class AA_Content_Updates {

	const VERSION = 8;
	const OPTION  = 'aa_content_updates';

	/**
	 * Instance.
	 *
	 * @var AA_Content_Updates|null
	 */
	private static $instance = null;

	/**
	 * Singleton.
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		add_action( 'admin_init', array( $this, 'maybe_run' ), 20 );
	}

	/**
	 * Run pending updates once.
	 */
	public function maybe_run() {
		if ( (int) get_option( self::OPTION, 0 ) >= self::VERSION || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$parts = get_posts(
			array(
				'post_type'        => 'aa_site_part',
				'post_status'      => 'any',
				'numberposts'      => 20,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		$done = (int) get_option( self::OPTION, 0 );
		if ( $done < 6 ) {
			// 1: Gel removed / service URLs; 4: landline removed; 6: "Bird Net Installation" label.
			foreach ( $parts as $part_id ) {
				$this->update_part( (int) $part_id );
			}
		}
		if ( $done < 3 ) {
			$this->update_reviews();
		}
		if ( $done < 8 ) {
			// 8: company renamed to "Al Aseel Building Cleaning Services"; licence line in the footer.
			foreach ( $parts as $part_id ) {
				$this->rename_company( (int) $part_id );
			}
		}
		if ( $done < 7 ) {
			// 7: remove the "Website by …" credit from the footer.
			foreach ( $parts as $part_id ) {
				if ( 'footer' === get_post_meta( (int) $part_id, '_aa_location', true ) ) {
					$this->remove_credit( (int) $part_id );
				}
			}
		}
		if ( $done < 5 ) {
			// 5: Facebook / Instagram icons under the footer's logo text.
			foreach ( $parts as $part_id ) {
				if ( 'footer' === get_post_meta( (int) $part_id, '_aa_location', true ) ) {
					$this->add_footer_social( (int) $part_id );
				}
			}
		}
		if ( function_exists( 'aa_elementor_ready' ) && aa_elementor_ready() && isset( \Elementor\Plugin::instance()->files_manager ) ) {
			\Elementor\Plugin::instance()->files_manager->clear_cache();
		}
		update_option( self::OPTION, self::VERSION );
	}

	/**
	 * Updates 2–3: star rating, service note and year for the reviews added in December 2026.
	 */
	private function update_reviews() {
		$notes   = array(
			'Niyas Nasirudeen' => array( 'Bird proofing', '2026' ),
			'Sara Ameen'       => array( 'Pest control & bird spikes', '2026' ),
			'Christina Avdou'  => array( 'Bird net installation', '2026' ),
			'Seth Worrell'     => array( 'Bird spikes, townhouse', '2026' ),
			'Jaya Ratnani'     => array( 'Bird spikes installation', '2026' ),
			'M H'              => array( 'Pest control & pigeon control', '2026' ),
			'Reza'             => array( 'Villa rooftop cleaning & netting', '2025' ),
			'M C'              => array( 'Pest control', '2023' ),
			'Joanna Varghese'  => array( '', '2026' ),
			'Husni Elayyan'    => array( '', '2021' ),
			'Ali Hussein'      => array( 'Pest control & disinfection', '2024' ),
			'Chandy Jacob'     => array( 'Bird spikes', '2024' ),
			'Ale' => array( 'Balcony', '2026' ),
			'Mohammed Barakat' => array( 'Pigeon control', '2026' ),
			'Ah S' => array( '', '2026' ),
			'Yaser Al Tamimi' => array( '', '2026' ),
			'Wasan Abu Yousef' => array( 'Bird & pest control', '2026' ),
			'Abdul Haseeb Alvi' => array( '', '2026' ),
			'Akram Khan' => array( 'Pest control', '2026' ),
			'Omar F' => array( '', '2026' ),
			'Boss Nassar' => array( '', '2026' ),
			'Isyan F' => array( '', '2026' ),
			'Zaeem Khalid' => array( '', '2026' ),
			'Mahesh Kundalia' => array( '', '2025' ),
			'Matthew Long' => array( '', '2024' ),
			'Accounts - Al Khair' => array( 'Bird control', '2024' ),
			'M F' => array( '', '2024' ),
			'Aya Abuheshmeh' => array( 'Bird spikes', '2024' ),
			'Mohannad Ammar' => array( '', '2024' ),
			'Ahmed Alanezi' => array( '', '2023' ),
			'Rahaf Jnood' => array( '', '2023' ),
			'Info Magnate' => array( '', '2023' ),
			'Fazal Forever' => array( '', '2022' ),
			'Adnan Alotaibe' => array( '', '2022' ),
			'Khaled Nassar' => array( '', '2022' ),
			'Khaled Subh' => array( '', '2022' ),
			'Hashem Aljamal' => array( '', '2021' ),
		);
		$reviews = get_posts(
			array(
				'post_type'        => 'aa_review',
				'post_status'      => 'any',
				'numberposts'      => 100,
				'suppress_filters' => true,
			)
		);
		foreach ( $reviews as $review ) {
			if ( '' === (string) get_post_meta( $review->ID, 'aa_rating', true ) ) {
				update_post_meta( $review->ID, 'aa_rating', 5 );
			}
			if ( isset( $notes[ $review->post_title ] ) ) {
				list( $note, $year ) = $notes[ $review->post_title ];
				if ( '' === (string) get_post_meta( $review->ID, 'aa_review_source', true ) ) {
					update_post_meta( $review->ID, 'aa_review_source', $note );
				}
				if ( '' === (string) get_post_meta( $review->ID, 'aa_review_date', true ) ) {
					update_post_meta( $review->ID, 'aa_review_date', $year );
				}
			}
		}
	}

	/**
	 * Replace the old company name in a site part's texts and, in the footer, add [aa_license]
	 * before [aa_social] under the logo text.
	 *
	 * @param int $post_id Site part ID.
	 */
	private function rename_company( $post_id ) {
		$raw  = get_post_meta( $post_id, '_elementor_data', true );
		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
		if ( ! is_array( $data ) ) {
			return;
		}
		$json = wp_json_encode( $data );
		$new  = preg_replace( '/\bAl[ -]?Aseel Services( UAE| Company)?\b/i', 'Al Aseel Building Cleaning Services', $json );
		if ( 'footer' === get_post_meta( $post_id, '_aa_location', true ) && false === strpos( $new, '[aa_license]' ) ) {
			if ( false !== strpos( $new, '[aa_social]' ) ) {
				$new = preg_replace( '/(\\n)?\[aa_social\]/', '\\n[aa_license]$0', $new, 1 );
			}
		}
		if ( $new !== $json ) {
			$decoded = json_decode( $new, true );
			if ( is_array( $decoded ) ) {
				update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $decoded ) ) );
				delete_post_meta( $post_id, '_elementor_css' );
			}
		}
	}

	/**
	 * Delete text widgets that only hold the "Website by Soharon Infotech" credit.
	 *
	 * @param int $post_id Footer part ID.
	 */
	private function remove_credit( $post_id ) {
		$raw  = get_post_meta( $post_id, '_elementor_data', true );
		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
		if ( ! is_array( $data ) ) {
			return;
		}
		$removed = false;
		$walk    = function ( array $elements ) use ( &$walk, &$removed ) {
			$out = array();
			foreach ( $elements as $element ) {
				$editor = isset( $element['settings']['editor'] ) ? wp_strip_all_tags( (string) $element['settings']['editor'] ) : '';
				if ( isset( $element['widgetType'] ) && 'text-editor' === $element['widgetType'] && preg_match( '/^\s*Website by Soharon Infotech\s*$/i', $editor ) ) {
					$removed = true;
					continue;
				}
				if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
					$element['elements'] = $walk( $element['elements'] );
				}
				$out[] = $element;
			}
			return $out;
		};
		$data = $walk( $data );
		if ( $removed ) {
			update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( $post_id, '_elementor_css' );
		}
	}

	/**
	 * Append [aa_social] to the text under the footer logo (the column with the logo image).
	 *
	 * @param int $post_id Footer part ID.
	 */
	private function add_footer_social( $post_id ) {
		$raw  = get_post_meta( $post_id, '_elementor_data', true );
		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
		if ( ! is_array( $data ) || false !== strpos( wp_json_encode( $data ), '[aa_social' ) ) {
			return;
		}
		$added = false;
		$walk  = function ( array $elements ) use ( &$walk, &$added ) {
			foreach ( $elements as &$element ) {
				if ( $added ) {
					break;
				}
				$kids = isset( $element['elements'] ) && is_array( $element['elements'] ) ? $element['elements'] : array();
				$types = array_map(
					static function ( $kid ) {
						return isset( $kid['widgetType'] ) ? $kid['widgetType'] : '';
					},
					$kids
				);
				if ( in_array( 'image', $types, true ) && in_array( 'text-editor', $types, true ) ) {
					foreach ( $element['elements'] as &$kid ) {
						if ( isset( $kid['widgetType'] ) && 'text-editor' === $kid['widgetType'] ) {
							$kid['settings']['editor'] = ( isset( $kid['settings']['editor'] ) ? $kid['settings']['editor'] : '' ) . "\n[aa_social]";
							$added                     = true;
							break;
						}
					}
					unset( $kid );
				} elseif ( $kids ) {
					$element['elements'] = $walk( $kids );
				}
			}
			unset( $element );
			return $elements;
		};
		$data = $walk( $data );
		if ( $added ) {
			update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( $post_id, '_elementor_css' );
		}
	}

	/**
	 * Update the link lists inside one site part.
	 *
	 * @param int $post_id Site part ID.
	 */
	private function update_part( $post_id ) {
		$raw  = get_post_meta( $post_id, '_elementor_data', true );
		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
		if ( ! is_array( $data ) ) {
			return;
		}
		$changed = false;
		$data    = $this->walk( $data, $changed );
		if ( $changed ) {
			update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( $post_id, '_elementor_css' );
		}
	}

	/**
	 * Walk the element tree and fix every icon list.
	 *
	 * @param array $elements Elements.
	 * @param bool  $changed  Set to true when something changed.
	 */
	private function walk( array $elements, &$changed ) {
		foreach ( $elements as &$element ) {
			if ( isset( $element['widgetType'] ) && 'icon-list' === $element['widgetType'] && ! empty( $element['settings']['icon_list'] ) ) {
				$before                                = wp_json_encode( $element['settings']['icon_list'] );
				$element['settings']['icon_list'] = $this->fix_list( $element['settings']['icon_list'] );
				if ( wp_json_encode( $element['settings']['icon_list'] ) !== $before ) {
					$changed = true;
				}
			}
			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				$element['elements'] = $this->walk( $element['elements'], $changed );
			}
		}
		unset( $element );
		return $elements;
	}

	/**
	 * Remove Gel, update URLs and labels, add Sanitization & Disinfectant to the services list.
	 *
	 * @param array $items Icon list items.
	 */
	private function fix_list( array $items ) {
		$url = static function ( $item ) {
			return isset( $item['link']['url'] ) ? (string) $item['link']['url'] : '';
		};
		$items = array_values(
			array_filter(
				$items,
				static function ( $item ) use ( $url ) {
					$text = isset( $item['text'] ) ? (string) $item['text'] : '';
					return false === strpos( $url( $item ), 'bird-repellent-gel' )
						&& false === strpos( $url( $item ), '97142737473' )
						&& ! preg_match( '/273\s?7473/', $text );
				}
			)
		);
		$labels = array(
			'Pigeon Net for Balcony' => __( 'Bird Net Installation', 'al-aseel' ),
			'Anti-Termite Treatment' => __( 'Anti Termite', 'al-aseel' ),
		);
		$has_pest = false;
		$has_term = false;
		$has_san  = false;
		foreach ( $items as &$item ) {
			if ( isset( $item['link']['url'] ) ) {
				$item['link']['url'] = str_replace(
					array( '/anti-termite-treatment/', '/bird-net-installation/' ),
					array( '/anti-termite-control-dubai/', '/pigeon-net-for-balcony-in-dubai-uae/' ),
					$item['link']['url']
				);
			}
			if ( isset( $item['text'], $labels[ $item['text'] ] ) ) {
				$item['text'] = $labels[ $item['text'] ];
			}
			$u        = $url( $item );
			$has_pest = $has_pest || ( isset( $item['text'] ) && 'General Pest Control' === $item['text'] );
			$has_term = $has_term || false !== strpos( $u, '/anti-termite-control-dubai/' );
			$has_san  = $has_san || false !== strpos( $u, '/sanitization-and-disinfectant/' );
		}
		unset( $item );

		// The "Our services" list is the one with General Pest Control and Anti Termite in it.
		if ( $has_pest && $has_term && ! $has_san && $items ) {
			$new                = $items[ count( $items ) - 1 ];
			$new['_id']         = substr( md5( 'aa-sanitization' ), 0, 7 );
			$new['text']        = __( 'Sanitization & Disinfectant', 'al-aseel' );
			$new['link']        = isset( $new['link'] ) && is_array( $new['link'] ) ? $new['link'] : array();
			$new['link']['url'] = home_url( '/sanitization-and-disinfectant/' );
			$items[]            = $new;
		}
		return $items;
	}
}
