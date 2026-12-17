<?php

namespace ShoppingFeed\ShoppingFeedWC\Feed\FeedBuilder;

use ShoppingFeed\Feed\Product\Product;
use ShoppingFeed\Feed\ProductFeedMetadata;
use ShoppingFeed\ShoppingFeedWC\Feed\Generator;
use ShoppingFeed\ShoppingFeedWC\Products\Products;
use ShoppingFeed\ShoppingFeedWC\ShoppingFeedHelper;

abstract class FeedBuilder {

	/**
	 * Get path for the products' feeds folder.
	 *
	 * @return string
	 */
	public static function get_feed_folder_path(): string {
		return ShoppingFeedHelper::get_feed_directory();
	}

	/**
	 * Get path for a products' feed file.
	 *
	 * @param string|null $lang
	 * @param bool $include_prefix
	 * @param bool $tmp
	 *
	 * @return string
	 */
	public static function get_feed_file_path( string $lang = null, bool $include_prefix = true, bool $tmp = false ): string {
		$dir  = self::get_feed_folder_path();
		$file = ShoppingFeedHelper::get_feed_filename();

		// maybe add language code in filename.
		if ( null !== $lang ) {
			$file .= '_' . $lang;
		}

		// maybe add temp suffix in filename.
		if ( $tmp ) {
			$file .= '_tmp';
		}

		$file_path = $dir . '/' . $file . '.xml';

		return $include_prefix ? 'file://' . $file_path : $file_path;
	}

	/**
	 * Get path for the products' feeds parts.
	 *
	 * @param string|null $lang
	 *
	 * @return string
	 */
	public static function get_feed_parts_folder_path( string $lang = null ): string {
		$dir = ShoppingFeedHelper::get_feed_parts_directory();
		if ( null !== $lang ) {
			$dir .= '/' . $lang;
		}

		return $dir;
	}

	/**
	 * Get path for a products' feed part file.
	 *
	 * @param string|null $lang
	 * @param int $page
	 * @param bool $include_prefix
	 *
	 * @return string
	 */
	public static function get_feed_parts_file_path( string $lang = null, int $page = 1, bool $include_prefix = true ): string {
		$dir       = self::get_feed_parts_folder_path( $lang );
		$file      = sprintf( 'part_%s', zeroise( $page, 2 ) );
		$file_path = $dir . '/' . $file . '.xml';

		return $include_prefix ? 'file://' . $file_path : $file_path;
	}

	/**
	 * Check if the builder is available.
	 *
	 * @return bool
	 */
	abstract public function is_available(): bool;

	/**
	 * Launch products' feed generation.
	 *
	 * @return bool|\WP_Error
	 */
	abstract public function generate_feed( $lang = null );

	/**
	 * Launch async products' feed generation.
	 *
	 * @return void
	 */
	abstract public function launch_feed_generation( int $page_size ): void;

	/**
	 * List all products' feeds URLs.
	 *
	 * @return array
	 */
	abstract public function get_feed_urls(): array;

	/**
	 * Does the builder support multilingual.
	 *
	 * @return bool
	 */
	abstract public function support_multilingual(): bool;

	/**
	 * List all available languages.
	 *
	 * @return array
	 */
	abstract public function get_languages(): array;

	/**
	 * List current languages.
	 *
	 * @return string
	 */
	abstract public function current_languages(): string;

	/**
	 * Render a feed.
	 *
	 * @return void
	 */
	public function render_feed( $lang = null ): void {
		$file_path = self::get_feed_file_path( $lang, false );

		if ( ! is_file( $file_path ) ) {
			if ( ShoppingFeedHelper::is_process_running( 'sf_feed_generation_process' ) ) {
				wp_die( 'Feed generation already launched' );
			}

			ShoppingFeedHelper::get_feedbuilder_manager()->launch_feed_generation( ShoppingFeedHelper::get_sf_part_size() );
			wp_die( 'Feed generation launched' );
		}

		// Close existing buffer before streaming feed content
		while ( ob_get_level() ) {
			ob_end_clean();
		}

		header( 'Content-Type: application/xml; charset=utf-8' );
		header( 'Content-Length: ' . filesize( $file_path ) );
		nocache_headers();
		readfile( $file_path );
		exit;
	}

	/**
	 * Resolve the product ID used as pagination cursor from a query result item.
	 *
	 * WC_Product_Query may return IDs or product objects depending on the environment
	 * (for example when WPML alters the query). Always normalize to an integer ID.
	 *
	 * @param mixed $product Product ID or product object.
	 *
	 * @return int
	 */
	protected static function get_product_id_from_query_result( $product ): int {
		if ( $product instanceof \WC_Product ) {
			return $product->get_id();
		}

		return is_numeric( $product ) ? (int) $product : 0;
	}

	/**
	 * Query the product IDs of a feed part.
	 *
	 * Parts are built with a cursor: products are ordered by ID, from the highest to the lowest,
	 * and each part starts below the last ID of the previous one. Some sites alter the product
	 * query (ordering or WHERE clause dropped by a third-party plugin): the cursor then never moves
	 * and the generation loops on the same products. When the batch doesn't follow the cursor,
	 * the part falls back to page-based pagination, and the next parts keep using it.
	 *
	 * @param int    $page                The number of the part to generate.
	 * @param int    $post_per_page       The number of products in a part.
	 * @param int    $last_processed_id   The last product ID of the previous part, 0 for the first one.
	 * @param bool   $use_page_pagination Whether the generation already fell back to page-based pagination.
	 * @param array  $extra_args          Additional query args for the `WC_Product_Query`.
	 * @param string $lang                The language of the feed, empty string if site isn't multilingual.
	 *
	 * @return array{product_ids: int[], use_page_pagination: bool}
	 */
	protected function query_part_product_ids( int $page, int $post_per_page, int $last_processed_id, bool $use_page_pagination, array $extra_args = [], string $lang = '' ): array {
		$args = array_merge(
			array(
				'limit'   => $post_per_page,
				'orderby' => 'ID',
				'order'   => 'DESC',
				'return'  => 'ids',
			),
			$extra_args
		);

		if ( ! $use_page_pagination ) {
			$product_ids = $this->query_product_ids_below( $args, $last_processed_id, $lang );
			if ( self::follows_cursor( $product_ids, $last_processed_id ) ) {
				return array(
					'product_ids'         => $product_ids,
					'use_page_pagination' => false,
				);
			}

			ShoppingFeedHelper::log(
				\WC_Log_Levels::WARNING,
				sprintf(
					'[Feed%s] The products query ignores the ID order or the ID cursor (part %d, cursor %d). Falling back to page-based pagination.',
					'' !== $lang ? ' ' . $lang : '',
					$page,
					$last_processed_id
				)
			);
		}

		$args['page'] = $page;

		return array(
			'product_ids'         => self::to_product_ids( Products::get_instance()->get_products( $args, $lang ) ),
			'use_page_pagination' => true,
		);
	}

	/**
	 * Check that the number of the part stays within the number of products of the site.
	 *
	 * Last safeguard against a generation that never reaches its end, whatever the cause.
	 *
	 * @param int $page          The number of the part to generate.
	 * @param int $post_per_page The number of products in a part.
	 *
	 * @return bool
	 */
	protected static function exceeds_max_parts( int $page, int $post_per_page ): bool {
		$counts         = (array) wp_count_posts( 'product' );
		$products_count = (int) array_sum( array_map( 'intval', $counts ) );
		$max_parts      = (int) ceil( $products_count / max( 1, $post_per_page ) ) + 1;

		if ( $page <= $max_parts ) {
			return false;
		}

		ShoppingFeedHelper::log(
			\WC_Log_Levels::ERROR,
			sprintf(
				'[Feed] Generation stopped at part %d: the site only has %d products. The products query doesn\'t paginate.',
				$page,
				$products_count
			)
		);

		return true;
	}

	/**
	 * Query product IDs strictly lower than the given ID.
	 *
	 * @param array  $args              Query args for the `WC_Product_Query`.
	 * @param int    $last_processed_id The cursor, 0 to start from the highest ID.
	 * @param string $lang              The language of the feed.
	 *
	 * @return int[]
	 */
	private function query_product_ids_below( array $args, int $last_processed_id, string $lang ): array {
		if ( $last_processed_id <= 0 ) {
			return self::to_product_ids( Products::get_instance()->get_products( $args, $lang ) );
		}

		$where_clause = static function ( $posts_clauses ) use ( $last_processed_id ) {
			global $wpdb;
			$posts_clauses['where'] .= $wpdb->prepare( " AND $wpdb->posts.ID < %d", $last_processed_id );

			return $posts_clauses;
		};

		add_filter( 'posts_clauses', $where_clause );
		$products = Products::get_instance()->get_products( $args, $lang );
		remove_filter( 'posts_clauses', $where_clause );

		return self::to_product_ids( $products );
	}

	/**
	 * Check that a batch is ordered by ID descending and starts below the cursor.
	 *
	 * @param int[] $product_ids       The batch.
	 * @param int   $last_processed_id The cursor, 0 for the first part.
	 *
	 * @return bool
	 */
	private static function follows_cursor( array $product_ids, int $last_processed_id ): bool {
		$previous_id = $last_processed_id > 0 ? $last_processed_id : PHP_INT_MAX;
		foreach ( $product_ids as $product_id ) {
			if ( $product_id >= $previous_id ) {
				return false;
			}

			$previous_id = $product_id;
		}

		return true;
	}

	/**
	 * Normalize a query result to a list of product IDs.
	 *
	 * @param mixed $products Products IDs or objects returned by `WC_Product_Query`.
	 *
	 * @return int[]
	 */
	private static function to_product_ids( $products ): array {
		if ( ! is_array( $products ) ) {
			return [];
		}

		return array_values(
			array_filter(
				array_map(
					static function ( $product ): int {
						return self::get_product_id_from_query_result( $product );
					},
					$products
				)
			)
		);
	}

	/**
	 * @param string $file_path
	 * @param array $products
	 *
	 * @return bool|\WP_Error
	 */
	protected function write_products_feed( string $file_path, array $products ) {
		$products_list = Products::get_instance()->format_products( $products );

		/**
		 * Filter the list of products to be written to the feed.
		 *
		 * @param Product[] $products_list
		 */
		$products_list = apply_filters( 'shopping_feed_products_for_feed', $products_list );

		try {
			$generator = Generator::make( $file_path );
			$generator->write( $products_list );
		} catch ( \Exception $exception ) {
			return new \WP_Error( 'shopping_feed_generation_error', $exception->getMessage() );
		}

		return true;
	}

	/**
	 * @param array $files
	 * @param string $tmp_file_path
	 * @param string $final_file_path
	 *
	 * @return bool|\WP_Error
	 */
	protected function combine_and_write_product_feed( array $files, string $tmp_file_path, string $final_file_path ) {
		$writer = new \XMLWriter();
		$writer->openUri( $tmp_file_path );
		$writer->setIndent( true );

		$writer->startDocument( '1.0', 'utf-8' );
		$writer->startElement( 'catalog' );
		$writer->startElement( 'products' );

		foreach ( $files as $file ) {
			$doc = new \DOMDocument();
			if ( ! $doc->load( $file ) ) {
				unset( $doc, $writer );

				return new \WP_Error(
					'shopping_feed_combine_error',
					sprintf(
						'Unable to load XML file: %s',
						str_replace( wp_normalize_path( WP_CONTENT_DIR ), '', wp_normalize_path( $file ) )
					)
				);
			}

			$xpath = new \DOMXPath( $doc );
			foreach ( $xpath->query( '//catalog/products/*' ) as $p ) {
				$writer->writeRaw( $doc->saveXML( $p ) );
			}

			unset( $doc, $xpath );
			unlink( $file );
		}

		$writer->endElement(); // products

		$metadata = new ProductFeedMetadata();
		$metadata->setPlatform(
			'WooCommerce',
			sprintf( '%s-module:%s', ShoppingFeedHelper::get_wc_version(), SF_VERSION )
		);
		$writer->startElement( 'metadata' );
		$writer->writeElement( 'platform', $metadata->getPlatform() );
		$writer->writeElement( 'agent', $metadata->getAgent() );
		$writer->writeElement( 'module', $metadata->getModule() );
		$writer->endElement(); // metadata
		$writer->endElement(); // catalog

		$writer->flush();

		// unlink object reference
		unset( $writer );

		if ( ! rename( $tmp_file_path, $final_file_path ) ) {
			unlink( $tmp_file_path );

			return new \WP_Error(
				'shopping_feed_combine_error',
				'Failed to replace the products feed file.'
			);
		}

		update_option( Generator::SF_FEED_LAST_GENERATION_DATE, time() );

		return true;
	}

	protected function clean_feed_parts_directory( string $lang = null ): void {
		$dir_parts = self::get_feed_parts_folder_path( $lang );
		$files     = glob( $dir_parts . '/*.xml' ); // @codingStandardsIgnoreLine.
		if ( is_array( $files ) && ! empty( $files ) ) {
			foreach ( $files as $file ) {
				unlink( $file );
			}
		}
	}
}
