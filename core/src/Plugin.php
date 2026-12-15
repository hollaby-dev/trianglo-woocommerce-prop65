<?php
/**
 * Start of a plugin built on the shared core (docs/03-woocommerce.md 3.9).
 *
 * @package Trianglo
 */

namespace Trianglo;

use Trianglo\Help\Backlink;
use Trianglo\Rules\BundleError;
use Trianglo\Rules\BundleLoader;
// Code of one obligation sits in a block of markers named after it: the build ships it in the
// plugin of that obligation only (tools/woo-build.ts, T502).
use Trianglo\Prop65\OehhaList;
use Trianglo\Prop65\ProductPanel;
use Trianglo\Prop65\WarningSymbol;

/**
 * What every plugin does the same way: declare the WooCommerce features it supports (HPOS,
 * cart and checkout blocks), load its translations, read its rule bundle once, and register
 * what its obligation needs (the build ships the code of that obligation only).
 *
 * Unhappy paths never break the store: without WooCommerce the plugin only shows an admin
 * notice; a bundle that cannot be read (file missing or altered) registers nothing and tells
 * the shop manager in the admin.
 *
 * The build (tools/woo-build.ts) renames the namespace of the core per plugin, so two plugins
 * on the same store each load their own copy of these classes.
 */
final class Plugin {

	/**
	 * Configuration: `file` (main plugin file), `obligation`, `prefix` (ids, hooks, options),
	 * `name` (shown in notices and in the title of the export screen), `bundle` (path of
	 * rules.bundle.json), `setup` (true: setup assistant with countries and activation; the
	 * rules charge nothing before it, then only in the chosen countries), `prop65` (true: "Prop 65"
	 * tab of the product, wizard by group, warning with its symbol and the signal word in bold),
	 * `clp` (true: hazard sheets made from safety data sheets, "Hazard (CLP)" tab of the product;
	 * the official texts are read from `clp.texts.json` next to the bundle), `toys` (true: "Toy
	 * safety (EU)" tab of the product and the official toy warnings before the add to cart
	 * button; the wording is read from `toys.texts.json` next to the bundle), `packaging` (true:
	 * packaging templates, "Packaging" tab of the product, Info-tri block after the add to cart
	 * button and parcel line of the cart; materials and wording read from `packaging.texts.json`),
	 * `fabrication` (true: places of manufacture of clothing and shoes inside the price of the
	 * product page, "Place of manufacture" tab, screen under Products; texts read from
	 * `fabrication.texts.json` next to the bundle, T469),
	 * `site` and `help` (page of the plugin on its site, and help page by language: the "Help and
	 * documentation" link of the admin screens and the optional storefront credit, T429),
	 * `deliveryFee` (true: US retail delivery fees, DeliveryFee\Module in place of the generic
	 * adapters, T227).
	 *
	 * @var array
	 */
	private $config;

	/**
	 * Bundle once read, or the error that stopped it.
	 *
	 * @var array|BundleError|null
	 */
	private $bundle = null;

	/**
	 * Constructor.
	 *
	 * @param array $config See $config.
	 */
	public function __construct( array $config ) {
		$this->config = $config;
	}

	/**
	 * Hooks the plugin into WordPress.
	 *
	 * @param array $config See $config.
	 * @return self
	 */
	public static function boot( array $config ): self {
		$plugin = new self( $config );
		Assets::init( (string) $config['file'] );
		add_action( 'before_woocommerce_init', array( $plugin, 'declareCompatibility' ) );
		add_action( 'init', array( Core::class, 'loadTextdomain' ) );
		add_action( 'woocommerce_loaded', array( $plugin, 'register' ) );
		add_action( 'admin_notices', array( $plugin, 'notices' ) );
		$backlink = Backlink::fromConfig( $config );
		if ( null !== $backlink ) {
			$backlink->register();
		}
		return $plugin;
	}

	/**
	 * HPOS and cart and checkout blocks.
	 */
	public function declareCompatibility(): void {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', $this->config['file'], true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', $this->config['file'], true );
		}
	}

	/**
	 * The rule bundle, read once; a BundleError when it cannot be used.
	 *
	 * @return array|BundleError
	 */
	public function bundle() {
		if ( null === $this->bundle ) {
			try {
				$this->bundle = BundleLoader::fromFile( $this->config['bundle'], $this->config['obligation'] );
			} catch ( BundleError $e ) {
				$this->bundle = $e;
			}
		}
		return $this->bundle;
	}

	/**
	 * Adapters the rules need (pure choice, tested by PHPUnit).
	 *
	 * @param array $bundle Rule bundle.
	 * @return string[] Among `fee`, `email`, `export`, `display`.
	 */
	public static function adapters( array $bundle ): array {
		$fee     = false;
		$display = false;
		foreach ( $bundle['rules'] ?? array() as $rule ) {
			$fee     = $fee || ! empty( $rule['fee'] );
			$display = $display || ! empty( $rule['display'] );
		}
		$out = array();
		if ( $fee ) {
			$out[] = 'fee';
			$out[] = 'email';
			if ( ! empty( $bundle['export'] ) ) {
				$out[] = 'export';
			}
		}
		if ( $display ) {
			$out[] = 'display';
		}
		return $out;
	}

	/**
	 * Adapters this edition registers, each once (pure choice, tested by PHPUnit). CLP, toys,
	 * packaging and places of manufacture have their own block (Clp\Storefront, Toys\Storefront,
	 * Packaging\Storefront, Fabrication\Storefront) in place of the generic notice. An adapter this edition does not have (the export in the free
	 * edition) registers nothing.
	 *
	 * @param string[] $adapters Adapters the rules need, see adapters().
	 * @param array    $config   Plugin configuration.
	 * @return string[] Among `fee`, `email`, `export`, `display`.
	 */
	public static function registrations( array $adapters, array $config ): array {
		$known = array( 'fee', 'email' );
		if ( empty( $config['clp'] ) && empty( $config['toys'] ) && empty( $config['packaging'] ) && empty( $config['fabrication'] ) ) {
			$known[] = 'display';
		}
		return array_values( array_unique( array_intersect( $adapters, $known ) ) );
	}

	/**
	 * Registers the module of the obligation (`woocommerce_loaded`).
	 */
	public function register(): void {
		$bundle = $this->bundle();
		if ( ! is_array( $bundle ) ) {
			return;
		}
		if ( ! empty( $this->config['prop65'] ) ) {
			if ( in_array( 'display', self::registrations( self::adapters( $bundle ), $this->config ), true ) ) {
				( new \Trianglo\Woo\DisplayAdapter( $bundle, $this->config['prefix'], null, $this->displayOptions() ) )->register();
			}
			add_action( 'init', array( $this, 'registerProp65' ) );
		}
	}





	/**
	 * Options of the product page notice (DisplayAdapter): the Prop 65 symbol and signal word.
	 *
	 * @return array Options.
	 */
	public function displayOptions(): array {
		return array(
			'lead'     => 'prop65_signal_word',
			'symbols'  => array(
				WarningSymbol::LOGO => static function ( string $id ): string {
					return WarningSymbol::html( $id, __( 'Warning symbol', 'trianglo' ) );
				},
			),
			'role'     => 'note',
			'autolink' => true,
			'verbatim' => true,
		);
	}

	/**
	 * Prop 65: tab of the product, column of the product list, wizard by group (`init`).
	 */
	public function registerProp65(): void {
		$bundle = $this->bundle();
		if ( ! is_array( $bundle ) ) {
			return;
		}
		$prefix = $this->config['prefix'];
		// OEHHA list next to the bundle (T325), read on first use; unreadable: names not checked.
		$file  = dirname( $this->config['bundle'] ) . '/oehha.list.json';
		$panel = new ProductPanel(
			$bundle,
			$prefix,
			static function () use ( $file ) {
				return OehhaList::tryFile( $file );
			}
		);
		$panel->register();
	}


	/**
	 * Admin notices: WooCommerce missing, rules unreadable. Shown to those who can act on them.
	 */
	public function notices(): void {
		if ( ! current_user_can( 'activate_plugins' ) && ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$id = str_replace( '_', '-', $this->config['prefix'] );
		if ( ! class_exists( 'WooCommerce' ) ) {
			/* translators: %s: plugin name. */
			$text = sprintf( __( '%s needs WooCommerce. Install and activate WooCommerce to use it.', 'trianglo' ), $this->config['name'] );
			echo '<div class="notice notice-warning" id="' . esc_attr( $id . '-needs-woocommerce' ) . '"><p id="' . esc_attr( $id . '-needs-woocommerce-text' ) . '">' . esc_html( $text ) . '</p></div>';
			return;
		}
		if ( $this->bundle() instanceof BundleError ) {
			/* translators: %s: plugin name. */
			$text = sprintf( __( '%s could not read its rules, so it adds nothing to your store for now. Reinstall the plugin; if it happens again, contact support.', 'trianglo' ), $this->config['name'] );
			echo '<div class="notice notice-error" id="' . esc_attr( $id . '-rules-error' ) . '"><p id="' . esc_attr( $id . '-rules-error-text' ) . '">' . esc_html( $text ) . '</p></div>';
		}
	}
}
