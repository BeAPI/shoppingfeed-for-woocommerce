<?php

namespace ShoppingFeed\ShoppingFeedWC\Addons\Plugins\AcfPlugin;

// Exit on direct access
defined( 'ABSPATH' ) || exit;

class Filters {

	public function __construct() {
		add_filter( 'shopping_feed_extra_fields', array( $this, 'acf_fields' ), 10, 2 );
	}

	/**
	 * @param array       $fields     Extra feed fields.
	 * @param \WC_Product $wc_product WooCommerce product.
	 *
	 * @return array
	 */
	public function acf_fields( $fields, $wc_product ) {
		// Only the ACF fields explicitly selected in the feed settings are exported.
		$acf_fields = CustomFieldsHelper::get_acf_options();

		// Ignore fields saved before their type was dropped from the supported list.
		$acf_fields = array_filter(
			$acf_fields,
			function ( $acf_field ) {
				return isset( $acf_field['type'] ) && in_array( $acf_field['type'], CustomFieldsHelper::ALLOWED_ACF_FIELD_TYPES, true );
			}
		);
		if ( empty( $acf_fields ) ) {
			return $fields;
		}

		return array_merge( $fields, $this->get_acf_fields( $acf_fields, $wc_product ) );
	}

	/**
	 * @param array       $acf_fields ACF field definitions.
	 * @param \WC_Product $wc_product WooCommerce product.
	 *
	 * @return array
	 */
	public function get_acf_fields( $acf_fields, $wc_product ) {
		return array_map(
			function ( $acf_field ) use ( $wc_product ) {
				$field          = [];
				$field['name']  = sprintf( '%s_%s', 'acf', $acf_field['name'] );
				$field['value'] = get_field( $acf_field['key'], $wc_product->get_id() );
				switch ( $acf_field['type'] ) {
					case 'select':
					case 'checkbox':
						$field['value'] = is_array( $field['value'] ) ? implode( ',', $field['value'] ) : $field['value'];
						break;
					case 'true_false':
						$field['value'] = (string) $field['value'];
						break;
					case 'link':
						$field['value'] = ! empty( $field['value']['url'] ) ? $field['value']['url'] : '';
						break;
					default:
						break;
				}

				return $field;
			},
			$acf_fields
		);
	}
}
