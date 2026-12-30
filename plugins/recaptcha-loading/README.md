# Elementor reCAPTCHA Loading

The demo form places reCAPTCHA on a later step. This MU-plugin defers the
API request until Elementor removes the hidden class from that step. It
keeps the registered API URL, including its callback query parameters.
Elementor still renders the widget and handles form validation.

## Installation

1. Set `HOSTS`, `PAGE_ID` and `FORM_SELECTOR` in the entry file for the
   staging page. The example selector assumes a custom CSS class on the
   Elementor Form widget wrapper.
2. Copy `recaptcha-loading.php` and the adjacent `recaptcha-loading/`
   directory into `wp-content/mu-plugins/`.
3. Verify that Elementor prints its API script after the form markup and
   that only the targeted form uses reCAPTCHA on that page. The loader
   creates an async script using the registered URL. Custom attributes
   from the original script tag, such as an integrity hash, are omitted.

The API loads immediately if the form step is already visible, the markup
is missing, or MutationObserver is unavailable. Admin requests, other
pages and other script handles keep their original script tags.

## Verification

Run `node --test tests/js/recaptcha-loading.test.cjs` from the repository root.
The test harness simulates Elementor's class changes in a small DOM stub.

On staging, open the configured page with DevTools Network recording.
Confirm the API request starts once when the reCAPTCHA step opens. Go
back and reopen the step, then complete and submit the form. Verify that
invalid or missing reCAPTCHA tokens are still rejected and that other
pages load the API as before.
