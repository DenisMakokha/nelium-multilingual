# Nelium Multilingual

A **standalone** WordPress multilingual plugin that **automatically translates** your site using **Microsoft Translator Text API (v3)** and serves **real, indexable HTML** on **SEO-friendly language URLs** (e.g., `/de/`, `/fi/`, `/ms/`).  

> Your goals: **automatic translation**, **SEO URLs**, **hreflang**, **low/no cost**, and coverage for your target countries.  
> This plugin is designed to meet those goals by using Microsoft's generous free quota (~**2M chars/month**) and delivering **server-rendered** translations that Google can crawl.

## Highlights

- **Standalone**: No dependency on other translation plugins.
- **Automatic translation** via **Microsoft Translator** (server-side).
- **SEO-friendly URLs**: `/de/`, `/fi/`, `/ms/`, etc.
- **Indexable HTML**: Google sees translated HTML, not a JS overlay.
- **`hreflang`**: Region-aware alternates + `x-default`.
- **Multilingual sitemap** (per-language).
- **Browser language redirect** (first visit, cookie-guarded).
- **Caching**: Per-URL, per-language, invalidated on content changes.
- **Coverage**: Supports **Khmer, Malay, Tamil, Korean** in addition to European languages.

## SEO Integration

Nelium Multilingual includes built-in integration with popular WordPress SEO plugins:

- SiteSEO.io
- Yoast SEO
- RankMath
- All in One SEO Pack

The SEO integration automatically detects which plugin is active and adapts accordingly, providing seamless compatibility with hreflang tags, sitemaps, and meta tags.

For more information about the SEO integration, see [seo-integration/README.md](seo-integration/README.md).

## Requirements

- WordPress **5.8+** (6.x recommended)  
- PHP **7.4+** (8.0+ recommended)  
- An **Azure Translator** subscription (free tier available)
  - **Subscription Key**
  - **Region** (e.g., `eastus`, `westeurope`)

## Installation

1. Upload the plugin ZIP (Plugins → Add New → Upload Plugin) and **Activate**.  
2. Permalinks → ensure you're **not** using Plain permalinks (Pretty permalinks required).  
3. Go to **Settings → Nelium Multilingual** and configure (see below).  
4. Visit **Settings → Permalinks → Save** once to flush rewrite rules.

## Configuration

1. **Microsoft Credentials**: Key + Region.  
2. **Languages**: Slug, Hreflang, Microsoft Tag.  
3. **Default Language**: Root language.  
4. **Caching**: TTL + invalidate on update.  
5. **SEO**: Hreflang, Canonical, Sitemap.  
6. **Redirect**: Browser language redirect (cookie-guarded).  
7. **Glossary**: Exclusions, do-not-translate, preferred terms.

## How It Works

1. Registers rewrite rules → `/lang/slug/`.  
2. Renders source → sends text chunks to Microsoft.  
3. Composes translated DOM → caches result.  
4. Serves translated HTML + hreflang.

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for the full changelog.

## License

GPL-2.0+