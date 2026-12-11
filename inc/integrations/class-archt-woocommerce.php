<?php
/**
 * Opt-in WooCommerce integration for the theme builder.
 *
 * Off by default and not supported. Turn it on with add_filter( 'archt/woocommerce/enable', '__return_true' ).
 *
 * @package ARCHT_Widgets
 * @since 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * WooCommerce display locations, page templates, product wrapper and gallery tag.
 */
class ARCHT_WooCommerce {
	/**
	 * Display locations that may carry a content template on the cart and checkout pages.
	 */
	const PAGE_KEYS = [ 'cart', 'checkout', 'order-received', 'order-pay' ];

	/**
	 * Constructor.
	 *
	 * @since 1.1.0
	 * @access public
	 */
	public function __construct() {
		// Loaded on elementor/init, after the theme, so functions.php has already added the enable filter.
		if ( did_action( 'after_setup_theme' ) ) {
			$this->init();
		} else {
			add_action( 'after_setup_theme', [ $this, 'init' ], 20 );
		}
	}

	/**
	 * Hook the integration when WooCommerce is active and the enable filter returns true.
	 *
	 * @since 1.1.0
	 * @access public
	 */
	public function init() {
		if ( ! class_exists( 'WooCommerce' ) || ! apply_filters( 'archt/woocommerce/enable', false ) ) {
			return;
		}

		add_filter( 'archt/display_conditions/options', [ $this, 'add_options' ] );
		add_filter( 'archt/display_conditions/match', [ $this, 'match_location' ], 10, 2 );
		add_filter( 'archt/theme_builder/woocommerce_page_templates', [ $this, 'page_templates' ], 10, 2 );
		add_action( 'archt/content/before', [ $this, 'open_product' ] );
		add_action( 'archt/content/after', [ $this, 'close_product' ] );
		add_action( 'elementor/dynamic_tags/register', [ $this, 'register_tags' ] );
	}

	/**
	 * Add the Order Received and Order Pay locations after the Account Page.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @param array $options Display location options.
	 * @return array
	 */
	public function add_options( $options ) {
		if ( ! isset( $options['account'] ) ) {
			return $options;
		}

		$result = [];

		foreach ( $options as $key => $label ) {
			$result[ $key ] = $label;

			if ( 'account' === $key ) {
				$result['order-received'] = esc_html__( 'Order Received', 'architect-complete-theme-builder-for-elementor' );
				$result['order-pay']      = esc_html__( 'Order Pay', 'architect-complete-theme-builder-for-elementor' );
			}
		}

		return $result;
	}

	/**
	 * Match the checkout endpoints. Checkout then means the checkout form only, as in CWM Extensions.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @param bool|null $result Null to let Architect decide.
	 * @param string    $item   Display location key.
	 * @return bool|null
	 */
	public function match_location( $result, $item ) {
		switch ( $item ) {
			case 'checkout':
				return is_checkout() && ! is_wc_endpoint_url( 'order-received' ) && ! is_wc_endpoint_url( 'order-pay' );
			case 'order-received':
				return is_wc_endpoint_url( 'order-received' );
			case 'order-pay':
				return is_wc_endpoint_url( 'order-pay' );
		}

		return $result;
	}

	/**
	 * Allow on the cart and checkout pages only the templates assigned to them, by location or as a specific page.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @param int[] $allowed   Templates allowed on the page.
	 * @param int[] $templates Single and archive templates.
	 * @return int[]
	 */
	public function page_templates( $allowed, $templates ) {
		$page_id = get_queried_object_id();

		foreach ( $templates as $template_id ) {
			$settings = (array) get_post_meta( $template_id, '_elementor_page_settings', true );
			$include  = (array) ( $settings['display_conditions_inc'] ?? [] );
			$posts    = wp_parse_id_list( $settings['selected_posts_inc'] ?? [] );

			if ( array_intersect( self::PAGE_KEYS, $include ) || ( in_array( 'specific', $include, true ) && in_array( $page_id, $posts, true ) ) ) {
				$allowed[] = $template_id;
			}
		}

		return $allowed;
	}

	/**
	 * Open WooCommerce's product wrapper and notices around a Single Product template.
	 *
	 * @since 1.1.0
	 * @access public
	 */
	public function open_product() {
		if ( ! is_product() ) {
			return;
		}

		do_action( 'woocommerce_before_single_product' );

		echo '<div id="product-' . esc_attr( get_the_ID() ) . '" ';
		wc_product_class( '', get_the_ID() );
		echo '>';
	}

	/**
	 * Close the product wrapper.
	 *
	 * @since 1.1.0
	 * @access public
	 */
	public function close_product() {
		if ( ! is_product() ) {
			return;
		}

		echo '</div>';

		do_action( 'woocommerce_after_single_product' );
	}

	/**
	 * Register the WooCommerce dynamic tags.
	 *
	 * @since 1.1.0
	 * @access public
	 *
	 * @param \Elementor\Core\DynamicTags\Manager $dynamic_tags Dynamic tags manager.
	 */
	public function register_tags( $dynamic_tags ) {
		if ( ! $dynamic_tags->get_tag_info( 'woocommerce-gallery' ) ) {
			require_once ARCHT_PLUGIN_DIR . 'dynamic-tags/woocommerce-gallery.php';

			$dynamic_tags->register_group( 'woocommerce', [ 'title' => esc_html__( 'WooCommerce', 'architect-complete-theme-builder-for-elementor' ) ] );
			$dynamic_tags->register( new \ARCHT_Dynamic_Tag\Tags\Woocommerce_Gallery() );
		}
	}
}
new ARCHT_WooCommerce();
