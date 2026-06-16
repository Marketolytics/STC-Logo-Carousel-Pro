<?php
/**
 * STC Logo Carousel Elementor widget.
 *
 * @package STC_Logo_Carousel_Pro
 */

namespace STC_LCP;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Widget_Logo_Carousel
 */
class Widget_Logo_Carousel extends Widget_Base {

	/**
	 * Widget machine name.
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'stc_logo_carousel';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title(): string {
		return esc_html__( 'STC Logo Carousel', 'stc-logo-carousel-pro' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon(): string {
		return 'eicon-media-carousel';
	}

	/**
	 * Widget categories.
	 *
	 * @return array
	 */
	public function get_categories(): array {
		return array( 'stc-widgets' );
	}

	/**
	 * Search keywords.
	 *
	 * @return array
	 */
	public function get_keywords(): array {
		return array( 'logo', 'carousel', 'client', 'partner', 'brand', 'grayscale', 'swiper', 'slider', 'stc' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return array
	 */
	public function get_script_depends(): array {
		return array( 'swiper', 'stc-logo-carousel' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends(): array {
		return array( 'swiper', 'stc-logo-carousel' );
	}

	/**
	 * Register all widget controls.
	 *
	 * @return void
	 */
	protected function register_controls(): void {
		$this->register_content_logos_section();
		$this->register_content_carousel_section();
		$this->register_content_preset_section();
		$this->register_content_accessibility_section();

		$this->register_style_logo_effects_section();
		$this->register_style_advanced_hover_section();
		$this->register_style_image_section();
		$this->register_style_title_section();
		$this->register_style_navigation_section();
	}

	/* =====================================================================
	 * CONTENT TAB
	 * ================================================================== */

	/**
	 * Logos repeater section.
	 *
	 * @return void
	 */
	private function register_content_logos_section(): void {
		$this->start_controls_section(
			'section_logos',
			array(
				'label' => esc_html__( 'Logos', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'logo_image',
			array(
				'label'   => esc_html__( 'Logo Image', 'stc-logo-carousel-pro' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'logo_title',
			array(
				'label'       => esc_html__( 'Logo Title', 'stc-logo-carousel-pro' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Logo Title', 'stc-logo-carousel-pro' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'logo_alt',
			array(
				'label'       => esc_html__( 'Alt Text', 'stc-logo-carousel-pro' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Overrides the image alt text. Leave empty to use the media library value.', 'stc-logo-carousel-pro' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'logo_link',
			array(
				'label'         => esc_html__( 'URL Link', 'stc-logo-carousel-pro' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => esc_html__( 'https://your-link.com', 'stc-logo-carousel-pro' ),
				'dynamic'       => array( 'active' => true ),
				'show_external' => true,
				'default'       => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
			)
		);

		$repeater->add_control(
			'logo_link_sponsored',
			array(
				'label'        => esc_html__( 'Sponsored', 'stc-logo-carousel-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'stc-logo-carousel-pro' ),
				'label_off'    => esc_html__( 'No', 'stc-logo-carousel-pro' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'logo_link[url]!' => '',
				),
			)
		);

		$this->add_control(
			'logos',
			array(
				'label'       => esc_html__( 'Logo Items', 'stc-logo-carousel-pro' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ logo_title }}}',
				'default'     => array(
					array( 'logo_title' => esc_html__( 'Logo 1', 'stc-logo-carousel-pro' ) ),
					array( 'logo_title' => esc_html__( 'Logo 2', 'stc-logo-carousel-pro' ) ),
					array( 'logo_title' => esc_html__( 'Logo 3', 'stc-logo-carousel-pro' ) ),
					array( 'logo_title' => esc_html__( 'Logo 4', 'stc-logo-carousel-pro' ) ),
					array( 'logo_title' => esc_html__( 'Logo 5', 'stc-logo-carousel-pro' ) ),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'    => 'logo_image_size',
				'label'   => esc_html__( 'Image Resolution', 'stc-logo-carousel-pro' ),
				'default' => 'medium',
			)
		);

		$this->add_control(
			'show_title',
			array(
				'label'        => esc_html__( 'Show Title', 'stc-logo-carousel-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'stc-logo-carousel-pro' ),
				'label_off'    => esc_html__( 'Hide', 'stc-logo-carousel-pro' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Carousel behaviour section.
	 *
	 * @return void
	 */
	private function register_content_carousel_section(): void {
		$this->start_controls_section(
			'section_carousel',
			array(
				'label' => esc_html__( 'Carousel Settings', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'slides_to_show',
			array(
				'label'              => esc_html__( 'Slides To Show', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 1,
				'max'                => 12,
				'step'               => 1,
				'default'            => 5,
				'tablet_default'     => 3,
				'mobile_default'     => 2,
				'frontend_available' => true,
			)
		);

		$this->add_responsive_control(
			'slides_to_scroll',
			array(
				'label'              => esc_html__( 'Slides To Scroll', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 1,
				'max'                => 12,
				'step'               => 1,
				'default'            => 1,
				'tablet_default'     => 1,
				'mobile_default'     => 1,
				'frontend_available' => true,
			)
		);

		$this->add_responsive_control(
			'space_between',
			array(
				'label'              => esc_html__( 'Space Between (px)', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 0,
				'max'                => 200,
				'step'               => 1,
				'default'            => 30,
				'tablet_default'     => 20,
				'mobile_default'     => 15,
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'heading_navigation',
			array(
				'label'     => esc_html__( 'Navigation', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'show_arrows',
			array(
				'label'              => esc_html__( 'Arrows', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Show', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'Hide', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'show_dots',
			array(
				'label'              => esc_html__( 'Dots', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Show', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'Hide', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => '',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'heading_autoplay',
			array(
				'label'     => esc_html__( 'Playback', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'              => esc_html__( 'Autoplay', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'On', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'Off', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'autoplay_speed',
			array(
				'label'              => esc_html__( 'Autoplay Speed (ms)', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 500,
				'max'                => 15000,
				'step'               => 100,
				'default'            => 3000,
				'condition'          => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'              => esc_html__( 'Pause On Hover', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'No', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'condition'          => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'pause_on_interaction',
			array(
				'label'              => esc_html__( 'Pause On Interaction', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'No', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => '',
				'condition'          => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'              => esc_html__( 'Direction', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => 'left',
				'options'            => array(
					'left'  => esc_html__( 'Left', 'stc-logo-carousel-pro' ),
					'right' => esc_html__( 'Right', 'stc-logo-carousel-pro' ),
				),
				'condition'          => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'heading_misc',
			array(
				'label'     => esc_html__( 'Transition & Loop', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'animation_speed',
			array(
				'label'              => esc_html__( 'Animation Speed (ms)', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 100,
				'max'                => 5000,
				'step'               => 50,
				'default'            => 600,
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'infinite_loop',
			array(
				'label'              => esc_html__( 'Infinite Loop', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'No', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'lazy_load',
			array(
				'label'              => esc_html__( 'Lazy Load', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'No', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'description'        => esc_html__( 'Defer off-screen logo images. Recommended for 500+ logos.', 'stc-logo-carousel-pro' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'image_stretch',
			array(
				'label'        => esc_html__( 'Image Stretch', 'stc-logo-carousel-pro' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'stc-logo-carousel-pro' ),
				'label_off'    => esc_html__( 'No', 'stc-logo-carousel-pro' ),
				'return_value' => 'yes',
				'default'      => '',
				'selectors'    => array(
					'{{WRAPPER}} .stc-lcp__img' => 'width: 100%;',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style preset section.
	 *
	 * @return void
	 */
	private function register_content_preset_section(): void {
		$this->start_controls_section(
			'section_preset',
			array(
				'label' => esc_html__( 'Style Preset', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'style_preset',
			array(
				'label'       => esc_html__( 'Preset', 'stc-logo-carousel-pro' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'none',
				'description' => esc_html__( 'Presets provide a starting look. Any value can still be fine-tuned in the Style tab.', 'stc-logo-carousel-pro' ),
				'options'     => array(
					'none'       => esc_html__( 'None (custom)', 'stc-logo-carousel-pro' ),
					'corporate'  => esc_html__( 'Corporate', 'stc-logo-carousel-pro' ),
					'minimal'    => esc_html__( 'Minimal', 'stc-logo-carousel-pro' ),
					'industrial' => esc_html__( 'Industrial', 'stc-logo-carousel-pro' ),
					'dark'       => esc_html__( 'Dark Mode', 'stc-logo-carousel-pro' ),
					'modern'     => esc_html__( 'Modern', 'stc-logo-carousel-pro' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Accessibility section.
	 *
	 * @return void
	 */
	private function register_content_accessibility_section(): void {
		$this->start_controls_section(
			'section_accessibility',
			array(
				'label' => esc_html__( 'Accessibility', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Carousel Aria Label', 'stc-logo-carousel-pro' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Logo carousel', 'stc-logo-carousel-pro' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'keyboard_nav',
			array(
				'label'              => esc_html__( 'Keyboard Navigation', 'stc-logo-carousel-pro' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'On', 'stc-logo-carousel-pro' ),
				'label_off'          => esc_html__( 'Off', 'stc-logo-carousel-pro' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'a11y_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Per-logo Alt Text and Title are set on each repeater item under the Logos section.', 'stc-logo-carousel-pro' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->end_controls_section();
	}

	/* =====================================================================
	 * STYLE TAB — LOGO EFFECTS (core feature)
	 * ================================================================== */

	/**
	 * Logo Effects section: color mode, hover mode, grayscale, overlay, transition.
	 *
	 * @return void
	 */
	private function register_style_logo_effects_section(): void {
		$this->start_controls_section(
			'section_logo_effects',
			array(
				'label' => esc_html__( 'Logo Effects', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$color_options = array(
			'original'   => esc_html__( 'Original Color', 'stc-logo-carousel-pro' ),
			'grayscale'  => esc_html__( 'Grayscale', 'stc-logo-carousel-pro' ),
			'sepia'      => esc_html__( 'Sepia', 'stc-logo-carousel-pro' ),
			'monochrome' => esc_html__( 'Monochrome', 'stc-logo-carousel-pro' ),
			'overlay'    => esc_html__( 'Custom Color Overlay', 'stc-logo-carousel-pro' ),
		);

		$this->add_control(
			'color_mode',
			array(
				'label'   => esc_html__( 'Color Mode (Default State)', 'stc-logo-carousel-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'grayscale',
				'options' => $color_options,
			)
		);

		$this->add_control(
			'hover_mode',
			array(
				'label'   => esc_html__( 'Hover Mode', 'stc-logo-carousel-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'original',
				'options' => array_merge(
					$color_options,
					array( 'none' => esc_html__( 'None (keep default)', 'stc-logo-carousel-pro' ) )
				),
			)
		);

		$this->add_control(
			'grayscale_strength',
			array(
				'label'      => esc_html__( 'Grayscale Strength', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 100,
				),
				'condition'  => array(
					'color_mode' => 'grayscale',
				),
			)
		);

		$this->add_control(
			'grayscale_strength_hover',
			array(
				'label'      => esc_html__( 'Grayscale Strength (Hover)', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 100,
				),
				'condition'  => array(
					'hover_mode' => 'grayscale',
				),
			)
		);

		$this->add_control(
			'heading_overlay',
			array(
				'label'     => esc_html__( 'Custom Overlay', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'color_mode' => 'overlay',
					'hover_mode' => 'overlay',
				),
			)
		);

		$this->add_control(
			'overlay_color',
			array(
				'label'     => esc_html__( 'Overlay Color', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1e73be',
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp' => '--stc-overlay-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'overlay_opacity',
			array(
				'label'      => esc_html__( 'Overlay Opacity', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 60,
				),
			)
		);

		$this->add_control(
			'overlay_blend',
			array(
				'label'     => esc_html__( 'Blend Mode', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'multiply',
				'options'   => array(
					'multiply'   => esc_html__( 'Multiply', 'stc-logo-carousel-pro' ),
					'screen'     => esc_html__( 'Screen', 'stc-logo-carousel-pro' ),
					'overlay'    => esc_html__( 'Overlay', 'stc-logo-carousel-pro' ),
					'soft-light' => esc_html__( 'Soft Light', 'stc-logo-carousel-pro' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp' => '--stc-overlay-blend: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'heading_transition',
			array(
				'label'     => esc_html__( 'Hover Transition', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'transition_duration_preset',
			array(
				'label'   => esc_html__( 'Transition Duration', 'stc-logo-carousel-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '0.3s',
				'options' => array(
					'0.1s'   => '0.1s',
					'0.2s'   => '0.2s',
					'0.3s'   => '0.3s',
					'0.5s'   => '0.5s',
					'1s'     => '1s',
					'custom' => esc_html__( 'Custom', 'stc-logo-carousel-pro' ),
				),
			)
		);

		$this->add_control(
			'transition_duration_custom',
			array(
				'label'      => esc_html__( 'Custom Duration', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 's', 'ms' ),
				'range'      => array(
					's'  => array(
						'min'  => 0,
						'max'  => 3,
						'step' => 0.05,
					),
					'ms' => array(
						'min'  => 0,
						'max'  => 3000,
						'step' => 10,
					),
				),
				'default'    => array(
					'unit' => 's',
					'size' => 0.4,
				),
				'condition'  => array(
					'transition_duration_preset' => 'custom',
				),
			)
		);

		$this->add_control(
			'transition_type',
			array(
				'label'   => esc_html__( 'Transition Type', 'stc-logo-carousel-pro' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'ease',
				'options' => array(
					'ease'      => esc_html__( 'Ease', 'stc-logo-carousel-pro' ),
					'ease-in'   => esc_html__( 'Ease-In', 'stc-logo-carousel-pro' ),
					'ease-out'  => esc_html__( 'Ease-Out', 'stc-logo-carousel-pro' ),
					'linear'    => esc_html__( 'Linear', 'stc-logo-carousel-pro' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp' => '--stc-trans-type: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Advanced hover effects section (toggleable transforms / filters).
	 *
	 * @return void
	 */
	private function register_style_advanced_hover_section(): void {
		$this->start_controls_section(
			'section_advanced_hover',
			array(
				'label' => esc_html__( 'Advanced Hover Effects', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// Scale.
		$this->add_control(
			'fx_scale',
			$this->effect_switch( esc_html__( 'Scale', 'stc-logo-carousel-pro' ) )
		);
		$this->add_control(
			'fx_scale_value',
			array(
				'label'      => esc_html__( 'Scale Amount', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 2, 'step' => 0.01 ) ),
				'default'    => array( 'size' => 1.1 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-scale: {{SIZE}};' ),
				'condition'  => array( 'fx_scale' => 'yes' ),
			)
		);

		// Zoom (same as scale but stronger — applied to the image only via wrapper var fallback).
		$this->add_control(
			'fx_zoom',
			array_merge( $this->effect_switch( esc_html__( 'Zoom', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_zoom_value',
			array(
				'label'      => esc_html__( 'Zoom Amount', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 2.5, 'step' => 0.01 ) ),
				'default'    => array( 'size' => 1.2 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-scale: {{SIZE}};' ),
				'condition'  => array( 'fx_zoom' => 'yes' ),
			)
		);

		// Rotate.
		$this->add_control(
			'fx_rotate',
			array_merge( $this->effect_switch( esc_html__( 'Rotate', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_rotate_value',
			array(
				'label'      => esc_html__( 'Rotate (deg)', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array( 'deg' => array( 'min' => -45, 'max' => 45, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'deg', 'size' => 6 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-rotate: {{SIZE}}deg;' ),
				'condition'  => array( 'fx_rotate' => 'yes' ),
			)
		);

		// Lift up.
		$this->add_control(
			'fx_lift',
			array_merge( $this->effect_switch( esc_html__( 'Lift Up', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_lift_value',
			array(
				'label'      => esc_html__( 'Lift Distance', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => -40, 'max' => 0, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'px', 'size' => -8 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-lift: {{SIZE}}px;' ),
				'condition'  => array( 'fx_lift' => 'yes' ),
			)
		);

		// Brightness.
		$this->add_control(
			'fx_brightness',
			array_merge( $this->effect_switch( esc_html__( 'Brightness', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_brightness_value',
			array(
				'label'      => esc_html__( 'Brightness', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 2, 'step' => 0.05 ) ),
				'default'    => array( 'size' => 1.15 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-bright: {{SIZE}};' ),
				'condition'  => array( 'fx_brightness' => 'yes' ),
			)
		);

		// Contrast.
		$this->add_control(
			'fx_contrast',
			array_merge( $this->effect_switch( esc_html__( 'Contrast', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_contrast_value',
			array(
				'label'      => esc_html__( 'Contrast', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 2, 'step' => 0.05 ) ),
				'default'    => array( 'size' => 1.2 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-contrast: {{SIZE}};' ),
				'condition'  => array( 'fx_contrast' => 'yes' ),
			)
		);

		// Blur.
		$this->add_control(
			'fx_blur',
			array_merge( $this->effect_switch( esc_html__( 'Blur', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_blur_value',
			array(
				'label'      => esc_html__( 'Blur', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10, 'step' => 0.5 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-blur: {{SIZE}}px;' ),
				'condition'  => array( 'fx_blur' => 'yes' ),
			)
		);

		// Opacity.
		$this->add_control(
			'fx_opacity',
			array_merge( $this->effect_switch( esc_html__( 'Opacity', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_opacity_value',
			array(
				'label'      => esc_html__( 'Opacity', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
				'default'    => array( 'size' => 0.85 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-opacity: {{SIZE}};' ),
				'condition'  => array( 'fx_opacity' => 'yes' ),
			)
		);

		// Shadow.
		$this->add_control(
			'fx_shadow',
			array_merge( $this->effect_switch( esc_html__( 'Shadow', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'fx_shadow_value',
				'selector'  => '{{WRAPPER}} .stc-lcp__item:hover .stc-lcp__media, {{WRAPPER}} .stc-lcp__item:focus-within .stc-lcp__media',
				'condition' => array( 'fx_shadow' => 'yes' ),
			)
		);

		// Glow.
		$this->add_control(
			'fx_glow',
			array_merge( $this->effect_switch( esc_html__( 'Glow', 'stc-logo-carousel-pro' ) ), array( 'separator' => 'before' ) )
		);
		$this->add_control(
			'fx_glow_color',
			array(
				'label'     => esc_html__( 'Glow Color', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(0, 150, 255, 0.6)',
				'selectors' => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-glow-color: {{VALUE}};' ),
				'condition' => array( 'fx_glow' => 'yes' ),
			)
		);
		$this->add_control(
			'fx_glow_size',
			array(
				'label'      => esc_html__( 'Glow Size', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 18 ),
				'selectors'  => array( '{{WRAPPER}} .stc-lcp' => '--stc-hover-glow-size: {{SIZE}}px;' ),
				'condition'  => array( 'fx_glow' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Helper to build a consistent enable/disable switcher control array.
	 *
	 * @param string $label Control label.
	 * @return array
	 */
	private function effect_switch( string $label ): array {
		return array(
			'label'        => $label,
			'type'         => Controls_Manager::SWITCHER,
			'label_on'     => esc_html__( 'Enable', 'stc-logo-carousel-pro' ),
			'label_off'    => esc_html__( 'Disable', 'stc-logo-carousel-pro' ),
			'return_value' => 'yes',
			'default'      => '',
		);
	}

	/* =====================================================================
	 * STYLE TAB — IMAGE
	 * ================================================================== */

	/**
	 * Image controls section.
	 *
	 * @return void
	 */
	private function register_style_image_section(): void {
		$this->start_controls_section(
			'section_image_style',
			array(
				'label' => esc_html__( 'Image', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'      => esc_html__( 'Image Height', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh', '%' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 500, 'step' => 1 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__img' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => esc_html__( 'Image Width', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 600, 'step' => 1 ), '%' => array( 'min' => 1, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__img' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_max_width',
			array(
				'label'      => esc_html__( 'Max Width', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 600, 'step' => 1 ), '%' => array( 'min' => 1, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__img' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'object_fit',
			array(
				'label'     => esc_html__( 'Object Fit', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'contain',
				'options'   => array(
					'contain' => esc_html__( 'Contain', 'stc-logo-carousel-pro' ),
					'cover'   => esc_html__( 'Cover', 'stc-logo-carousel-pro' ),
					'fill'    => esc_html__( 'Fill', 'stc-logo-carousel-pro' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp__img' => 'object-fit: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__media, {{WRAPPER}} .stc-lcp__overlay' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'image_border',
				'selector' => '{{WRAPPER}} .stc-lcp__media',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_box_shadow',
				'selector' => '{{WRAPPER}} .stc-lcp__media',
			)
		);

		$this->add_responsive_control(
			'image_padding',
			array(
				'label'      => esc_html__( 'Padding', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__media' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_margin',
			array(
				'label'      => esc_html__( 'Margin', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_background',
			array(
				'label'     => esc_html__( 'Background Color', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp__media' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Title typography / colours.
	 *
	 * @return void
	 */
	private function register_style_title_section(): void {
		$this->start_controls_section(
			'section_title_style',
			array(
				'label'     => esc_html__( 'Title', 'stc-logo-carousel-pro' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_title' => 'yes' ),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .stc-lcp__title',
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'Spacing (Top)', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60, 'step' => 1 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__item' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Navigation (arrows + dots) styling.
	 *
	 * @return void
	 */
	private function register_style_navigation_section(): void {
		$this->start_controls_section(
			'section_navigation_style',
			array(
				'label' => esc_html__( 'Navigation', 'stc-logo-carousel-pro' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_arrows_style',
			array(
				'label' => esc_html__( 'Arrows', 'stc-logo-carousel-pro' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'arrow_color',
			array(
				'label'     => esc_html__( 'Arrow Color', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp__arrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'arrow_bg',
			array(
				'label'     => esc_html__( 'Arrow Background', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp__arrow' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'arrow_size',
			array(
				'label'      => esc_html__( 'Arrow Size', 'stc-logo-carousel-pro' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 20, 'max' => 80, 'step' => 1 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .stc-lcp__arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; margin-top: calc(-{{SIZE}}{{UNIT}} / 2);',
				),
			)
		);

		$this->add_control(
			'heading_dots_style',
			array(
				'label'     => esc_html__( 'Dots', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'dot_color',
			array(
				'label'     => esc_html__( 'Dot Color', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp__dots .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dot_active_color',
			array(
				'label'     => esc_html__( 'Active Dot Color', 'stc-logo-carousel-pro' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .stc-lcp__dots .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/* =====================================================================
	 * RENDER
	 * ================================================================== */

	/**
	 * Compute the CSS filter string for a given color mode.
	 *
	 * @param string $mode     Color mode key.
	 * @param int    $strength Grayscale strength (0-100).
	 * @return string
	 */
	private function filter_for_mode( string $mode, int $strength = 100 ): string {
		switch ( $mode ) {
			case 'grayscale':
				return sprintf( 'grayscale(%d%%)', max( 0, min( 100, $strength ) ) );
			case 'sepia':
				return 'sepia(100%)';
			case 'monochrome':
				return 'grayscale(100%) contrast(1.15) brightness(1.05)';
			case 'overlay':
			case 'original':
			default:
				return 'grayscale(0)';
		}
	}

	/**
	 * Resolve the transition duration value.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	private function resolve_duration( array $settings ): string {
		$preset = $settings['transition_duration_preset'] ?? '0.3s';

		if ( 'custom' === $preset ) {
			$size = $settings['transition_duration_custom']['size'] ?? 0.4;
			$unit = $settings['transition_duration_custom']['unit'] ?? 's';
			return (float) $size . $unit;
		}

		return (string) $preset;
	}

	/**
	 * Build the inline CSS custom properties that drive the effect system.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	private function build_effect_vars( array $settings ): string {
		$color_mode = $settings['color_mode'] ?? 'grayscale';
		$hover_mode = $settings['hover_mode'] ?? 'original';

		$default_strength = (int) ( $settings['grayscale_strength']['size'] ?? 100 );
		$hover_strength   = (int) ( $settings['grayscale_strength_hover']['size'] ?? 100 );

		$vars = array();

		// Default + hover filters.
		$vars['--stc-filter-default'] = $this->filter_for_mode( $color_mode, $default_strength );

		if ( 'none' !== $hover_mode ) {
			$vars['--stc-filter-hover'] = $this->filter_for_mode( $hover_mode, $hover_strength );
		}

		// Transition duration.
		$vars['--stc-trans-dur'] = $this->resolve_duration( $settings );

		// Overlay opacity handling.
		$overlay_opacity = ( (float) ( $settings['overlay_opacity']['size'] ?? 60 ) ) / 100;

		if ( 'overlay' === $color_mode ) {
			$vars['--stc-overlay-default-opacity'] = (string) $overlay_opacity;
		}

		if ( 'overlay' === $hover_mode ) {
			$vars['--stc-overlay-hover-opacity'] = (string) $overlay_opacity;
		} elseif ( 'none' !== $hover_mode ) {
			// A real (non-overlay) hover state hides any default overlay.
			$vars['--stc-overlay-hover-opacity'] = '0';
		}

		$style = '';
		foreach ( $vars as $key => $value ) {
			$style .= $key . ':' . $value . ';';
		}

		return $style;
	}

	/**
	 * Assemble the Swiper configuration passed to the frontend script.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	private function build_swiper_config( array $settings ): array {
		$autoplay = ( 'yes' === ( $settings['autoplay'] ?? '' ) );

		$config = array(
			'slidesToShow'         => array(
				'desktop' => (int) ( $settings['slides_to_show'] ?? 5 ),
				'tablet'  => (int) ( $settings['slides_to_show_tablet'] ?? 3 ),
				'mobile'  => (int) ( $settings['slides_to_show_mobile'] ?? 2 ),
			),
			'slidesToScroll'       => array(
				'desktop' => (int) ( $settings['slides_to_scroll'] ?? 1 ),
				'tablet'  => (int) ( $settings['slides_to_scroll_tablet'] ?? 1 ),
				'mobile'  => (int) ( $settings['slides_to_scroll_mobile'] ?? 1 ),
			),
			'spaceBetween'         => array(
				'desktop' => (int) ( $settings['space_between'] ?? 30 ),
				'tablet'  => (int) ( $settings['space_between_tablet'] ?? 20 ),
				'mobile'  => (int) ( $settings['space_between_mobile'] ?? 15 ),
			),
			'arrows'               => ( 'yes' === ( $settings['show_arrows'] ?? '' ) ),
			'dots'                 => ( 'yes' === ( $settings['show_dots'] ?? '' ) ),
			'autoplay'             => $autoplay,
			'autoplaySpeed'        => (int) ( $settings['autoplay_speed'] ?? 3000 ),
			'pauseOnHover'         => ( 'yes' === ( $settings['pause_on_hover'] ?? '' ) ),
			'pauseOnInteraction'   => ( 'yes' === ( $settings['pause_on_interaction'] ?? '' ) ),
			'direction'            => ( $settings['direction'] ?? 'left' ),
			'speed'                => (int) ( $settings['animation_speed'] ?? 600 ),
			'loop'                 => ( 'yes' === ( $settings['infinite_loop'] ?? '' ) ),
			'lazyLoad'             => ( 'yes' === ( $settings['lazy_load'] ?? '' ) ),
			'keyboard'             => ( 'yes' === ( $settings['keyboard_nav'] ?? '' ) ),
		);

		return $config;
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$logos    = $settings['logos'] ?? array();

		if ( empty( $logos ) ) {
			return;
		}

		$preset       = $settings['style_preset'] ?? 'none';
		$lazy         = ( 'yes' === ( $settings['lazy_load'] ?? '' ) );
		$glow_enabled = ( 'yes' === ( $settings['fx_glow'] ?? '' ) );
		$show_title   = ( 'yes' === ( $settings['show_title'] ?? '' ) );

		$wrapper_classes = array( 'stc-lcp' );
		if ( 'none' !== $preset ) {
			$wrapper_classes[] = 'stc-lcp--preset-' . sanitize_html_class( $preset );
		}
		if ( $glow_enabled ) {
			$wrapper_classes[] = 'stc-lcp--glow';
		}

		$effect_vars = $this->build_effect_vars( $settings );
		$config      = $this->build_swiper_config( $settings );
		$aria_label  = $settings['aria_label'] ?? esc_html__( 'Logo carousel', 'stc-logo-carousel-pro' );

		$this->add_render_attribute(
			'wrapper',
			array(
				'class'           => $wrapper_classes,
				'style'           => $effect_vars,
				'role'            => 'region',
				'aria-label'      => $aria_label,
				'aria-roledescription' => 'carousel',
				'data-stc-config' => wp_json_encode( $config ),
			)
		);
		?>
		<div <?php echo $this->get_render_attribute_string( 'wrapper' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="stc-lcp__swiper swiper">
				<div class="swiper-wrapper">
					<?php foreach ( $logos as $index => $item ) : ?>
						<?php $this->render_slide( $item, $index, $settings, $lazy, $show_title ); ?>
					<?php endforeach; ?>
				</div>

				<?php if ( $config['dots'] ) : ?>
					<div class="swiper-pagination stc-lcp__dots"></div>
				<?php endif; ?>

				<?php if ( $config['arrows'] ) : ?>
					<div class="stc-lcp__arrow stc-lcp__arrow--prev" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Previous logos', 'stc-logo-carousel-pro' ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
					</div>
					<div class="stc-lcp__arrow stc-lcp__arrow--next" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Next logos', 'stc-logo-carousel-pro' ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render a single slide.
	 *
	 * @param array $item       Repeater item.
	 * @param int   $index      Item index.
	 * @param array $settings   Widget settings.
	 * @param bool  $lazy       Whether lazy loading is enabled.
	 * @param bool  $show_title Whether to render the title.
	 * @return void
	 */
	private function render_slide( array $item, int $index, array $settings, bool $lazy, bool $show_title ): void {
		$image     = $item['logo_image'] ?? array();
		$image_id  = $image['id'] ?? 0;
		$image_url = $image['url'] ?? '';

		if ( empty( $image_url ) && empty( $image_id ) ) {
			return;
		}

		$title     = $item['logo_title'] ?? '';
		$alt_text  = $item['logo_alt'] ?? '';
		if ( '' === $alt_text ) {
			$alt_text = $image_id ? (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : $title;
		}
		if ( '' === $alt_text ) {
			$alt_text = $title;
		}

		// Build image markup using the chosen resolution where possible.
		$image_html = '';
		$img_attr   = array(
			'class' => 'stc-lcp__img',
			'alt'   => $alt_text,
		);
		if ( '' !== $title ) {
			$img_attr['title'] = $title;
		}
		if ( $lazy ) {
			$img_attr['loading'] = 'lazy';
			$img_attr['decoding'] = 'async';
		}

		if ( $image_id ) {
			$size = $settings['logo_image_size_size'] ?? 'medium';
			$image_html = wp_get_attachment_image( $image_id, $size, false, $img_attr );
		}

		if ( '' === $image_html && '' !== $image_url ) {
			$attr_string = '';
			foreach ( $img_attr as $key => $value ) {
				$attr_string .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
			}
			$image_html = sprintf( '<img src="%s"%s />', esc_url( $image_url ), $attr_string );
		}

		$media  = '<div class="stc-lcp__media">' . $image_html . '<span class="stc-lcp__overlay" aria-hidden="true"></span></div>';

		// Link wrapping.
		$link     = $item['logo_link'] ?? array();
		$link_url = $link['url'] ?? '';

		if ( '' !== $link_url ) {
			$rel_parts = array();
			if ( ! empty( $link['nofollow'] ) ) {
				$rel_parts[] = 'nofollow';
			}
			if ( ! empty( $item['logo_link_sponsored'] ) && 'yes' === $item['logo_link_sponsored'] ) {
				$rel_parts[] = 'sponsored';
			}
			if ( ! empty( $link['is_external'] ) ) {
				$rel_parts[] = 'noopener';
				$rel_parts[] = 'noreferrer';
			}

			$target = ! empty( $link['is_external'] ) ? ' target="_blank"' : '';
			$rel    = ! empty( $rel_parts ) ? ' rel="' . esc_attr( implode( ' ', array_unique( $rel_parts ) ) ) . '"' : '';
			$a_label = '' !== $title ? $title : $alt_text;

			$media = sprintf(
				'<a class="stc-lcp__link" href="%1$s"%2$s%3$s aria-label="%4$s">%5$s</a>',
				esc_url( $link_url ),
				$target,
				$rel,
				esc_attr( $a_label ),
				$media
			);
		}

		$title_html = '';
		if ( $show_title && '' !== $title ) {
			$title_html = '<span class="stc-lcp__title">' . esc_html( $title ) . '</span>';
		}
		?>
		<div class="swiper-slide stc-lcp__slide">
			<div class="stc-lcp__item">
				<?php
				// $media and $title_html are built from escaped parts above.
				echo $media; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo $title_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		</div>
		<?php
	}
}
