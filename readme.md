# ShoppingFeed

* Contributors: ShoppingFeed, BeAPI
* Tags: shoppingfeed, marketplace, woocommerce, products feed, import orders
* Description: WordPress connection Controller Plugin for ShoppingFeed – Sell on Amazon, Ebay, Google, and 1000’s of international marketplaces
* Stable tag: 7.4.0
* Version: 7.4.0
* Requires PHP: 7.4
* Requires at least: 5.7
* Tested up to: 7.1
* WC requires at least: 7.0
* WC tested up to: 11.1.2
* License: GPL v2 or later
* License URI: https://www.gnu.org/licenses/gpl-2.0.html

## Upgrade Notice

> Version 6.0.0 is a major version, there are several changes and improvements which affect the architecture of the plugin. You will have to re-configure the plugin, all the previous settings will be lost

## Changelog

### 7.4.0

Merges the ShoppingFeed Advanced, Custom Fields and Yoast Metas addons into the main plugin. Legacy standalone addons are soft-disabled with an admin notice so they can be safely deactivated.

#### Update notice

After the update, deactivate the standalone addons if they are still installed (ShoppingFeed Advanced, ShoppingFeed Custom Fields, ShoppingFeed Yoast Metas). Their settings are migrated or replaced by the built-in options. ACF fields are no longer exported by default: select the fields to export in **ShoppingFeed → Feed**. Minimum PHP version is now 7.4.

#### Enhancements

* **Addons** : Merge ShoppingFeed Advanced, Custom Fields and Yoast Metas into the main plugin (enabled by default when applicable).
* **Addons** : Soft-disable legacy standalone addons and show an admin notice recommending deactivation.
* **Feed (Brand)** : Use the native `product_brand` taxonomy (WooCommerce Brands when available); export the first brand when several are set.
* **Feed (EAN)** : Ship the EAN product field built-in (meta key `sf_advanced_ean_field`, overridable via filter).
* **Feed (ACF)** : Export only the ACF product fields selected in **ShoppingFeed → Feed**, with the `acf_` prefix (settings migrated from the old addon). Password fields are no longer supported.
* **Feed (Yoast)** : Include `meta-title` and `meta-description` from Yoast SEO when the plugin is active.
* **Feed** : Add filter `shopping_feed_products_for_feed` to add or remove products from the feed.
* **Orders** : Add filter `shopping_feed_order_products_product_sku` to customize the product reference used when importing an order.
* **Orders** : Add built-in ShoppingFeed Advanced shipment tracking (tracking number/link metabox and order list columns; not selected as tracking provider by default).
* **Miscellaneous** : Bump minimum PHP version to 7.4.

#### Fixes

* **Feed (Yoast)** : Fix incorrect object type passed to the replace method when adding Yoast metas to the feed.

### 7.3.2

#### Fixes

* **Feed** : Fix feed generation failure when the product query returns product objects instead of IDs
* **Feed** : Fix feed rendering on PHP versions lower than 8.0

### 7.3.1

#### Fixes

* **Miscellaneous** : Fix PHP warning "Calling reset() on an object is deprecated"

### 7.3.0

#### Enhancements

* **Feed** : Rewrite feed generation to use cursor-based pagination instead of offset/limit.
* **Feed** : Add option to include on backorder products in the feed.

#### Fixes

* **Order (Zalando)** : Fix Zalando marketplace detection during order import.

### 7.2.0

#### Enhancements

* **Feed** : Add filters to customize feed directory and feed parts directory paths.
* **Order** : Add filter to customize shipping rate when importing an order.

### 7.1.0

#### Enhancements

* **Feed** : Allow extra attributes to be added to the feed for variations.

#### Fixes

* **Order** : Check for reference alias in itemsReferencesAliases when importing order.

### 7.0.0

Adds support for multilingual product feeds.

When a multilingual plugin is detected (WPML or Polylang are currently supported), the plugin automatically generates a feed for each existing language.

#### Update notice

After the update, please refresh the permalinks and check the feed generation frequency and feed's categories options.

#### Enhancements

* **Feed** : Adds support for multilingual product feeds.
* **Order** : Add an option to disable order import/export.

### Earlier versions

* 6.12.0
  * Shipping (mondialrelay-wordpress) : Support the MondialRelay plugin for orders imported from the API if the carrier is matched with one of the plugin's shipping methods.
  * Shipping (woocommerce-gls) : Show GLS shipping methods in the shipping matching selector.
  * Feed : Fix case where the feed could appear empty or broken due to plugins using PHP output buffering.
  * Order : Improve logs during order import.
  * Misc : Update plugin requirements.
* 6.11.0
  * Variations : add new filter to modify variation's main image.
* 6.10.0
  * Orders : Redesigned the shipment tracking system.
  * Orders (beta) : Add option to include VAT when importing orders.
* 6.9.0
  * Feed : Fix attributes not use in variations missing in the feed.
  * Feed : Dimension data are correctly included in the feed.
  * Orders : Fix invalid timestamp when scheduling async task to acknowledge orders.
* 6.8.0
  * Feed : Fix the promotion date
* 6.7.0
  * Orders : The 'buyer_identification_number' field is imported in an order custom field if it exists.
  * Orders : Product updates (price and stock) via the SF API are made asynchronously via a scheduled task.
  * Misc   : ShoppingFeed service identifiers are no longer stored in the application's logs offered by WooCommerce.
* 6.6.0
  * Feed : Fix cases where some out-of-stock products would appear in the feed.
  * Feed : A new option to include out-of-stock products in the feed is available.
  * Feed : Update quantity calculations to be more accurate in various cases
  * Feed : Update feed metadata to include Woocommerce and plugin version.
  * Orders : Don't create orders in Woocommerce if stock is not sufficient and sent a custom acknowledgment error.
  * Orders : A new tools is available to import unacknowledged orders created more than two weeks ago.
  * Account : Refresh the account settings.
  * Account : A new option to change the default store is available.
  * Shipping (AST) : Handle multiple tracking numbers.
  * Misc : Fix remaining conflict in prefixed dependencies.
* 6.5.1
  * Feed : add options to disable stock and price synchronization with ShoppingFeed when a product change.
* 6.5.0
  * Misc : HPOS compatibility.
  * Orders : Update the filters used for retrieving orders from ShoppingFeed.
  * Orders : Rework the checks when importing orders from ShoppingFeed.
* 6.4.0
  * Misc : Prefix Guzzle library and related dependencies to avoid conflicts.
* 6.3.0
  * Orders : Don't import orders fulfilled by the marketplaces by default, see details in the description.
  * WPCLI command : don't rerun the generation process when an error occurs.
* 6.2.0
  * Rework feed generation process to better handle shop with large amount of products.
* 6.1.20
  * Fix an issue with migration process failing to be scheduled with new version of Woocommerce.
  * Update plugin requirements
* 6.1.19
  * Update 'shopping_feed_variation_images' filter to include the WC variation ID.
* 6.1.18
  * Update 'shopping_feed_custom_ean' filter to include the WC product.
* 6.1.17
  * Add new filter 'pre_sf_carrier_from_wc_shipping' to override default carrier data sent to ShoppingFeed for an order.
* 6.1.16
  * PHP 8 compatibility fix
  * Readme update
* 6.1.15
  * Weight of variations is back into attributes
* 6.1.14
  * Add support for Woocommerce Shipment Tracking Pro
  * Fix usage of Yoast option
  * Update readme
* 6.1.13
  * Fix PHP error with WPSEO premium
* 6.1.12
  * Fix missing admin tab
* 6.1.11
  * Weight attribute is at the root of the product xml feed
  * the 'other' field is map to the customer notes
  * Yoast categories are taken into account
* 6.1.10
  * Update AST addon to support the pro version
* 6.1.9
  * Fix wrong quantities for chained products
* 6.1.8
  * Add Zalando as an available marketplace
* 6.1.7
  * Fix shipping options not saving
* 6.1.6
  * Release main
* 6.1.5
  * Performances improvement : Logger and HTTP connection
* 6.1.4
  * Added filter for fees handling
  * refresh translations
* 6.1.3
  * Fix composer dependencies
* 6.1.0
  * Add the possibility to connect multiple ShoppingFeed accounts to one WC shop
* 6.0.33
  * Fix priority issue with other plugins
* 6.0.32
  * Add link to WC logs
* 6.0.31
  * Do not send mails to other customers
* 6.0.30
  * Do not force WC mail settings
* 6.0.29
  * AST compact with Shopping-Feed Advanced helper
* 6.0.28
  * Fix bad version
* 6.0.27
  * Support WP 5.8
* 6.0.26
  * Fix version number
* 6.0.25
  * Tracking: Add option to choose Retrieval Mode
* 6.0.24
  * Tracking: fix bad condition
* 6.0.23
  * If the billing address phone is empty, get the shipping one to display phone on the BO
* 6.0.22
  * Fix file case issue
* 6.0.21
  * Set status as publish on product list
* 6.0.20
  * add compat to the plugin ATS
* 6.0.19
  * add compat to the plugin Chained Product
* 6.0.18
  * add async generation for feed
* 6.0.17
  * using generator for generating products list"
* 6.0.16
  * sum quantity of all variations on parent
* 6.0.15
  * add the possibility to choose the default status for imported order
* 6.0.14
  * add the possibility to export category tree in the feed
* 6.0.13
  * add extra fields to feed
* 6.0.12
  * fix static call
* 6.0.11
  * enhance logging
* 6.0.10
  * fix deploy issue
* 6.0.9
  * send WC shipping method name once order shipped
* 6.0.8
  * add missing commit
* 6.0.7
  * add weight as attribute
  * fix phone value
* 6.0.6
  * add ean support for variations
* 6.0.5
  * correct attribute values
* 6.0.4
  * fix permalink issue
* 6.0.3
  * edit version number
* 6.0.1
  * edit readme.txt
* 6.0.0
  * this is a major version, there are several changes and improvements which affect the architecture of the plugin
  * You will have to re-configure the plugin, all the previous settings will be lost

## Description
WordPress connection Controller Plugin for ShoppingFeed - Sell on Amazon, Ebay, Google, and 1000's of international marketplaces

## Requirements

### Server :
- PHP version 7.3 or above
- PHP cURL extension is activated

### WordPress :
- Core version 5.7 or above
- WooCommerce version 7.0 or above

## Installation
Sign up for free on ShoppingFeed : https://shopping-feed.com/

- Activate the plugin in Plugins > Installed Plugins
- In Plugins > Installed Plugins > ShoppingFeed > settings, log in with your ShoppingFeed credentials
- In Settings, check that ShoppingFeed is enabled and save changes

## Orders fulfilled by the marketplaces

The plugin won't import orders fulfilled by marketplaces by default.

Options are available in the plugin settings to include those orders during the import.

They can be found in the "Orders" tab :

* Orders fulfilled by marketplace : import orders even if they are fulfilled by the marketplace.
* Fulfilled by marketplace order's status : select the status used for orders fulfilled by marketplaces when they are imported.

## Shipment tracking support
Supported shipment tracking sources :

* **ShoppingFeed (built-in)** : tracking number and link saved on ShoppingFeed orders (Shipping tab → Tracking provider → ShoppingFeed Advanced)
* Advanced Shipment Tracking : https://wordpress.org/plugins/woo-advanced-shipment-tracking/
* Advanced Shipment Tracking PRO : https://www.zorem.com/product/woocommerce-advanced-shipment-tracking/
* Woocommerce Shipment Tracking Pro : https://www.pluginhive.com/product/woocommerce-shipment-tracking-pro/

## Configuration
To start using the plugin correctly, you need to configure it with your preferences (Feed, Shipping, Orders)

## Available hooks
The snippets below can be added to your theme's functions.php file or, preferably, to a custom plugin (or must-use plugin) : they are not affected by ShoppingFeed updates. The hooks listed here are part of the plugin's public API and are kept across updates; any breaking change will be announced in the changelog.

### Categories
By default, we support `product_cat` as taxonomy slug to identify product's categories, you can override it using this snippet :

```php
add_filter( 'shopping_feed_custom_category_taxonomy', 'your_custom_category_function' );

/** @return string */
function your_custom_category_function() {
    return 'your_custom_category_slug';
}
```

### Brands
By default, ShoppingFeed uses the `product_brand` taxonomy in the feed (for example WooCommerce Brands when available). Assign brands on the product using the native Brands UI; when several brands are set, the feed exports the first one. If the taxonomy is not registered yet, ShoppingFeed registers `product_brand`. You can override the taxonomy slug with this snippet :

```php
add_filter( 'shopping_feed_custom_brand_taxonomy', 'your_custom_brand_function' );

/** @return string */
function your_custom_brand_function() {
    return 'your_custom_brand_slug';
}
```

### EAN
By default, ShoppingFeed reads the product meta key `sf_advanced_ean_field` (including variations). You can override the meta key with this snippet :

```php
add_filter( 'shopping_feed_custom_ean', 'your_custom_ean_function' );

/** @return string */
function your_custom_ean_function() {
    return 'your_custom_ean_meta_key';
}
```

### Feed’s products list args
To export the feed, we use the plugin’s setting, if you want to add/use specific args, you can use the following snippet

```php
add_filter( 'shopping_feed_products_custom_args', 'your_custom_args_function' );

/** @return array */
function your_custom_args_function() {
//array of args
    return array();
}
```

You can find all available args here
__[WooCommerce documentation](https://github.com/woocommerce/woocommerce/wiki/wc_get_products-and-WC_Product_Query#parameters)__

### Orders to import (statuses)
By default, we import orders with ‘waiting_shipment’ status, if you want to import more statuses or a specific one, you can use the following snippet

```php
add_filter( 'shopping_feed_orders_to_import', 'your_custom_statuses_function' );

/** @return array */
function your_custom_statuses_function() {
    // array of statuses (strings)
    return array();
}
```

`Status available` : created, waiting_store_acceptance, refused, waiting_shipment, shipped, cancelled, refunded, partially_refunded, partially_shipped

__[more details here](https://github.com/shoppingflux/php-sdk/blob/master/docs/manual/resources/order.md)__

### Tracking number
If you want to set a custom meta key to identify it, you can use the following snippet

```php
add_filter( 'shopping_feed_tracking_number', 'your_custom_tracking_number_function' );

/**
 * @param string $tracking_number Tracking number(s) from the selected tracking provider, separated by comma.
 * @param \WC_Order $wc_order
 *
 * @return string
 */
function your_custom_tracking_number_function( $tracking_number, $wc_order ) {
    return (string) $wc_order->get_meta( 'your_custom_order_meta_key' );
}
```

### Tracking url
If you want to set a custom meta key to identify it, you can use the following snippet
```php
add_filter( 'shopping_feed_tracking_link', 'your_custom_tracking_url_function' );

/**
 * @param string $tracking_link Tracking link(s) from the selected tracking provider, separated by comma.
 * @param \WC_Order $wc_order
 *
 * @return string
 */
function your_custom_tracking_url_function( $tracking_link, $wc_order ) {
    return (string) $wc_order->get_meta( 'your_custom_order_meta_key' );
}
```
### Extra Fields

#### Add extra fields for products in product feed

If you want to add an extra fields to products in your XML Feed, you can use the following snippet :

```php
add_filter( 'shopping_feed_extra_fields', 'sf_product_extra_fields', 10, 2 );

/**
 * Include additional fields for products in product feed.
 *
 * @param array $fields
 * @param \WC_Product $product
 *
 * @return array
 */
function sf_product_extra_fields( $fields, $product ) {
	$fields[] = array(
		'name'  => 'my_custom_product_field',
		'value'  => 'my_custom_value',
	);

	return $fields;
}
```

When **Yoast SEO** is active, the feed also includes `meta-title` and `meta-description` from Yoast.

When **Advanced Custom Fields (ACF)** is active, selected product fields are exported with the `acf_` prefix (configure them in **ShoppingFeed → Feed**). No ACF field is exported until it is selected.

#### Add extra fields for variations in product feed

If you want to add an extra fields to variations in your XML Feed, you can use the following snippet :

```php
add_filter( 'shopping_feed_variation_extra_fields', 'sf_product_variation_extra_fields', 10, 2 );

/**
 * Include additional fields for variation in product feed.
 *
 * @param array $fields
 * @param \WC_Product $variation
 *
 * @return array
 */
function sf_product_variation_extra_fields( $fields, $variation ) {
	$fields[] = array(
		'name'  => 'my_custom_variation_field',
		'value'  => 'my_custom_value',
	);

	return $fields;
}
```

### Variation Images

#### Main image
By default the variation's thumbnail is used as the main image in the feed.

You can customize the main image using the filter "shopping_feed_variation_main_image".

```php
add_filter( 'shopping_feed_variation_main_image', 'your_custom_variation_main_images_function', 10, 3 );

/**
 * Use the parent's thumbnail if the variation doesn't have one.
 * 
 * @param string $main_image The main image of the variation.
 * @param \WC_Product_Variation $variation The variation.
 * @param \WC_Product_Variable $product The product.
 *
 * @return string
 */
function your_custom_variation_main_images_function( $main_image, $variation, $product ) {
    if ( empty( $main_image ) && has_post_thumbnail( $product->get_id() ) ) {
      $main_image = get_the_post_thumbnail_url( $product->get_id(), 'full' );
    }

    return $main_image;
}
```

#### Additional images
By default, we don’t support any custom plugin for adding images to WC Product Variation, with this filter you can set the desired images to each variation, you can use the following snippet

```php
add_filter( 'shopping_feed_variation_images', 'your_custom_variation_images_function', 10, 3 );

/** 
 * @param array $images
 * @param WC_Product $wc_product
 * @param int $variation_id
 * 
 * @return array 
 */
function your_custom_variation_images_function( $images, $wc_product, $variation_id ) {
    $images[] = 'https://domain.com/image1.jpg';
    $images[] = 'https://domain.com/image2.jpg';
    
    return $images;
}
```

### Feed's products
Since 7.4.0, you can add, remove or reorder the products written to the feed using the `shopping_feed_products_for_feed` filter. It receives an array of `ShoppingFeed\ShoppingFeedWC\Products\Product` objects (one batch of products at a time, the feed being generated in several parts).

```php
add_filter( 'shopping_feed_products_for_feed', 'your_custom_products_for_feed_function' );

/**
 * Remove products from the feed.
 *
 * @param \ShoppingFeed\ShoppingFeedWC\Products\Product[] $products_list
 *
 * @return \ShoppingFeed\ShoppingFeedWC\Products\Product[]
 */
function your_custom_products_for_feed_function( $products_list ) {
    return array_filter(
        $products_list,
        function ( $sf_product ) {
            return 'yes' !== get_post_meta( $sf_product->get_wc_product()->get_id(), '_exclude_from_shoppingfeed', true );
        }
    );
}
```

### Feed's attributes

#### Product attributes
You can add, edit or remove the attributes exported for a product (array of `label => value`) using the following snippet :

```php
add_filter( 'shopping_feed_extra_attributes', 'your_custom_product_attributes_function', 10, 2 );

/**
 * @param array $attributes
 * @param \WC_Product $wc_product
 *
 * @return array
 */
function your_custom_product_attributes_function( $attributes, $wc_product ) {
    $attributes['my_attribute'] = 'my_value';

    return $attributes;
}
```

#### Variation attributes
You can do the same for variations' attributes using the following snippet :

```php
add_filter( 'shopping_feed_extra_variation_attributes', 'your_custom_variation_attributes_function', 10, 2 );

/**
 * @param array $attributes
 * @param \WC_Product_Variation $variation
 *
 * @return array
 */
function your_custom_variation_attributes_function( $attributes, $variation ) {
    $attributes['my_attribute'] = 'my_value';

    return $attributes;
}
```

### Feed's files location
Since 7.2.0, you can change where the feed files are stored and the feed's filename.

The feed is generated in several parts before being merged into the final file. The feed directory and the feed parts directory are filtered separately : if you change the root directory of the feed, filter both paths.

```php
add_filter( 'shopping_feed_feed_directory_path', 'your_custom_feed_directory_function' );
add_filter( 'shopping_feed_feed_parts_directory_path', 'your_custom_feed_parts_directory_function' );

/**
 * @param string $path Default: wp-content/uploads/shopping-feed
 *
 * @return string
 */
function your_custom_feed_directory_function( $path ) {
    return WP_CONTENT_DIR . '/my-feeds';
}

/**
 * @param string $path Default: wp-content/uploads/shopping-feed/parts
 *
 * @return string
 */
function your_custom_feed_parts_directory_function( $path ) {
    return WP_CONTENT_DIR . '/my-feeds/parts';
}
```

The feed's filename (without the file extension) can be changed with the `shopping_feed_feed_filename` filter :

```php
add_filter( 'shopping_feed_feed_filename', 'your_custom_feed_filename_function' );

/**
 * @param string $filename Default: products
 *
 * @return string
 */
function your_custom_feed_filename_function( $filename ) {
    return 'my-products';
}
```

### Order import

#### Shipping method
Since 7.2.0, you can change the WooCommerce shipping method used when an order is imported, for example depending on the marketplace. The filter receives the shipping method matched in the plugin's settings (an empty array if none) and the ShoppingFeed order. If the filtered value is empty, the default shipping method from the settings is used.

```php
add_filter( 'shopping_feed_order_shipping_rate', 'your_custom_order_shipping_rate_function', 10, 2 );

/**
 * @param array $shipping_rate {
 *     @type string $method_rate_id WooCommerce shipping method ID (e.g. flat_rate).
 *     @type int    $method_id      WooCommerce shipping method instance ID.
 *     @type string $method_title   Shipping method title.
 * }
 * @param \ShoppingFeed\ShoppingFeedWC\Dependencies\ShoppingFeed\Sdk\Api\Order\OrderResource $sf_order
 *
 * @return array
 */
function your_custom_order_shipping_rate_function( $shipping_rate, $sf_order ) {
    if ( 'amazon' === strtolower( $sf_order->getChannel()->getName() ) ) {
        $shipping_rate = array(
            'method_rate_id' => 'flat_rate',
            'method_id'      => 3,
            'method_title'   => 'Amazon shipping',
        );
    }

    return $shipping_rate;
}
```

#### Product reference
Since 7.4.0, when products are identified by SKU (Feed settings), you can change the reference used to find the WooCommerce product of an imported order line :

```php
add_filter( 'shopping_feed_order_products_product_sku', 'your_custom_order_product_sku_function', 10, 3 );

/**
 * @param string $sku Reference of the order line (or its alias).
 * @param \ShoppingFeed\ShoppingFeedWC\Dependencies\ShoppingFeed\Sdk\Api\Order\OrderItem $sf_product
 * @param array $references_aliases
 *
 * @return string
 */
function your_custom_order_product_sku_function( $sku, $sf_product, $references_aliases ) {
    return str_replace( 'MP-', '', $sku );
}
```

#### Carrier sent to ShoppingFeed
You can override the carrier sent to ShoppingFeed when an order is shipped. Return `false` to keep the default behaviour.

```php
add_filter( 'pre_sf_carrier_from_wc_shipping', 'your_custom_carrier_function', 10, 2 );

/**
 * @param bool|string $carrier
 * @param \WC_Order $wc_order
 *
 * @return bool|string
 */
function your_custom_carrier_function( $carrier, $wc_order ) {
    return 'Colissimo';
}
```

## Development

### Local environment

Using [Lando](https://lando.dev/), you can start a local environment with all the required plugins and default dataset
```bash
# Start local env
lando start

# Configure and load default dataset
lando setup-env
```

The environment will be available at https://shoppingfeed-for-woocommerce.lndo.site
- Login: `admin`
- Password: `password`

### Testing

Tests are handle through [WPBrowser](https://wpbrowser.wptestkit.dev/) built around the [Codeception framework](https://codeception.com/). [Lando](https://lando.dev/) is used to have a fully working environment.

**To run all tests suite :**
```bash
lando start
lando tests
```

**To run the Unit tests suite :**
```bash
lando start
lando test-unit
```

**To run the WPUnit tests suite :**
```bash
lando start
lando test-wpunit
```

**To run the functional tests suite :**
```bash
lando start
lando test-functional
```

**To run the acceptance tests suite :**
```bash
lando start
lando test-acceptance
```
