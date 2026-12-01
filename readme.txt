=== Statsskuld Currency ===
Contributors: odenwebfinance
Tags: currency, converter, exchange rates
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A responsive currency converter with Swedish and English interfaces, flexible currency pairs and customizable light and dark designs.

== Description ==
Help your visitors compare currencies without leaving your website. Choose the starting amount and currency pair, then match the converter to your site with an accent colour, light or dark theme and rounded or square corners.

* Swedish and English visitor interfaces.
* Any pair of currencies available in the selected rate snapshot.
* Up to 29 foreign currencies plus SEK; availability depends on the feed.
* Responsive design and multiple independent converters per page.
* Visible rate date and readable result contrast.
* Calculations stay in the visitor's browser.
* Optional source link, disabled by default.

Eligible currency codes: AUD, BRL, CAD, CHF, CNY, CZK, DKK, EUR, GBP, HKD, HUF, IDR, ILS, INR, ISK, JPY, KRW, MXN, MYR, NOK, NZD, PHP, PLN, RON, SGD, THB, TRY, USD, ZAR, plus SEK.

Only valid rates from the newest usable date are shown. Missing individual currencies are omitted. These are dated indicative rates, not executable trading quotes; bank fees and exchange spreads are excluded.

= External service =
The plugin contacts https://statsskuld.se/currency-rates only after an administrator enables the service in Settings > Statsskuld Currency. Requests originate from your WordPress server and expose its IP address to Statsskuld. No visitor amounts are transmitted. Successful snapshots are cached for one hour, failed requests have a one-minute retry delay, and snapshots older than seven days are rejected. No API key or paid subscription is required. Service availability is not guaranteed.

Rates are supplied by Statsskuld, not fetched directly from Riksbanken. The eligible foreign currency codes also occur in Riksbanken's published currency coverage; this does not identify the original provider of every delivered observation.

Service privacy policy: https://statsskuld.se/artiklar/13718
Site registration terms: https://statsskuld.se/artiklar/13716 (these are site registration terms, not dedicated API terms).

Source code and development tools: https://github.com/oden-wq/statsskuld-currency-converter

== Installation ==
1. Install the ZIP through Plugins > Add New > Upload Plugin, or upload the statsskuld-currency folder to wp-content/plugins.
2. Activate Statsskuld Currency.
3. Enable the external rate service under Settings > Statsskuld Currency.
4. Insert a Shortcode block containing [statsskuld_currency].

== Frequently Asked Questions ==
= How do I customize the converter? =
[statsskuld_currency language="sv" from="EUR" to="SEK" amount="250" theme="dark" accent="#e7c775" radius="12"]

Language accepts sv or en (default en). Theme accepts light or dark (default light). Radius is clamped to 0–40 pixels (default 24). Amount supports 0–1,000,000,000,000. The widget fills its container up to 520 pixels wide. You can place different configurations on the same page.

= Can I convert between two foreign currencies? =
Yes. Select any available currencies, such as USD and EUR. SEK is only the internal calculation base.

= Why is a currency missing? =
Only currencies with valid positive rates on the displayed snapshot date are offered. The eligible list is not a promise that all currencies will be available every day.

= Does the converter work without service consent? =
No external request is made before administrator consent. The widget displays an unavailable message until the service is enabled and usable rates are obtained.

= Is a source link required? =
No. The administrator may enable it in the plugin settings.

= What happens on uninstall? =
The plugin deletes its settings and cached rates. Shortcodes in your content are not automatically deleted.

== Screenshots ==
1. Swedish light-theme converter with selectable currency pairs and a visible rate date.
2. English dark-theme converter with a custom gold accent.

== Changelog ==

= 1.0.1 =
* Use distinctive product prefixes to prevent conflicts with other plugins.
* Preserve existing service consent and source-link settings during upgrades.

= 1.0.0 =
Initial release: configurable currency pairs, Swedish and English interfaces, light/dark styling, opt-in rate service, caching and browser-side calculations.
