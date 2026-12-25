<?php
/**
 * Send an admin email alert whenever a Gravity Forms entry is marked as Spam.
 *
 * Useful when Honeypot or spam filters are enabled on lead/payment forms and you
 * want to catch false positives the same day rather than discovering them weeks later.
 *
 * Hook: gform_update_status
 */

declare(strict_types=1);

add_action(
	'gform_update_status',
	static function ( $entry_id, $property_value, $previous_value ): void {
		if ( 'spam' !== $property_value || 'spam' === $previous_value ) {
			return;
		}

		if ( ! class_exists( 'GFAPI' ) ) {
			return;
		}

		$entry = GFAPI::get_entry( (int) $entry_id );
		if ( is_wp_error( $entry ) || ! is_array( $entry ) ) {
			return;
		}

		$form_id  = (int) ( $entry['form_id'] ?? 0 );
		$form     = $form_id > 0 ? GFAPI::get_form( $form_id ) : false;
		$title    = is_array( $form ) && ! empty( $form['title'] ) ? $form['title'] : 'Form #' . $form_id;
		$edit_url = admin_url(
			sprintf(
				'admin.php?page=gf_entries&view=entry&id=%d&lid=%d',
				$form_id,
				(int) $entry_id
			)
		);

		$recipient = get_option( 'admin_email' );
		$subject   = sprintf( '[Gravity Forms] Entry #%d marked as Spam (%s)', (int) $entry_id, $title );
		$body      = sprintf(
			"Entry #%d on \"%s\" was marked as spam.\n\nReview or restore it here:\n%s\n",
			(int) $entry_id,
			$title,
			$edit_url
		);

		wp_mail( $recipient, $subject, $body );
	},
	10,
	3
);
