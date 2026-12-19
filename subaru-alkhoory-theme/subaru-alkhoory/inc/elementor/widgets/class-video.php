<?php
/**
 * Subaru Video widget — a self-hosted film with a cover image, chosen from the Media Library.
 *
 * @package SubaruAlKhoory
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Video.
 */
class Subaru_Video_Widget extends Subaru_Widget_Base {

	/**
	 * Name.
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'subaru-video';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title(): string {
		return __( 'Subaru Video', 'subaru-alkhoory' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-youtube';
	}

	/**
	 * Keywords.
	 *
	 * @return array
	 */
	public function get_keywords(): array {
		return array( 'subaru', 'video', 'film', 'mp4' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'video_section', array( 'label' => __( 'Video', 'subaru-alkhoory' ) ) );
		$this->add_control(
			'video',
			array(
				'label'       => __( 'Video file (MP4)', 'subaru-alkhoory' ),
				'type'        => Controls_Manager::MEDIA,
				'media_types' => array( 'video' ),
				'description' => __( 'Upload or choose an MP4 from the Media Library.', 'subaru-alkhoory' ),
			)
		);
		$this->add_control(
			'poster',
			array(
				'label'       => __( 'Cover image', 'subaru-alkhoory' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Shown before the video plays.', 'subaru-alkhoory' ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render(): void {
		$s   = $this->get_settings_for_display();
		$src = ! empty( $s['video']['url'] ) ? $s['video']['url'] : '';
		if ( ! $src ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="sa-film sa-film--empty">' . esc_html__( 'Choose a video file', 'subaru-alkhoory' ) . '</div>';
			}
			return;
		}
		$poster = ! empty( $s['poster']['url'] ) ? $s['poster']['url'] : '';
		echo '<video class="sa-film" controls playsinline preload="none"' . ( $poster ? ' poster="' . esc_url( $poster ) . '"' : '' ) . '><source src="' . esc_url( $src ) . '" type="video/mp4"></video>';
	}
}
