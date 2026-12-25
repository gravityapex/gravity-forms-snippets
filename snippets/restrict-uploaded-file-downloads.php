<?php
/**
 * Require authentication (and optionally a capability) to download Gravity Forms file uploads.
 *
 * Applies to download URLs served through Gravity Forms' secure file download handler
 * (?gf-download=...). Adjust $protected_form_ids or leave empty to protect all forms.
 *
 * Hook: gform_require_login_pre_download
 */

declare(strict_types=1);

add_filter(
	'gform_require_login_pre_download',
	static function ( $require_login, $form_id, $field_id ) {
		// Leave empty to protect all forms, or list specific form IDs e.g. array( 5, 8 ).
		$protected_form_ids = array();

		if ( ! empty( $protected_form_ids ) && ! in_array( (int) $form_id, $protected_form_ids, true ) ) {
			return $require_login;
		}

		return true;
	},
	10,
	3
);

add_filter(
	'gform_permission_granted_pre_download',
	static function ( $permission_granted, $form_id, $field_id ) {
		// Restrict downloads to users who can view Gravity Forms entries.
		return current_user_can( 'gravityforms_view_entries' );
	},
	10,
	3
);
