=== The Hack Repair Guy's Disable Other Plugin Notices ===
Contributors: hackrepair
Tags: admin notices, notices, dashboard, admin, clutter
Requires at least: 6.7
Tested up to: 7.1.3
Requires PHP: 7.4
Stable tag: 2.5.12
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Support link: https://github.com/hackrepair/disable-other-plugin-notices/discussions

Groups admin notices from other plugins and themes into one collapsed panel, while WordPress core notices stay where they are.

== Description ==

The native View Details window includes an Other THRG Plugins guide to seven other tools from The Hack Repair Guy.

Every plugin thinks its notice is the important one. Open wp-admin on a busy site and the actual page starts three screens down, under review requests, upgrade offers, setup wizards, and license reminders.

The Hack Repair Guy's Disable Other Plugin Notices takes the notices that come from plugins and themes and puts them in one collapsed panel labeled "Other plugin notices." Nothing is deleted and nothing is silenced. The notices are still there, still complete, still dismissible, one click away in the panel. Everything else on the screen moves back up where it belongs.

Notices from WordPress itself are never touched. Core update reminders, PHP version warnings, Site Health results, and settings-saved messages keep their normal position at the top of the screen. That distinction is the whole point of the plugin: the notices that matter for running the site stay in front of you, and the marketing sits in a drawer.

= How it decides what is a core notice =

When an admin page is about to print its notices, the plugin asks PHP which file each registered notice callback was written in. A callback declared inside wp-admin or wp-includes is WordPress itself and is left alone. A callback declared anywhere else, such as a plugin folder, a theme, an mu-plugin, or a drop-in, is moved into the panel.

This is attribution by origin rather than guesswork about wording or CSS classes, so a plugin cannot avoid the panel by styling its notice to look like a core message, and a core notice cannot be swept up by accident. When the origin of a callback cannot be determined, the notice is left exactly where it is.

= Per user, not per site =

Grouping is on the moment the plugin is activated. Any user who prefers the old behavior can turn it off for their own account in the Screen Options tab, on any screen where a notice was grouped. The setting is stored per user, so one administrator switching it off does not change what anyone else sees.

= What it does not do =

It does not delete notices, dismiss them on your behalf, write to other plugins' options, collect analytics, add a menu item, add a settings page, add an upsell, or display a notice of its own. Its only outbound request is the update check described below. Notice grouping runs only in wp-admin; on the front end it prints nothing.

= For developers =

Five filters are available:

* `dopn_grouping_enabled` - override the per-user setting.
* `dopn_collapse_notice` - keep an individual notice in its normal position.
* `dopn_panel_open` - render the panel expanded instead of collapsed.
* `dopn_show_screen_option` - suppress the Screen Options checkbox on a specific screen.
* `dopn_js_late_banner_selectors` - add CSS selectors for banners that another plugin inserts with JavaScript after the page loads.

== Installation ==

1. Upload the `disable-other-plugin-notices` folder to `/wp-content/plugins/`, or install the plugin through the Plugins screen in WordPress.
2. Activate the plugin through the Plugins screen.
3. That is all. Grouping is active immediately, with no configuration.

To turn grouping off for your own account, open the Screen Options tab at the top right of any admin screen that has grouped notices, clear the "Group notices from other plugins and themes into one panel" checkbox, and click Apply.

== Support ==

For questions, ideas and community support, visit GitHub Discussions:
https://github.com/hackrepair/disable-other-plugin-notices/discussions

Report reproducible bugs through Issues:
https://github.com/hackrepair/disable-other-plugin-notices/issues

Report security concerns privately to Jim Walker at jim@hackrepair.com. Do not include credentials or sensitive site information in public posts.

== Frequently Asked Questions ==

= Does this hide WordPress security or update notices? =

No. Notices printed by WordPress core are never moved. Core update nags, PHP version warnings, Site Health criticals, and the messages WordPress prints after you save settings all stay in their normal place at the top of the screen.

= Where do the other notices go? =

Into a collapsed panel at the top of the same screen, in the order WordPress would have printed them. Click the panel to expand it. The notices inside keep their own markup, styling, dismiss buttons, and links, so anything you could do with a notice before you can still do inside the panel.

= Will a plugin's setup wizard or activation notice still work? =

Yes. The notice callback runs at its original hook and priority. Its output is shown in the grouped panel, and its buttons and links remain available there.

= Are there notices it cannot catch? =

Yes, and this is worth knowing before you install. The plugin works with notices registered on the standard WordPress notice hooks, which is how the overwhelming majority are printed. Banners that a plugin inserts with JavaScript after the page loads are moved only when they match a known selector, such as Elementor's conversion banner; others can be added with the `dopn_js_late_banner_selectors` filter. A plugin that echoes its notice directly into the page from some other hook is printing outside the system and will keep appearing in its usual place.

= Does it work on multisite? =

Yes. Network admin screens and user admin screens are handled alongside regular admin screens, and the per-user setting follows the user across the network.

= Why does it say "Other plugin notices" when a notice was from a theme? =

The wording matches what site owners call the problem. Themes print notices far less often than plugins do, and adding "and theme" to every label takes space without adding clarity. The plugin handles theme notices identically.

= What if I want a specific notice to stay where it was? =

Use the `dopn_collapse_notice` filter:

`add_filter( 'dopn_collapse_notice', function( $collapse, $source, $hook, $priority ) {
    if ( false !== strpos( $source, 'woocommerce' ) ) {
        return false;
    }
    return $collapse;
}, 10, 4 );`

The filter also supplies the original callable as an optional fifth argument. To leave one confirmed security alert callback visible while grouping other notices from the same plugin, use a site-specific mu-plugin and replace the example function name with the exact registered alert callback:

`add_filter( 'dopn_collapse_notice', function( $collapse, $source, $hook, $priority, $callback ) {
    return 'admin_notices' === $hook && 'my_security_alert_callback' === $callback ? false : $collapse;
}, 10, 5 );`

No automatic security alert classification is performed; configure exact exclusions for known callbacks on your installation.

= What data does the plugin store? =

One user meta value per user who changes the setting, recording whether grouping is on. The update checker also keeps a small record of its last GitHub check and a scheduled check event, and a short-lived note is saved if GitHub rate-limits a check. Uninstalling the plugin deletes all of these.

= How do updates work? =

This plugin is not distributed on the WordPress.org repository, so it checks its own GitHub releases instead. When a new version is published there, the Plugins screen shows an "update available" notice and offers a one-click update, the same as any WordPress.org plugin. The only outbound request this adds is the periodic check against GitHub for a newer release; nothing about your site's content, users, or configuration is sent. Update checks use [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker "Plugin Update Checker on GitHub") by Jānis Elsts (MIT license), included unmodified.

= How can I suggest improvements or report bugs? =

For questions and ideas, visit [GitHub Discussions](https://github.com/hackrepair/disable-other-plugin-notices/discussions). To report a reproducible bug, open a [GitHub issue](https://github.com/hackrepair/disable-other-plugin-notices/issues).

= Support =

If you found this plugin helpful, please [buy Jim a cup of coffee?](https://hackrepair.com/donations/buy-jim-a-coffee)

Questions and Feedback: For questions, ideas, or help with the plugin, [visit GitHub Discussions](https://github.com/hackrepair/disable-other-plugin-notices/discussions).

== Changelog ==

= 2.5.12 =
* Fixed: The WooCommerce header bar on Products, Orders, Settings and Status, and the Advanced Custom Fields toolbar, were moved into the collapsed panel. Output printed on `in_admin_header` is now grouped only when it carries a notice class. Page layout stays in place.
* Fixed: On WooCommerce Settings > Payments, and on other screens where a plugin clears `all_admin_notices`, the panel and everything in it disappeared. The panel is now printed as soon as its hook is removed.
* Fixed: A message a plugin prints inside its own settings page, after the panel was shown (a "settings saved" notice, for example), was lost. It now prints where the plugin put it. Output already in the panel is not repeated.

= 2.5.11 =
* View Details now shows the version of the available update instead of the installed version.
* Uninstalling now also removes the update checker's saved data, temporary notes and scheduled check.
* Corrected the readme on stored data, JavaScript banners and the available filters.

= 2.5.10 =
* The Other THRG Plugins tab in View Details now lists Bunker and Stickies and ends with a donation note.

= 2.5.9 =
* Expanded Other THRG Plugins in View Details to show five companion tools, excluding the current plugin.
* Plugin Archiver links to its official WordPress.org page.


= 2.5.8 =
* Declare WordPress 7.1.3 compatibility consistently in the readme and native View details.

= 2.5.7 =
* Added a Support entry at the bottom of the FAQ in the View Details window, with the buy-Jim-a-coffee link and GitHub Discussions.
* The View Details "Plugin homepage" link now goes to the GitHub repository.
* The "How can I suggest improvements or report bugs?" answer now points to GitHub Discussions and Issues.

= 2.5.6 =
* Added the THRG heart icons used by the WordPress plugin update list.


= 2.5.5 =
* Normalize all packaged file permissions to 0644 so assets remain readable on hosting with separate PHP and web-server users.
* Add a package-permissions regression check, independent of source file permissions.


= 2.5.4 =
* Updated 2026 THRG heart branding with a gentle two-cycle animation and matching native View Details banner.
* Respects reduced motion and printing; local PNG/CSS assets require no animation library.


= 2.5.3 =
* Explain temporary update-check failures clearly and move diagnostic errors into Technical details.
* Show a retry time for confirmed GitHub rate limits.

= 2.5.2 =
* Compact companion-plugin cards and contain tab content beside the details sidebar.
* Show the installed version in View Details.

= 2.5.1 =
* Restore bundled updater parser dependencies required by View Details.

= 2.5.0 =
* Added an Other THRG Plugins tab to View Details with companion tools and project links.

= 2.4.2 =
* Changed: Renamed the plugin to "The Hack Repair Guy's Disable Other Plugin Notices" in WordPress and project documentation for consistency with other Hack Repair Guy plugins.

= 2.4.1 =
* Fixed: Update checks now use only published GitHub releases with a matching uploaded ZIP; they never fall back to tag or branch source archives.
* Fixed: A release is skipped when its ZIP filename does not match the release version.
* Corrected: WordPress compatibility metadata now matches the version tested on Zendogs (7.1).
* Packaging: Required updater parser files are now included in the Git repository as well as the release ZIP.

= 2.4.0 =
* Changed: Eligible notice callbacks now run on their original hook, with their original arguments and order; only their rendered markup moves to the panel.
* Added: The original callback as the optional fifth argument to `dopn_collapse_notice`, allowing a confirmed alert to stay visible without exempting every notice from its plugin.
* Improved: Request-local caching of callback origins and source ownership reduces repeated reflection and path lookups.
* Improved: Partial notice output is retained if a callback throws an exception.
* Fixed: The notice count stays accurate when a late JavaScript banner joins a panel containing inline style or script markup; the screen-reader count updates too.

= 2.3.0 =
* Changed: Release lookup required a matching uploaded ZIP. Tag and branch source-archive fallback remained possible until the 2.4.1 fix.

= 2.2.1 =
* Added: A branded header image for the WordPress View Details screen in standard and Retina sizes.
* Changed: Compatibility metadata now reports WordPress 8.3.0 exactly instead of the update checker's 8.3.999 fallback.
* Documentation: Added an FAQ contact for suggesting improvements or reporting bugs, with an obfuscated email link.
* Documentation: Standardized PHP requirement displays on `Requires PHP: 7.4`.

= 2.2.0 =
* Added: A lightweight client-side watcher that catches promo banners a plugin builds and inserts with its own JavaScript after the page has loaded, instead of printing them through a WordPress action hook. Elementor's "Go Pro, Go Limitless" banner turned out to be exactly this case: its markup is assembled and inserted by e-conversion-banner.min.js next to the page title, not printed via in_admin_header as the banner's PHP registration suggested, which is why the 2.1.0 fix below did not catch it. This banner is now grouped like any other.
* For developers: Added the `dopn_js_late_banner_selectors` filter to add more CSS selectors for this client-side watcher to catch.

= 2.1.0 =
* Fixed: some plugins print a promotional banner directly into the in_admin_header hook instead of admin_notices, specifically so it renders above the notice area where a grouping plugin would not see it (for example, Elementor's "Go Pro" banner on the Plugins screen). This plugin now applies the same attribution it already uses for notices to in_admin_header itself, so those banners are grouped too.

= 2.0.0 =
* Added: Automatic update checks against this plugin's GitHub releases, so the Plugins screen now shows an "update available" notice and one-click update, the same as a WordPress.org plugin.
* Documentation: Listed the `dopn_show_screen_option` filter under "For developers" (it has existed since 1.0.0 but was missing from this list).

= 1.0.2 =
* Fixed: Supported single-quoted HTML class attributes when marking notices with `below-h2` so core's relocation script skips them.
* Enhanced: Wrapped notice callback replay in `Throwable` error handling to prevent broken third-party notices from crashing the admin or breaking output buffers.
* Enhanced: Added canonical path resolution for symlinked WordPress roots, Bedrock deployments, and Composer-managed plugins.
* Code Quality: Moved the PHPCS output escaping suppression comment above the echo statement for compatibility with static code analyzers.

= 1.0.1 =
* Fixed: a grouped notice could be pulled back out of the panel by WordPress core's own admin JavaScript, which relocates any `.notice`, `.updated`, or `.error` element to just below the page title on screens that have a `.wp-header-end` marker (nearly every list and edit screen). The panel's notice count was still correct; only the visible list was affected. Notices are now marked so core's relocation script skips them, leaving their own styling and dismiss buttons untouched.

= 1.0.0 =
* Initial release.
* Groups notices from plugins, themes, mu-plugins, and drop-ins into one collapsed panel on every admin screen.
* Leaves notices printed by WordPress core in their normal position.
* Adds a per-user on/off checkbox to the Screen Options tab.
* Adds the `dopn_grouping_enabled`, `dopn_collapse_notice`, and `dopn_panel_open` filters.

== Upgrade Notice ==

= 2.5.12 =
Fixes the WooCommerce header and the ACF toolbar being moved into the panel, and notices that went missing on WooCommerce Payments and on some plugin settings pages.

= 2.4.2 =
Updates the displayed plugin name to match The Hack Repair Guy's other plugins.

= 2.4.1 =
Requires a release ZIP matching the release version and prevents source-archive fallback during update checks.

= 2.4.0 =
Preserves notice callback hook context and supports exact callback exclusions for confirmed alerts.

= 2.3.0 =
Introduced the matching release ZIP check; version 2.4.1 closes the remaining source-archive fallback.

= 2.2.1 =
Adds the branded View Details header and improves compatibility and support information.

= 2.2.0 =
Catches promo banners built and inserted by a plugin's own JavaScript after the page loads (Elementor's "Go Pro" banner on the Plugins screen is one of these) which the hook-based grouping in 2.1.0 could not see.

= 2.1.0 =
Groups promotional banners that some plugins print via in_admin_header instead of the normal notice hooks (for example, Elementor's "Go Pro" banner), which previously stayed visible even with grouping on.

= 2.0.0 =
Adds automatic update checks against GitHub releases. After this update, future releases can be installed with the normal one-click WordPress updater instead of a manual re-upload.

= 1.0.2 =
Adds single-quote attribute compatibility for core notice relocation, resilience against broken third-party callbacks, and symlink path resolution.

= 1.0.1 =
Fixes grouped notices sometimes reappearing outside the panel due to WordPress core's own notice-relocation script. Update recommended.

= 1.0.0 =
First release.
