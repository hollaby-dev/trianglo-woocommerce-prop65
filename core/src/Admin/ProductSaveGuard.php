<?php
/**
 * Nonce and capability of the product saves the plugins hook into.
 *
 * @package Trianglo
 */

namespace Trianglo\Admin;

/**
 * WooCommerce checks its own nonce before `woocommerce_process_product_meta` and
 * `woocommerce_save_product_variation`, but those hooks also run from other code (REST, imports,
 * other plugins). Each save of a plugin field checks again, explicitly, before reading `$_POST`:
 * the nonce of the product form or of the variations request, and the right of the user.
 */
final class ProductSaveGuard {

	/**
	 * Product form (`woocommerce_process_product_meta`): nonce `woocommerce_meta_nonce` of the
	 * action `woocommerce_save_data` (WC_Admin_Meta_Boxes::save_meta_boxes) and the right to edit
	 * this product.
	 *
	 * @param int $post_id Product id.
	 * @return bool True when the fields may be read and saved.
	 */
	public static function product( int $post_id ): bool {
		$nonce = isset( $_POST['woocommerce_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ) : '';
		return '' !== $nonce && false !== wp_verify_nonce( $nonce, 'woocommerce_save_data' ) && current_user_can( 'edit_product', $post_id );
	}

	/**
	 * Variations (`woocommerce_save_product_variation`, AJAX `woocommerce_save_variations`): nonce
	 * `save-variations` in `security` (WC_AJAX::save_variations) and the right to edit products.
	 *
	 * @return bool True when the fields may be read and saved.
	 */
	public static function variation(): bool {
		return false !== check_ajax_referer( 'save-variations', 'security', false ) && current_user_can( 'edit_products' );
	}
}
