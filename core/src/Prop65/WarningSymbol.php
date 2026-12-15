<?php
/**
 * Prop 65 warning symbol (27 CCR 25603(a)(1)): black exclamation point in a yellow
 * equilateral triangle with a bold black outline.
 *
 * @package Trianglo
 */

namespace Trianglo\Prop65;

/**
 * Inline SVG, so the symbol needs no file, no request and scales with the text (as tall as the
 * signal word at least, A2-prop65.md 5). Logo `prop65-triangle` of the rules.
 */
final class WarningSymbol {

	/**
	 * Logo of the `us-ca-prop65-*` rules drawn by this class.
	 */
	const LOGO = 'prop65-triangle';

	/**
	 * Tags and attributes of html(), for wp_kses() where the symbol is printed. Pure.
	 *
	 * @return array Allowed HTML.
	 */
	public static function allowedHtml(): array {
		$shape = array(
			'id'           => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		);
		return array(
			'span'    => array(
				'id'         => true,
				'class'      => true,
				'role'       => true,
				'aria-label' => true,
				'style'      => true,
			),
			'svg'     => array(
				'id'          => true,
				'viewbox'     => true,
				'width'       => true,
				'height'      => true,
				'aria-hidden' => true,
				'focusable'   => true,
			),
			'polygon' => $shape + array(
				'points'          => true,
				'stroke-linejoin' => true,
			),
			'rect'    => $shape + array(
				'x'      => true,
				'y'      => true,
				'width'  => true,
				'height' => true,
				'rx'     => true,
			),
			'circle'  => $shape + array(
				'cx' => true,
				'cy' => true,
				'r'  => true,
			),
		);
	}

	/**
	 * Symbol with its accessible name; every element has an id.
	 *
	 * @param string $id    Id of the wrapper; inner elements get suffixes.
	 * @param string $label Accessible name ("Warning symbol").
	 * @return string HTML.
	 */
	public static function html( string $id, string $label ): string {
		$a = static function ( string $v ): string {
			return htmlspecialchars( $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
		};
		return '<span id="' . $a( $id ) . '" class="cfb-notice__logo" role="img" aria-label="' . $a( $label ) . '" style="display:inline-block;width:1.3em;height:1.15em;vertical-align:-.2em;margin-inline-end:.4em">'
			. '<svg id="' . $a( $id . '-svg' ) . '" viewBox="0 0 100 90" width="100%" height="100%" aria-hidden="true" focusable="false">'
			. '<polygon id="' . $a( $id . '-triangle' ) . '" points="50,6 95,84 5,84" fill="#ffd400" stroke="#000" stroke-width="9" stroke-linejoin="round"/>'
			. '<rect id="' . $a( $id . '-bar' ) . '" x="44.5" y="30" width="11" height="33" rx="3" fill="#000"/>'
			. '<circle id="' . $a( $id . '-dot' ) . '" cx="50" cy="73" r="6" fill="#000"/>'
			. '</svg></span>';
	}
}
