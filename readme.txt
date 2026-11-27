=== Servitechnology SEO Suite ===
Contributors: crisorwen66ad9bab08
Tags: seo, sitemap, meta tags, opengraph, twitter cards
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Optimize the technical SEO of your WordPress site: manage titles and meta descriptions per page, auto-generate dynamic XML Sitemaps, and inject Open Graph metadata.

== Description ==

"SEO Suite by Servitechnology" provides essential technical Search Engine Optimization (SEO) tools directly integrated into your WordPress dashboard, without the bloat of other massive SEO plugins.

### Key Features
*   **Per-Page SEO Metabox**: Easily define custom SEO titles and meta descriptions for individual Posts, Pages, and WooCommerce Products.
*   **Global Fallbacks**: Configure a default Home SEO Title and Meta Description for your main page.
*   **Dynamic XML Sitemap**: Automatically generates a fast, dynamically updated `sitemap.xml` listing your posts and pages for better indexing by Google.
*   **Social Media Metadata**: Automatically injects Open Graph (Facebook/LinkedIn) and Twitter Card meta tags into your `head` so your links look beautiful when shared. Allows setting a global fallback image.
*   **Independent Language System**: Configure the plugin to show its interface in English or Spanish.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/servitechnology-seo-suite` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Visit the "Servitech SEO" menu to configure your global Home SEO settings and enable the XML Sitemap.
4. Edit any page or post to see the new SEO Metabox below the content editor.

== Frequently Asked Questions ==

= Does this conflict with other SEO plugins? =
Yes. You should not use multiple SEO plugins at the same time. If you use Yoast, RankMath, or All in One SEO, please disable them before activating Servitechnology SEO Suite to prevent duplicate meta tags.

= How do I submit my sitemap to Google? =
After enabling the XML Sitemap in the settings, copy the link provided (usually `yourdomain.com/sitemap.xml`) and paste it into the Sitemaps section of your Google Search Console account.

== Screenshots ==

1. Global Settings and SEO Health Diagnostics.
2. Per-page SEO Metabox with character counters.

== Changelog ==

= 1.1.0 =
* Fixed critical XML Sitemap HTTP status: now explicitly sends `status_header( 200 )` and exact path matching so Google Search Console never rejects `/sitemap.xml` as 404.
* Security & sanitization: added strict sanitizers for all registered settings (`sanitize_text_field`, `sanitize_textarea_field`, `esc_url_raw`, checkbox `'yes'`/`'no'`, language whitelist), plus `wp_unslash()` and `wp_is_post_revision()` guard on `save_post`.
* SEO quality: stripped shortcodes from auto-generated meta descriptions and added clean fallbacks for archive/category pages so empty Open Graph tags are never emitted.
* Performance & cleanup: cached language option in `gettext` filter and removed development translation helper scripts.

= 1.0.0 =
* Initial release.
