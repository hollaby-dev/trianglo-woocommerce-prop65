<?php
/**
 * Plugin Name: Trianglo: Prop 65 Warnings for WooCommerce
 * Plugin URI: https://hollaby.com/trianglo/
 * Description: Writes the exact California Prop 65 warning text (27 CCR 25603) from what you tell about each product, and shows it on the product page with the warning symbol.
 * Version: 0.1.0
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 11.2
 * WC tested up to: 11.3
 * Author: Hollaby
 * Author URI: https://hollaby.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: trianglo
 * Domain Path: /core/languages
 *
 * Source file of the plugin: tools/woo-build.ts renames the namespace of the shared core
 * (Cfb\Prop65) for this plugin, embeds the core, its loader and the rule bundle, and
 * zips the result (docs/03-woocommerce.md 3.9 and 3.13).
 *
 * @package Cfb\Prop65
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/core/autoload.php';

\Cfb\Prop65\Plugin::boot(
	array(
		'file'       => __FILE__,
		'obligation' => 'prop65',
		'prefix'     => 'cfb_prop65',
		'name'       => 'Trianglo',
		'site'       => 'https://hollaby.com/trianglo/',
		'help'       => array(
			'en' => 'https://hollaby.com/trianglo/help/',
		),
		'bundle'     => __DIR__ . '/rules/rules.bundle.json',
		'prop65'     => true,
	)
);
