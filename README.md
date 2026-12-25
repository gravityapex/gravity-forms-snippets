# Gravity Forms Snippets

Practical, dependency-free PHP snippets for [Gravity Forms](https://www.gravityforms.com/) and WordPress. Each file is self-contained and ready to drop into a code snippets plugin, a theme's `functions.php`, or `wp-content/mu-plugins/`.

## Snippets

| File | What it does | Hook used |
| --- | --- | --- |
| [`snippets/disable-akismet-per-form.php`](snippets/disable-akismet-per-form.php) | Disable Akismet spam filtering for specific form IDs while keeping it active site-wide. | `gform_akismet_enabled_{FORM_ID}` |
| [`snippets/alert-on-spam-entry.php`](snippets/alert-on-spam-entry.php) | Email site admins when an entry is marked as Spam so false positives from honeypot/filters are caught early. | `gform_update_status` |
| [`snippets/auto-populate-utm-parameters.php`](snippets/auto-populate-utm-parameters.php) | Capture `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, and `utm_content` into hidden fields via dynamic population. | `gform_field_value_{PARAM}` |
| [`snippets/restrict-uploaded-file-downloads.php`](snippets/restrict-uploaded-file-downloads.php) | Require users to be logged in (and optionally hold a specific capability) before downloading Gravity Forms file uploads. | `gform_require_login_pre_download` |
| [`snippets/custom-confirmation-anchor-offset.php`](snippets/custom-confirmation-anchor-offset.php) | Scroll smoothly to the confirmation message with a fixed-header offset after form submission. | `gform_confirmation_anchor` |
| [`snippets/exclude-empty-fields-from-all-fields.php`](snippets/exclude-empty-fields-from-all-fields.php) | Keep `{all_fields}` notification emails clean by skipping empty or zero-value fields cleanly. | `gform_merge_tag_filter` |

## Usage

1. Open the snippet file you need and copy its contents (skip the opening `<?php` tag if pasting into an existing `functions.php` or a Code Snippets plugin).
2. Adjust the form IDs, capability names, or email address noted at the top of the file.
3. Test on a staging site before deploying to production.

## Requirements

- WordPress 6.0+
- PHP 7.4+ (tested on PHP 8.4)
- Gravity Forms 2.7+

## Maintained by GravityApex

Built and maintained by [GravityApex](https://gravityapex.com) — focused, self-hosted add-ons for Gravity Forms, including [Dashboard Studio for Gravity Forms](https://gravityapex.com/product/dashboard-studio-for-gravity-forms/) and native integrations for Google Sheets, Google Calendar, Google Drive, Klaviyo, Pipedrive, and Notion.

## License

MIT — see [LICENSE](LICENSE).
