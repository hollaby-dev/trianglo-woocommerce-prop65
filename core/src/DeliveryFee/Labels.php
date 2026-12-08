<?php
/**
 * Words of the US retail delivery fee screens for the codes of the rules and the answers.
 *
 * @package Cfb\Prop65
 */

namespace Cfb\Prop65\DeliveryFee;

use Cfb\Prop65\Clock;

/**
 * Codes come from the rules (`US-CO`, `food`); what the merchant reads is here, translated. A code
 * the plugin does not know yet (a new value in a rule update) shows as it is rather than nothing.
 */
final class Labels {

	/**
	 * Name of a US state, from WooCommerce ("Colorado"), else its code.
	 *
	 * @param string $state Two letters.
	 * @return string Name.
	 */
	public static function state( string $state ): string {
		$names = function_exists( 'WC' ) && WC()->countries ? (array) WC()->countries->get_states( 'US' ) : array();
		return isset( $names[ $state ] ) ? html_entity_decode( (string) $names[ $state ], ENT_QUOTES, 'UTF-8' ) : $state;
	}

	/**
	 * Minnesota category of a product.
	 *
	 * @param string $code Value of the rule (`food`).
	 * @return string Label.
	 */
	public static function category( string $code ): string {
		$labels = array(
			'food'           => __( 'Food', 'trianglo' ),
			'prepared_food'  => __( 'Prepared food', 'trianglo' ),
			'drug'           => __( 'Medicine', 'trianglo' ),
			'medical_device' => __( 'Medical devices', 'trianglo' ),
			'baby_product'   => __( 'Baby products', 'trianglo' ),
			'digital'        => __( 'Digital products', 'trianglo' ),
			'fuel'           => __( 'Fuel', 'trianglo' ),
			'resale'         => __( 'Bought for resale', 'trianglo' ),
			'road_material'  => __( 'Road construction materials', 'trianglo' ),
			'clothing'       => __( 'Clothing (counted, even when not taxed)', 'trianglo' ),
		);
		return $labels[ $code ] ?? $code;
	}

	/**
	 * What an exemption does, for a state and its value: "Not charged the Colorado fee",
	 * "Minnesota: Food, left out of the threshold".
	 *
	 * @param string $state State.
	 * @param array  $field Exemption field of the state.
	 * @param mixed  $value True or a category code.
	 * @return string Text.
	 */
	public static function effect( string $state, array $field, $value ): string {
		if ( 'boolean' === $field['type'] ) {
			/* translators: %s: US state, such as Colorado. */
			return sprintf( __( '%s: exempt from the fee', 'trianglo' ), self::state( $state ) );
		}
		if ( in_array( $value, $field['counted'], true ) ) {
			/* translators: 1: US state, such as Minnesota, 2: category of products, such as Clothing. */
			return sprintf( __( '%1$s: %2$s', 'trianglo' ), self::state( $state ), self::category( (string) $value ) );
		}
		/* translators: 1: US state, such as Minnesota, 2: category of products, such as Food. */
		return sprintf( __( '%1$s: %2$s, left out of the threshold', 'trianglo' ), self::state( $state ), self::category( (string) $value ) );
	}

	/**
	 * Answer of a starting question, as the merchant chose it.
	 *
	 * @param string $mode Answer.
	 * @return string Label.
	 */
	public static function mode( string $mode ): string {
		$labels = array(
			Answers::CHARGE => __( 'Yes, I charge it to customers', 'trianglo' ),
			Answers::ABSORB => __( 'Yes, I pay it myself', 'trianglo' ),
			Answers::EXEMPT => __( 'No, I am under the threshold', 'trianglo' ),
		);
		return $labels[ $mode ] ?? $mode;
	}

	/**
	 * Amount with its currency: "0.31 USD".
	 *
	 * @param string $amount   Decimal string.
	 * @param string $currency Currency code.
	 * @return string Text.
	 */
	public static function money( string $amount, string $currency ): string {
		$text = function_exists( 'wc_format_localized_decimal' ) ? wc_format_localized_decimal( $amount ) : $amount;
		return trim( $text . ' ' . $currency );
	}

	/**
	 * Day of a rule in the date format of the site.
	 *
	 * @param string $day YYYY-MM-DD.
	 * @return string Date.
	 */
	public static function day( string $day ): string {
		return Clock::formatDay( $day );
	}
}
