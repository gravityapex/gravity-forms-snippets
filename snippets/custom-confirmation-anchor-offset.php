<?php
/**
 * Scroll to the Gravity Forms confirmation message with a custom top offset.
 *
 * Helpful on themes with sticky/fixed headers where the default confirmation
 * anchor lands partially behind the navigation bar.
 *
 * Hook: gform_confirmation_anchor
 */

declare(strict_types=1);

// Return a positive integer (pixels from top) or true/false.
// Replace with gform_confirmation_anchor_{FORM_ID} to target a single form.
add_filter(
	'gform_confirmation_anchor',
	static function () {
		return 120;
	}
);
