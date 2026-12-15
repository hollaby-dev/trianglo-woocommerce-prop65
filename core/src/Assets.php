<?php
/**
 * Styles and scripts of the plugins, always through the WordPress queues.
 *
 * @package Trianglo
 */

namespace Trianglo;

/**
 * One way to add CSS and JavaScript (WordPress.org guidelines: no style or script tag
 * printed by the plugin): inline code goes on a handle without a file (`wp_add_inline_style`,
 * `wp_add_inline_script`), longer scripts are files of `assets/js/` next to the main plugin file.
 *
 * Called while an admin screen or a block renders, it still works: WordPress prints the styles
 * and footer scripts queued late in the footer. Handles are built from the plugin prefix, so two
 * plugins on the same store never share one; the build renames the namespace per plugin, so the
 * main file kept here is the one of this plugin.
 */
final class Assets {

	/**
	 * Main file of the plugin (Plugin::boot), base of the `assets/js/` URLs.
	 *
	 * @var string
	 */
	private static $file = '';

	/**
	 * Remembers the main file of the plugin.
	 *
	 * @param string $file Main plugin file.
	 */
	public static function init( string $file ): void {
		self::$file = $file;
	}

	/**
	 * Handle of an asset: the prefix with dashes, then the name (`leergo`, `rules` gives
	 * `leergo-rules`). Pure.
	 *
	 * @param string $prefix Plugin prefix, such as `leergo`.
	 * @param string $name   Name of the asset.
	 * @return string Handle.
	 */
	public static function handle( string $prefix, string $name ): string {
		return str_replace( '_', '-', $prefix . '-' . $name );
	}

	/**
	 * Name of the JavaScript global holding the configuration of a script file: the handle in
	 * camel case (`leergo-order-check` gives `leergoOrderCheck`). The script file
	 * derives the same name from the id WordPress gives its tag (`<handle>-js`). Pure.
	 *
	 * @param string $handle Handle of the script.
	 * @return string JavaScript identifier.
	 */
	public static function jsVar( string $handle ): string {
		return (string) preg_replace_callback(
			'/[-_]+([a-z0-9])/i',
			static function ( array $m ): string {
				return strtoupper( $m[1] );
			},
			$handle
		);
	}

	/**
	 * Queues inline CSS on a handle without a file (once per handle and request).
	 *
	 * @param string $handle Handle, see handle().
	 * @param string $css    CSS made by the plugin.
	 */
	public static function style( string $handle, string $css ): void {
		if ( wp_style_is( $handle, 'registered' ) ) {
			wp_enqueue_style( $handle );
			return;
		}
		wp_register_style( $handle, false, array(), Core::VERSION );
		wp_enqueue_style( $handle );
		wp_add_inline_style( $handle, $css );
	}

	/**
	 * Queues an inline script on a handle without a file, printed in the footer (once per handle
	 * and request).
	 *
	 * @param string   $handle Handle, see handle().
	 * @param string   $js     JavaScript made by the plugin.
	 * @param string[] $deps   Handles it needs.
	 */
	public static function script( string $handle, string $js, array $deps = array() ): void {
		if ( wp_script_is( $handle, 'registered' ) ) {
			wp_enqueue_script( $handle );
			return;
		}
		wp_register_script( $handle, false, $deps, Core::VERSION, true );
		wp_enqueue_script( $handle );
		wp_add_inline_script( $handle, $js );
	}

	/**
	 * Queues the script file `assets/js/<name>.js` of the plugin, in the footer, with its
	 * configuration in the global named by jsVar( $handle ), set just before the file runs.
	 *
	 * @param string     $handle Handle, see handle().
	 * @param string     $name   File name without `.js`.
	 * @param array|null $config Configuration (JSON), or null for none.
	 * @param string[]   $deps   Handles it needs.
	 * @return bool False when the main file is unknown (nothing queued).
	 */
	public static function file( string $handle, string $name, ?array $config = null, array $deps = array() ): bool {
		if ( '' === self::$file ) {
			return false;
		}
		if ( ! wp_script_is( $handle, 'registered' ) ) {
			wp_register_script( $handle, plugins_url( 'assets/js/' . $name . '.js', self::$file ), $deps, Core::VERSION, true );
			if ( null !== $config ) {
				wp_add_inline_script( $handle, 'var ' . self::jsVar( $handle ) . ' = ' . wp_json_encode( $config ) . ';', 'before' );
			}
		}
		wp_enqueue_script( $handle );
		return true;
	}

	/**
	 * Submits the form of a select as soon as another option is chosen (in place of an inline
	 * `onchange` attribute); the form keeps its submit button for keyboards and without script.
	 *
	 * @param string $handle    Handle, see handle().
	 * @param string $select_id Id of the select element.
	 */
	public static function submitOnChange( string $handle, string $select_id ): void {
		self::script( $handle, '(function(s){if(s&&s.form){s.addEventListener("change",function(){s.form.submit();});}})(document.getElementById(' . wp_json_encode( $select_id ) . '));' );
	}
}
