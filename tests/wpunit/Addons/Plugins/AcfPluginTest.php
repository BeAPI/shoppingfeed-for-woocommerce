<?php

namespace ShoppingFeed\ShoppingFeedWC\Tests\wpunit\Addons\Plugins;

use ShoppingFeed\ShoppingFeedWC\Addons\Plugins\AcfPlugin\CustomFieldsHelper;
use ShoppingFeed\ShoppingFeedWC\Addons\Plugins\AcfPlugin\Filters;
use ShoppingFeed\ShoppingFeedWC\Addons\Plugins\AcfPlugin\LegacySettingsPage;
use ShoppingFeed\ShoppingFeedWC\Admin\Options;

class AcfPluginTest extends \Codeception\TestCase\WPTestCase {

	public function test_get_acf_options_fallback_to_legacy_option() {
		delete_option( Options::SF_FEED_OPTIONS );
		update_option(
			CustomFieldsHelper::LEGACY_OPTIONS,
			[
				'acf' => [
					wp_json_encode(
						[
							'type'  => 'text',
							'name'  => 'color',
							'key'   => 'field_color',
							'label' => 'Color',
						]
					),
				],
			]
		);

		$options = CustomFieldsHelper::get_acf_options();
		$this->assertCount( 1, $options );
		$this->assertSame( 'field_color', $options[0]['key'] );
	}

	public function test_get_acf_options_ignores_legacy_when_feed_acf_key_is_empty_array() {
		update_option(
			Options::SF_FEED_OPTIONS,
			[
				'acf' => [],
			]
		);
		update_option(
			CustomFieldsHelper::LEGACY_OPTIONS,
			[
				'acf' => [
					wp_json_encode(
						[
							'type'  => 'text',
							'name'  => 'color',
							'key'   => 'field_color',
							'label' => 'Color',
						]
					),
				],
			]
		);

		$options = CustomFieldsHelper::get_acf_options();
		$this->assertSame( [], $options );
	}

	public function test_acf_is_selected_helper() {
		$options = [
			[
				'key' => 'field_one',
			],
		];

		$this->assertTrue( CustomFieldsHelper::acf_is_selected( 'field_one', $options ) );
		$this->assertFalse( CustomFieldsHelper::acf_is_selected( 'field_two', $options ) );
	}

	public function test_sanitize_sf_feed_options_preserves_acf_when_acf_inactive() {
		if ( defined( 'ACF_VERSION' ) ) {
			$this->markTestSkipped( 'ACF is active in this environment.' );
		}

		$stored = [
			wp_json_encode(
				[
					'key' => 'field_one',
				]
			),
		];
		update_option(
			Options::SF_FEED_OPTIONS,
			[
				'acf' => $stored,
			]
		);

		$options = new Options();
		$result  = $options->sanitize_sf_feed_options( [] );

		$this->assertSame( $stored, $result['acf'] );
	}

	public function test_sanitize_sf_feed_options_clears_acf_when_acf_active_and_key_missing() {
		if ( ! defined( 'ACF_VERSION' ) ) {
			define( 'ACF_VERSION', '6.0.0' );
		}

		update_option(
			Options::SF_FEED_OPTIONS,
			[
				'acf' => [
					wp_json_encode(
						[
							'key' => 'field_one',
						]
					),
				],
			]
		);

		$options = new Options();
		$result  = $options->sanitize_sf_feed_options( [] );

		$this->assertSame( [], $result['acf'] );
	}

	/**
	 * Create a simple product and reload it through wc_get_product().
	 *
	 * @return \WC_Product
	 */
	private function create_product() {
		$product = new \WC_Product_Simple();
		$product->set_name( 'ACF product' );
		$product->save();

		return wc_get_product( $product->get_id() );
	}

	/**
	 * Declare minimal ACF functions so that ACF product fields exist during the test.
	 */
	private function register_acf_stubs() {
		// Real ACF loaded in the test environment: register a local product field group.
		if ( function_exists( 'acf_add_local_field_group' ) ) {
			acf_add_local_field_group(
				[
					'key'      => 'group_sf_test',
					'title'    => 'SF test fields',
					'fields'   => [
						[
							'key'   => 'field_color',
							'label' => 'Color',
							'name'  => 'color',
							'type'  => 'text',
						],
					],
					'location' => [
						[
							[
								'param'    => 'post_type',
								'operator' => '==',
								'value'    => 'product',
							],
						],
					],
				]
			);

			return;
		}

		if ( ! function_exists( 'acf_get_field_groups' ) ) {
			eval( 'function acf_get_field_groups( $args = [] ) { return [ [ "key" => "group_sf_test" ] ]; }' ); // phpcs:ignore Squiz.PHP.Eval.Discouraged
		}
		if ( ! function_exists( 'acf_get_fields' ) ) {
			eval( 'function acf_get_fields( $key ) { return [ [ "type" => "text", "name" => "color", "key" => "field_color", "label" => "Color" ] ]; }' ); // phpcs:ignore Squiz.PHP.Eval.Discouraged
		}
		if ( ! function_exists( 'get_field' ) ) {
			eval( 'function get_field( $key, $post_id = false ) { return "blue"; }' ); // phpcs:ignore Squiz.PHP.Eval.Discouraged
		}
	}

	public function test_acf_fields_exports_selected_fields_only() {
		$this->register_acf_stubs();
		delete_option( CustomFieldsHelper::LEGACY_OPTIONS );
		update_option(
			Options::SF_FEED_OPTIONS,
			[
				'acf' => [
					wp_json_encode(
						[
							'type'  => 'text',
							'name'  => 'size',
							'key'   => 'field_size',
							'label' => 'Size',
						]
					),
				],
			]
		);

		$product = $this->create_product();

		$filters = new Filters();
		$result  = $filters->acf_fields( [], $product );

		$this->assertSame( [ 'acf_size' ], array_column( $result, 'name' ) );
	}

	public function test_acf_fields_exports_nothing_when_no_field_is_selected() {
		$this->register_acf_stubs();
		$this->assertNotEmpty( CustomFieldsHelper::get_acf_product_fields() );
		delete_option( CustomFieldsHelper::LEGACY_OPTIONS );
		update_option( Options::SF_FEED_OPTIONS, [ 'acf' => [] ] );

		$product = $this->create_product();

		$fields = [
			[
				'name'  => 'existing',
				'value' => 'value',
			],
		];

		$filters = new Filters();
		$this->assertSame( $fields, $filters->acf_fields( $fields, $product ) );
	}

	public function test_acf_fields_exports_nothing_when_no_option_is_saved() {
		$this->register_acf_stubs();
		delete_option( CustomFieldsHelper::LEGACY_OPTIONS );
		delete_option( Options::SF_FEED_OPTIONS );

		$product = $this->create_product();

		$filters = new Filters();
		$this->assertSame( [], $filters->acf_fields( [], $product ) );
	}

	public function test_password_fields_are_not_exported() {
		$this->register_acf_stubs();
		$this->assertNotContains( 'password', CustomFieldsHelper::ALLOWED_ACF_FIELD_TYPES );

		delete_option( CustomFieldsHelper::LEGACY_OPTIONS );
		update_option(
			Options::SF_FEED_OPTIONS,
			[
				'acf' => [
					wp_json_encode(
						[
							'type'  => 'password',
							'name'  => 'secret',
							'key'   => 'field_secret',
							'label' => 'Secret',
						]
					),
					wp_json_encode(
						[
							'type'  => 'text',
							'name'  => 'size',
							'key'   => 'field_size',
							'label' => 'Size',
						]
					),
				],
			]
		);

		$product = $this->create_product();

		$filters = new Filters();
		$result  = $filters->acf_fields( [], $product );

		$this->assertSame( [ 'acf_size' ], array_column( $result, 'name' ) );
	}

	public function test_legacy_settings_page_is_not_registered_when_addon_is_inactive() {
		update_option( CustomFieldsHelper::LEGACY_OPTIONS, [ 'acf' => [] ] );

		$this->assertFalse( defined( 'SFCF_PLUGIN_VERSION' ) );
		$this->assertFalse( LegacySettingsPage::should_register_page() );
	}
}
