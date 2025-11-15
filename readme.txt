=== SRZ Refer Redirect ===
Contributors: sohagsrz
Tags: redirect, referrer, facebook, url redirect, domain redirect, traffic redirect, seo
Requires at least: 5.0
Tested up to: 6.6
Stable tag: 1.0.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Advanced redirect plugin with referrer-based, domain replacement, URL parameter, and Facebook traffic redirects.

== Description ==

SRZ Refer Redirect is a powerful and flexible WordPress plugin that provides comprehensive redirect functionality for your website. Perfect for managing traffic sources, domain migrations, and advanced URL routing.

= Key Features =

* **Facebook Traffic Redirect** - Automatically redirect all traffic from Facebook to a specified domain with full URL preservation
* **Domain Replacement** - Replace one domain with another while preserving URL paths, query parameters, and hash fragments
* **Specific URL Redirects** - Create custom redirects for specific URLs with exact matching
* **Referrer Contains Redirects** - Redirect visitors based on referrer URL content (keywords, domains, etc.)
* **URL Parameter Redirects** - Redirect based on URL parameters and their values (e.g., ?source=facebook)
* **Priority-Based Processing** - Redirects are processed in a specific order for optimal performance
* **Enable/Disable Toggle** - Master switch to quickly enable or disable all redirect functionality
* **Modern Admin Interface** - Beautiful tabbed interface with visual status indicators
* **Full URL Preservation** - Preserves paths, query parameters, and hash fragments when enabled

= Use Cases =

* Separate Facebook traffic to a different domain
* Redirect traffic from specific sources (Google, Bing, etc.)
* Handle domain migrations while preserving URLs
* Create campaign-specific redirects using URL parameters
* Manage complex redirect rules for SEO purposes
* A/B testing with different traffic sources

= How It Works =

The plugin processes redirects in the following priority order:

1. **URL Parameter Redirects** (Highest Priority) - Checked first
2. **Specific URL Redirects** - Exact URL matching
3. **Referrer Contains Redirects** - Keyword matching in referrer
4. **Facebook Traffic Redirect** - Facebook-specific redirects
5. **Domain Replacement Redirect** (Lowest Priority) - Domain-wide replacement

Once a redirect condition is met, the redirect is executed immediately and further checks are skipped.

= Technical Details =

* Uses WordPress's `wp_redirect()` function with 302 (temporary) redirect status
* Automatically excludes admin area, AJAX requests, and cron jobs
* Detects various Facebook domains (facebook.com, fb.com, m.facebook.com, etc.)
* Validates URLs before redirecting
* Follows WordPress coding standards and best practices

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin panel
2. Navigate to Plugins > Add New
3. Search for "SRZ Refer Redirect"
4. Click "Install Now" and then "Activate"

= Manual Installation =

1. Upload the `srz-refer-redirect` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to SRZ Refer Redirect > Settings to configure

== Frequently Asked Questions ==

= Does this plugin work with caching plugins? =

Yes, the plugin works with most caching plugins. However, if you're using a caching plugin that caches redirects, you may need to clear your cache after making changes.

= Can I redirect based on multiple conditions? =

Yes! You can create multiple redirect rules for each type (URL, referrer, parameters). The plugin processes them in order and redirects on the first match.

= Does the full link redirect preserve query parameters? =

Yes! When "Full Link Redirect" is enabled, it preserves the complete URL including:
* URL path
* Query parameters (?param=value)
* Hash fragments (#section)

= What happens if multiple redirect rules match? =

The plugin uses a priority system. The first matching redirect rule (in order of priority) will be executed, and subsequent checks are skipped.

= Can I disable redirects without deleting my settings? =

Yes! There's a master "Enable Redirects" toggle in the General settings tab that allows you to quickly disable all redirects without losing your configuration.

= Is this plugin compatible with multisite? =

Yes, the plugin works with WordPress multisite installations. Each site can have its own redirect settings.

== Screenshots ==

1. Modern tabbed admin interface for easy navigation
2. Visual status indicators showing active/inactive redirects
3. Facebook traffic redirect configuration
4. Domain replacement settings
5. Specific URL redirect management
6. Referrer-based redirect rules
7. URL parameter redirect configuration

== Changelog ==

= 1.0.2 =
* Added: Facebook redirect ignore option when fbclid parameter is present
* Added: New setting "Ignore When fbclid Present" in Facebook tab
* Allows tracking Facebook clicks separately while redirecting other Facebook traffic

= 1.0.1 =
* Fix: Resolved nonce verification issue causing "expired link" error when saving settings
* Fix: Removed duplicate nonce field in settings form
* Fix: Updated register_setting to use proper array format

= 1.0.0 =
* Initial release
* Facebook traffic redirect functionality
* Domain replacement redirect
* Specific URL redirects
* Referrer contains redirects
* URL parameter redirects
* Modern tabbed admin interface
* Visual status indicators
* Full URL preservation (path, query, hash)

== Upgrade Notice ==

= 1.0.0 =
Initial release of SRZ Refer Redirect. Install and configure your redirect rules as needed.

== Support ==

For support, bug reports, or feature requests:

* GitHub: https://github.com/sohagsrz/srz-refer-redirect
* Email: mdsohagislam25@gmail.com
* Website: https://sohag.xyz

== Credits ==

Developed by Md Sohag Islam (SRZ)

== License ==

This plugin is licensed under the GPL v2 or later.

== Privacy ==

This plugin does not collect, store, or transmit any user data. All redirect rules are stored locally in your WordPress database and are not shared with any third parties.

