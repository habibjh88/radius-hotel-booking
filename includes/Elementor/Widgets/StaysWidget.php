<?php
/**
 * Elementor widget: Hotel stay options — the rate plan cards, the same
 * template as `[rtbp_stays]` and the block.
 *
 * @package RadiusTheme\RadiusHotelBooking
 */

namespace RadiusTheme\RadiusHotelBooking\Elementor\Widgets;

use RadiusTheme\RadiusHotelBooking\Assets\LoadAssets;
use RadiusTheme\RadiusHotelBooking\Frontend\Embeds;

defined( 'ABSPATH' ) || exit;

/**
 * Stay options widget.
 */
class StaysWidget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'rtbp-stays';
	}

	/**
	 * Panel title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Hotel stay options', 'radius-hotel-booking' );
	}

	/**
	 * Panel icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-clock-o';
	}

	/**
	 * Panel category.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'radius-hotel-booking' );
	}

	/**
	 * Search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'hotel', 'stay', 'rate plans', 'half day', 'overnight', 'prices' );
	}

	/**
	 * The site stylesheet. Elementor loads it in the editor preview, where the
	 * render's own late enqueue never reaches the page.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( LoadAssets::SITE_HANDLE );
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'layout_section',
			array(
				'label' => __( 'Layout', 'radius-hotel-booking' ),
			)
		);
		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Columns', 'radius-hotel-booking' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => (string) Embeds::STAYS_DEFAULTS['columns'],
				'options' => array(
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
			)
		);
		$this->add_control(
			'ids',
			array(
				'label'       => __( 'Stay types', 'radius-hotel-booking' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => Embeds::stayPlanOptions(),
				'description' => __( 'None chosen shows every rate plan that a room type sells.', 'radius-hotel-booking' ),
			)
		);
		$this->add_control(
			'show_price',
			array(
				'label'        => __( 'Show the "from" price', 'radius-hotel-booking' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => Embeds::STAYS_DEFAULTS['show_price'],
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Output.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$atts     = array(
			'columns'    => absint( $settings['columns'] ?? Embeds::STAYS_DEFAULTS['columns'] ),
			'show_price' => 'yes' === ( $settings['show_price'] ?? '' ) ? 'yes' : 'no',
			'ids'        => implode( ',', array_map( 'absint', (array) ( $settings['ids'] ?? array() ) ) ),
		);
		echo Embeds::stays( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the stays template escapes every value.
	}
}
