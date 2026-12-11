<?php
/**
 * WooCommerce Gallery Tag. Kept under the CWM Extensions tag name, so templates built with it keep working.
 *
 * @package ARCHT_Widgets
 * @since 1.1.0
 */

namespace ARCHT_Dynamic_Tag\Tags;

use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * The gallery images of the current product.
 */
class Woocommerce_Gallery extends Data_Tag {

	/**
	 * Get the tag name.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @return string
	 */
	public function get_name() {
		return 'woocommerce-gallery';
	}

	/**
	 * Get the tag title.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Product Gallery', 'architect-complete-theme-builder-for-elementor' );
	}

	/**
	 * Get the tag group.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @return string
	 */
	public function get_group() {
		return 'woocommerce';
	}

	/**
	 * Get the tag categories.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @return array
	 */
	public function get_categories() {
		return [ TagsModule::GALLERY_CATEGORY ];
	}

	/**
	 * Get the gallery images of the current product.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @param array $options Options.
	 * @return array
	 */
	public function get_value( array $options = [] ) {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product() : null;

		if ( ! $product ) {
			return [];
		}

		$value = [];

		foreach ( $product->get_gallery_image_ids() as $attachment_id ) {
			$value[] = [
				'id'  => $attachment_id,
				'url' => wp_get_attachment_image_url( $attachment_id, 'full' ),
			];
		}

		return $value;
	}
}
