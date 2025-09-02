Nelium Multilingual Plugin
==========================

This is the main directory for the Nelium Multilingual WordPress plugin.

=== Nelium Multilingual ===
Contributors: neliumteam
Donate link: https://example.com/donate
Tags: multilingual, translation, microsoft translator, seo, hreflang, automatic translation, language switcher
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0+
License URI: http://www.gnu.org/licenses/gpl-2.0.txt

A standalone WordPress multilingual plugin that automatically translates your site using Microsoft Translator Text API and serves real, indexable HTML on SEO-friendly language URLs.

== Description ==

Nelium Multilingual is a **standalone** WordPress multilingual plugin that **automatically translates** your site using **Microsoft Translator Text API (v3)** and serves **real, indexable HTML** on **SEO-friendly language URLs** (e.g., `/de/`, `/fi/`, `/ms/`).

= Key Features =

* **Standalone**: No dependency on other translation plugins
* **Automatic translation** via **Microsoft Translator** (server-side)
* **SEO-friendly URLs**: `/de/`, `/fi/`, `/ms/`, etc.
* **Indexable HTML**: Google sees translated HTML, not a JS overlay
* **`hreflang`**: Region-aware alternates + `x-default`
* **Multilingual sitemap** (per-language)
* **Browser language redirect** (first visit, cookie-guarded)
* **Caching**: Per-URL, per-language, invalidated on content changes
* **Coverage**: Supports **Khmer, Malay, Tamil, Korean** in addition to European languages

= SEO Integration =

Built-in integration with popular WordPress SEO plugins:

* SiteSEO.io
* Yoast SEO
* RankMath
* All in One SEO Pack

The SEO integration automatically detects which plugin is active and adapts accordingly, providing seamless compatibility with hreflang tags, sitemaps, and meta tags.

= Requirements =

* WordPress **5.8+** (6.x recommended)
* PHP **7.4+** (8.0+ recommended)
* An **Azure Translator** subscription (free tier available)
  * **Subscription Key**
  * **Region** (e.g., `eastus`, `westeurope`)

= How It Works =

1. Registers rewrite rules → `/lang/slug/`
2. Renders source → sends text chunks to Microsoft
3. Composes translated DOM → caches result
4. Serves translated HTML + hreflang

== Installation ==

1. Upload the plugin ZIP (Plugins → Add New → Upload Plugin) and **Activate**
2. Permalinks → ensure you're **not** using Plain permalinks (Pretty permalinks required)
3. Go to **Settings → Nelium Multilingual** and configure your Microsoft Translator API credentials
4. Visit **Settings → Permalinks → Save** once to flush rewrite rules

== Frequently Asked Questions ==

= Do I need a Microsoft Translator API key? =

Yes, you need a Microsoft Azure Translator subscription. The free tier provides up to 2 million characters per month, which is generous for most websites.

= Which languages are supported? =

The plugin supports all languages available in Microsoft Translator, including European languages (German, French, Spanish, Italian, etc.) and Asian languages (Korean, Japanese, Chinese, Thai, Vietnamese, Malay, Tamil, Khmer, etc.).

= Will this affect my SEO? =

No, the plugin is designed to enhance SEO. It generates real HTML content that search engines can crawl and index, includes proper hreflang tags, and integrates with popular SEO plugins.

= Can I customize translations? =

The plugin focuses on automatic translation. For custom translations, you would need to modify the cached translations or use the built-in glossary feature for specific terms.

= Does it work with caching plugins? =

Yes, the plugin has its own caching system and is compatible with most WordPress caching plugins.

== Screenshots ==

1. Settings page with Microsoft Translator API configuration
2. Language selection interface
3. SEO integration settings
4. Frontend language switcher
5. Multilingual sitemap generation

== Changelog ==

= 1.0.0 =
* Initial release
* Automatic translation using Microsoft Translator Text API (v3)
* SEO-friendly language URLs
* Indexable HTML content for search engines
* Hreflang tag support with region awareness
* Multilingual sitemap generation
* Browser language redirect functionality
* Per-URL, per-language caching system
* Support for 13+ languages including European and Asian languages
* SEO integration with popular WordPress SEO plugins
* Configuration interface for plugin settings
* Microsoft Translator API integration
* Comprehensive documentation

== Upgrade Notice ==

= 1.0.0 =
Initial release of Nelium Multilingual plugin.