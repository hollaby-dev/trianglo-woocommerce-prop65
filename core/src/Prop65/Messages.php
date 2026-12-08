<?php
/**
 * Plain-language messages of the Prop 65 refusals and notices, and labels of the rule values
 * (same wording as packages/prop65/locales/en.json, translated by gettext).
 *
 * @package Cfb\Prop65
 */

namespace Cfb\Prop65\Prop65;

use Cfb\Prop65\Clock;

/**
 * Runs inside WordPress only (gettext). Codes come from WarningText; values of the rules
 * (`cancer`, `court_nouveau`, `meuble`) get a label here, an unknown value shows as it is.
 */
final class Messages {

	/**
	 * Message of a refusal or a notice, values filled in.
	 *
	 * @param array $issue Issue of WarningText (`code`, `params`).
	 * @return string Message.
	 */
	public static function issue( array $issue ): string {
		switch ( $issue['code'] ) {
			case 'effect_required':
				$text = __( 'Choose what the chemical can cause: cancer, reproductive harm, or both.', 'trianglo' );
				break;
			case 'chemical_required':
				$text = __( 'Name at least one chemical.', 'trianglo' );
				break;
			case 'chemicals_per_effect_required':
				$text = __( 'Name at least one chemical for cancer and one for reproductive harm.', 'trianglo' );
				break;
			case 'manufacture_date_required':
				/* translators: {date}: first manufacture date not allowed. */
				$text = __( 'Enter the date the product was made and labeled. The old short-form is only allowed for products made before {date}.', 'trianglo' );
				break;
			case 'old_short_form_made_too_late':
				/* translators: {date}: first manufacture date not allowed. */
				$text = __( 'The old short-form is not allowed for products made on or after {date}. Use the new short-form or the full warning.', 'trianglo' );
				break;
			case 'old_short_form_signal_word':
				/* translators: {allowed}: allowed signal words. */
				$text = __( 'The old short-form only allows {allowed}', 'trianglo' );
				break;
			case 'wording_not_available':
				$text = __( 'This wording does not exist for this label type. Wording 2 is only available for the new short-form.', 'trianglo' );
				break;
			case 'supplier_text_required':
				$text = __( 'This product category has its own warning text. Paste the text provided by your manufacturer.', 'trianglo' );
				break;
			case 'rule_condition':
				/* translators: {condition}: id of the check. */
				$text = __( 'The warning data does not pass check {condition}. Contact support if this keeps happening.', 'trianglo' );
				break;
			case 'not_in_list':
				/* translators: {chemicals}: names. */
				$text = __( 'Not on the OEHHA Proposition 65 list: {chemicals}. Check the spelling, or confirm to keep it.', 'trianglo' );
				break;
			case 'list_not_checked':
				$text = __( 'The OEHHA list of the plugin could not be read, so chemical names are not checked: write them as in the list on oehha.ca.gov. Reinstalling the plugin restores the list.', 'trianglo' );
				break;
			case 'required_from':
				/* translators: {chemical} is the name of the chemical and {date} the date. */
				$text = __( '{chemical} was added to the list recently: the warning is required from {date}.', 'trianglo' );
				break;
			case 'many_chemicals':
				/* translators: {count}: number of chemicals. */
				$text = __( '{count} chemicals named. One or two are enough, and the warning is easier to read.', 'trianglo' );
				break;
			case 'old_short_form_allowed_until':
				/* translators: {date}: first manufacture date not allowed. */
				$text = __( 'Allowed for products made before {date}.', 'trianglo' );
				break;
			case 'supplier_text_used':
				$text = __( 'This category has its own warning text: it is shown exactly as provided by your manufacturer.', 'trianglo' );
				break;
			default:
				/* translators: {field}: name of the value. */
				$text = __( 'One value is not valid ({field}). Check the warning settings of this product.', 'trianglo' );
		}
		$params = (array) ( $issue['params'] ?? array() );
		if ( isset( $params['date'] ) ) {
			$params['date'] = Clock::formatDay( (string) $params['date'] );
		}
		return (string) preg_replace_callback(
			'/\{([a-z]+)\}/',
			static function ( $m ) use ( $params ) {
				return isset( $params[ $m[1] ] ) ? (string) $params[ $m[1] ] : $m[0];
			},
			$text
		);
	}

	/**
	 * Label of a value of the rules.
	 *
	 * @param string $value Value (`cancer`, `court_ancien`, `meuble`, `2`).
	 * @return string Label.
	 */
	public static function value( string $value ): string {
		$labels = array(
			'cancer'                                => __( 'Cancer', 'trianglo' ),
			'reproduction'                          => __( 'Reproductive harm', 'trianglo' ),
			'cancer_et_reproduction_distinctes'     => __( 'Both, from different chemicals', 'trianglo' ),
			'cancer_et_reproduction_meme_substance' => __( 'Both, from the same chemical', 'trianglo' ),
			'long'                                  => __( 'Full warning', 'trianglo' ),
			'court_nouveau'                         => __( 'Short warning, names a chemical', 'trianglo' ),
			'court_ancien'                          => __( 'Old short warning, no chemical', 'trianglo' ),
			'1'                                     => __( 'Wording 1 ("Cancer risk from exposure to...")', 'trianglo' ),
			'2'                                     => __( 'Wording 2 ("Can expose you to..., a carcinogen")', 'trianglo' ),
			'aliment'                               => __( 'Food', 'trianglo' ),
			'boisson_alcoolisee'                    => __( 'Alcoholic beverage', 'trianglo' ),
			'meuble'                                => __( 'Furniture', 'trianglo' ),
			'vehicule'                              => __( 'Passenger or off-highway vehicle', 'trianglo' ),
			'piece_vehicule'                        => __( 'Vehicle part', 'trianglo' ),
			'piece_marine'                          => __( 'Recreational boat or boat part', 'trianglo' ),
			'bpa_boisson'                           => __( 'Canned or bottled food or drink (BPA)', 'trianglo' ),
			'thc'                                   => __( 'Cannabis product (THC)', 'trianglo' ),
			'poussiere_bois'                        => __( 'Wood dust', 'trianglo' ),
			'autre'                                 => __( 'Other special category', 'trianglo' ),
		);
		return $labels[ $value ] ?? $value;
	}
}
