<?php
/**
 * Auto-populate hidden Gravity Forms fields with UTM query parameters.
 *
 * Setup in Gravity Forms:
 * 1. Add Hidden fields to your form.
 * 2. Under Field Settings -> Advanced, enable "Allow field to be populated dynamically".
 * 3. Set the Parameter Name to: utm_source, utm_medium, utm_campaign, utm_term, or utm_content.
 *
 * Hook: gform_field_value_{PARAMETER_NAME}
 */

declare(strict_types=1);

$utm_params = array(
	'utm_source',
	'utm_medium',
	'utm_campaign',
	'utm_term',
	'utm_content',
);

foreach ( $utm_params as $param ) {
	add_filter(
		'gform_field_value_' . $param,
		static function ( $value ) use ( $param ) {
			if ( ! empty( $value ) ) {
				return $value;
			}

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Reading public marketing query params.
			if ( isset( $_GET[ $param ] ) && is_string( $_GET[ $param ] ) ) {
				return sanitize_text_field( wp_unslash( $_GET[ $param ] ) );
			}

			return $value;
		}
	);
}
