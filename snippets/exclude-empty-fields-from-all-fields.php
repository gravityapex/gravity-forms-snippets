<?php
/**
 * Exclude specific field types or empty fields from the {all_fields} merge tag.
 *
 * Useful for keeping notification emails concise when forms contain hidden
 * tracking fields, HTML instructions, or optional sections left blank.
 *
 * Hook: gform_merge_tag_filter
 */

declare(strict_types=1);

add_filter(
	'gform_merge_tag_filter',
	static function ( $value, $merge_tag, $modifier, $field, $raw_value ) {
		if ( 'all_fields' !== $merge_tag ) {
			return $value;
		}

		// Skip HTML/section/page fields or blank values in {all_fields}.
		if ( is_object( $field ) && in_array( $field->type, array( 'html', 'page' ), true ) ) {
			return false;
		}

		if ( '' === trim( (string) $raw_value ) ) {
			return false;
		}

		return $value;
	},
	10,
	5
);
