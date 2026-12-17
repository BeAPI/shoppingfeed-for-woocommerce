<?php

namespace ShoppingFeed\ShoppingFeedWC\Tests\wpunit\Feed;

use ShoppingFeed\ShoppingFeedWC\Feed\FeedBuilder\FeedBuilderBase;
use ShoppingFeed\ShoppingFeedWC\Products\Product;
use ShoppingFeed\ShoppingFeedWC\Products\Products;
use ShoppingFeed\ShoppingFeedWC\ShoppingFeed;
use ShoppingFeed\ShoppingFeedWC\ShoppingFeedHelper;

/**
 * Feed parts generation, run part by part as Action Scheduler would.
 */
class FeedGenerationPaginationTest extends \Codeception\TestCase\WPTestCase {

	const PART_SIZE = 5;

	/**
	 * Safety net for the tests themselves, far above the number of parts needed.
	 */
	const MAX_RUNS = 50;

	/**
	 * @var \WpunitTester
	 */
	protected $tester;

	/**
	 * Actions scheduled during the test: [ hook, args ].
	 *
	 * @var array
	 */
	private $scheduled_actions = [];

	/**
	 * Product IDs written in the feed parts, in writing order.
	 *
	 * @var int[]
	 */
	private $written_product_ids = [];

	public function setUp(): void {
		parent::setUp();

		$this->scheduled_actions   = [];
		$this->written_product_ids = [];

		ShoppingFeed::add_sf_directory();

		// Capture scheduled actions instead of storing them.
		add_filter(
			'pre_as_schedule_single_action',
			function ( $pre, $timestamp, $hook, $args ) {
				$this->scheduled_actions[] = [ $hook, $args ];

				return 0;
			},
			10,
			4
		);

		add_filter(
			'shopping_feed_products_for_feed',
			function ( $products ) {
				foreach ( $products as $product ) {
					/** @var Product $product */
					$wc_product = $product->get_wc_product();
					if ( $wc_product instanceof \WC_Product ) {
						$this->written_product_ids[] = $wc_product->get_id();
					}
				}

				return $products;
			}
		);
	}

	public function tearDown(): void {
		$parts = glob( ShoppingFeedHelper::get_feed_parts_directory() . '/part_*.xml' );
		if ( is_array( $parts ) ) {
			array_map( 'unlink', $parts );
		}

		parent::tearDown();
	}

	/**
	 * @covers \ShoppingFeed\ShoppingFeedWC\Feed\FeedBuilder\FeedBuilderBase::generate_part
	 */
	public function test_generation_writes_each_product_once_and_combines_parts() {
		$result = $this->run_generation();

		$this->assertTrue( $result );
		$this->assertEqualSets( $this->get_feed_product_ids(), $this->written_product_ids );
		$this->assertSame( count( $this->written_product_ids ), count( array_unique( $this->written_product_ids ) ) );
		$this->assertSame( 'sf_feed_generation_combine_feed_parts', $this->get_last_scheduled_hook() );
	}

	/**
	 * A third-party plugin drops the ID cursor and the ID ordering from the products query.
	 *
	 * Before the fallback, the generation looped forever on the same first products.
	 *
	 * @covers \ShoppingFeed\ShoppingFeedWC\Feed\FeedBuilder\FeedBuilderBase::generate_part
	 */
	public function test_generation_falls_back_to_page_pagination_when_query_ignores_cursor() {
		add_filter( 'posts_request', [ $this, 'drop_cursor_and_order' ], PHP_INT_MAX );

		$result = $this->run_generation();

		$this->assertTrue( $result );
		$this->assertEqualSets( $this->get_feed_product_ids(), $this->written_product_ids );
		$this->assertSame( count( $this->written_product_ids ), count( array_unique( $this->written_product_ids ) ) );
		$this->assertSame( 'sf_feed_generation_combine_feed_parts', $this->get_last_scheduled_hook() );
	}

	/**
	 * The products query returns the same products whatever the requested page.
	 *
	 * @covers \ShoppingFeed\ShoppingFeedWC\Feed\FeedBuilder\FeedBuilderBase::generate_part
	 */
	public function test_generation_stops_when_query_does_not_paginate() {
		add_filter( 'posts_request', [ $this, 'drop_cursor_and_order' ], PHP_INT_MAX );
		add_filter( 'posts_request', [ $this, 'drop_offset' ], PHP_INT_MAX );

		$result = $this->run_generation();

		$this->assertInstanceOf( \WP_Error::class, $result );
		if ( $result instanceof \WP_Error ) {
			$this->assertSame( 'shopping_feed_generation_too_many_parts', $result->get_error_code() );
		}
		$this->assertNotSame( 'sf_feed_generation_combine_feed_parts', $this->get_last_scheduled_hook() );
	}

	/**
	 * Remove the ID cursor and force an ascending order on product queries.
	 *
	 * @param string $request SQL query.
	 *
	 * @return string
	 */
	public function drop_cursor_and_order( $request ) {
		global $wpdb;

		if ( false === strpos( $request, "post_type = 'product'" ) ) {
			return $request;
		}

		$request = preg_replace( '/ AND ' . preg_quote( $wpdb->posts, '/' ) . '\.ID < \d+/', '', $request );

		return preg_replace( '/ORDER BY .+? (ASC|DESC)/', "ORDER BY {$wpdb->posts}.ID ASC", $request );
	}

	/**
	 * Always return the first page on product queries.
	 *
	 * @param string $request SQL query.
	 *
	 * @return string
	 */
	public function drop_offset( $request ) {
		if ( false === strpos( $request, "post_type = 'product'" ) ) {
			return $request;
		}

		return preg_replace( '/LIMIT \d+, (\d+)/', 'LIMIT 0, $1', $request );
	}

	/**
	 * Run the feed parts as Action Scheduler would, until no part is scheduled anymore.
	 *
	 * @return bool|\WP_Error Result of the last part.
	 */
	private function run_generation() {
		$builder = new FeedBuilderBase();
		$args    = [ 1, self::PART_SIZE ];

		for ( $run = 0; $run < self::MAX_RUNS; $run ++ ) {
			$result = $builder->generate_part( ...$args );
			if ( is_wp_error( $result ) || 'sf_feed_generation_part' !== $this->get_last_scheduled_hook() ) {
				return $result;
			}

			$args = end( $this->scheduled_actions )[1];
		}

		$this->fail( 'The feed generation never ends.' );

		return false;
	}

	/**
	 * @return string
	 */
	private function get_last_scheduled_hook(): string {
		$last = end( $this->scheduled_actions );

		return false === $last ? '' : $last[0];
	}

	/**
	 * @return int[]
	 */
	private function get_feed_product_ids(): array {
		return array_map( 'intval', Products::get_instance()->get_products( [ 'return' => 'ids' ] ) );
	}
}
