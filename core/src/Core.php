<?php
/**
 * Shared core of the cfb WooCommerce plugins.
 *
 * @package Trianglo
 */

namespace Trianglo;

/**
 * Version and platform requirements of the shared core.
 */
final class Core {

	/**
	 * Version of the shared core, embedded in every plugin.
	 */
	const VERSION = '0.1.0';

	/**
	 * Lowest PHP version the plugins run on (WooCommerce marketplace minimum).
	 */
	const MIN_PHP = '7.4';

	/**
	 * Whether a PHP version can run the plugins.
	 *
	 * @param string $php_version A PHP version such as PHP_VERSION.
	 * @return bool True when the version is at least MIN_PHP.
	 */
	public static function supportsPhp( string $php_version ): bool {
		return version_compare( $php_version, self::MIN_PHP, '>=' );
	}

	/**
	 * Paid edition (T403, docs/03-woocommerce-3.md 3.38): the free edition built by
	 * tools/woo-build.ts has neither the paid classes nor the paid blocks, this one included. No
	 * class is looked up by name: each plugin ships only the classes of its obligation (T502), so
	 * the bulk assistant is absent from some paid plugins too. Screens that keep a function in
	 * both editions word their help for the edition they run in.
	 *
	 * @return bool True in the paid edition.
	 */
	public static function pro(): bool {
		$pro = false;
		return $pro;
	}

	/**
	 * Loads the translations of the shared core for the current locale
	 * (`languages/trianglo-<locale>.l10n.php`, PHP translation files of WordPress 6.5+).
	 * Called by each plugin on `init`.
	 */
	public static function loadTextdomain(): void {
		$dir    = dirname( __DIR__ ) . '/languages/';
		$locale = self::fileLocale( determine_locale(), $dir );
		// The packaging (T223), delivery fee (T227) and places of manufacture (T469) strings have their own file: each stays under 100 KB.
		foreach ( array( 'trianglo-', 'trianglo-packaging-', 'trianglo-delivery-fee-', 'trianglo-fabrication-' ) as $file ) {
			load_textdomain( 'trianglo', $dir . $file . $locale . '.mo' );
		}
	}

	/**
	 * Locale whose translation files are loaded (T453): a French variant without its own file
	 * (fr_BE, fr_CA, fr_CH, fr_LU) reads the fr_FR files, so that a Belgian store gets the French
	 * admin of Tribino. Plugins without French files (Leergo) stay in English either way.
	 *
	 * @param string $locale WordPress locale, such as fr_BE.
	 * @param string $dir    Folder of the translation files, with its trailing slash.
	 * @return string The locale itself, or fr_FR.
	 */
	public static function fileLocale( string $locale, string $dir ): string {
		if ( 1 === preg_match( '/^fr_[A-Z]{2}$/', $locale ) && 'fr_FR' !== $locale && ! file_exists( $dir . 'trianglo-' . $locale . '.l10n.php' ) ) {
			return 'fr_FR';
		}
		return $locale;
	}
}
