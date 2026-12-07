# disable-other-plugin-notices 2.5.12 verification — December 7, 2026

## Source and package

Release commit: `a1f6e95e4a2aa8ab13f3ae83d58f27ac9aeca87b`. Tag: `v2.5.12`. ZIP: `disable-other-plugin-notices.2.5.12.zip` (1417228 bytes). SHA-256: `d3915350dc1eb139a15147a5c476bfc4b1941d477f5ab482f09ac8f9a8df56eb`.

Shared PHPCS on the changed files, all standalone PHP test entrypoints (notice collector 62/62 with new cases for layout on `in_admin_header`, late settings messages and a removed render hook), the real `WP_Hook` test against WordPress 7.1.4, the banner watcher test (19/19), the package permission test, a single package root and the version header in the packaged plugin file passed.

## Live check

On a Docker copy of a WooCommerce store (WordPress 7.1.4, WooCommerce 11.1.1, ACF 6.8.10), with grouping on:

- The WooCommerce header stays in place on Products, Orders, Settings, Settings > Payments and Status. In 2.5.11 it was inside the panel, and on Payments it disappeared completely.
- The ACF toolbar on Field Groups stays in place. In 2.5.11 it was inside the panel.
- A "settings saved" message that a plugin prints inside its own page after the panel is shown appears in the page body. In 2.5.11 it was lost.
- No PHP errors on any of these screens or on the Dashboard and Plugins screens.

## Published

Published latest release: https://github.com/hackrepair/disable-other-plugin-notices/releases/tag/v2.5.12. The ZIP and its SHA-256 sidecar are attached. The downloaded ZIP matches the recorded SHA-256, and the tag and `main` point at the release commit.
