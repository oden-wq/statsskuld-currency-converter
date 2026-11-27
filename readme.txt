=== Statsskuld Currency ===
Contributors: oden-wq
Tags: currency, converter, exchange rates
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A customizable currency converter with Swedish and English interfaces. Development preview; not a stable release.

== Description ==
Add a currency converter with light or dark styling, your own accent colour and configurable starting currencies. Supports SEK, EUR, USD, GBP, NOK and DKK. Exchange dates are displayed and bank charges are excluded.

Desktop and mobile-emulated browser smoke checks have passed. Final service-policy and release review remain pending.

= External service =
The plugin contacts https://statsskuld.se/currency-rates only after an administrator enables the service in Settings > Statsskuld Currency. Requests originate from your WordPress server and expose its IP address to Statsskuld. No visitor amounts are transmitted. Successful rate snapshots are cached for one hour, failed requests have a one-minute retry delay, and snapshots older than seven days are rejected. The service is operated by Statsskuld.se; no service availability guarantee is provided by this preview.

Rates are supplied by Statsskuld, not fetched directly from Riksbanken. The supported foreign currency codes (EUR, USD, GBP, NOK and DKK) are also published by Riksbanken; SEK is the calculation base. This does not imply that each delivered observation originates from Riksbanken.

Service privacy policy: https://statsskuld.se/artiklar/13718
Site registration terms: https://statsskuld.se/artiklar/13716 (not dedicated API terms).

The source link is optional and disabled by default.

== Installation ==
1. Upload the statsskuld-currency folder to wp-content/plugins, or install the ZIP through Plugins > Add New > Upload Plugin.
2. Activate Statsskuld Currency.
3. Enable the external rate service under Settings > Statsskuld Currency.
4. Insert a Shortcode block containing [statsskuld_currency].

== Frequently Asked Questions ==
= How do I customize the converter? =
[statsskuld_currency language="sv" from="EUR" to="SEK" amount="250" theme="dark" accent="#e7c775" radius="12"]

Language accepts sv or en. Theme accepts light or dark. Radius is clamped to 0–40 pixels.

= Is this a trading quote? =
No. These are dated reference rates. Bank fees and exchange spreads are not included.

= What happens on uninstall? =
The plugin deletes its settings and cached rates. Shortcodes in your content are not automatically deleted.

== Changelog ==
= 0.1.0 =
Development preview: shortcode converter, opt-in rate service, caching, themes and customization.
