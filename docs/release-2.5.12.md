# disable-other-plugin-notices 2.5.12

- **WooCommerce and ACF:** the WooCommerce header bar (Products, Orders, Settings, Status) and the Advanced Custom Fields toolbar are no longer moved into the collapsed panel. Output on `in_admin_header` is grouped only when it carries a notice class.
- **WooCommerce Payments:** when a plugin clears `all_admin_notices`, as WooCommerce does on Settings > Payments, the panel is printed right away instead of disappearing with everything in it.
- **Late notices:** a message a plugin prints inside its own settings page after the panel was shown now appears where the plugin put it. Output already in the panel is not repeated.

Verified on a WordPress 7.1.4 site with WooCommerce 11.1.1 and ACF 6.8.10. No changes to saved settings.
