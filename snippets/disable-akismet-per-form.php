<?php
/**
 * Disable Akismet spam filtering for specific Gravity Forms IDs.
 *
 * Replace the form IDs in $excluded_form_ids with the IDs of the forms
 * where you want Akismet bypassed while keeping Akismet active elsewhere.
 *
 * Hook: gform_akismet_enabled_{FORM_ID}
 */

declare(strict_types=1);

$excluded_form_ids = array( 12, 34 );

foreach ( $excluded_form_ids as $form_id ) {
	add_filter( 'gform_akismet_enabled_' . (int) $form_id, '__return_false' );
}
