# Statsskuld Currency for WordPress

A small, customizable currency converter powered by [Statsskuld.se](https://statsskuld.se/valutakurser). Give visitors a useful way to compare currencies without leaving your website.

![Swedish currency converter](docs/images/screenshot-1.png)

## Install

Download the ZIP from [Releases](https://github.com/oden-wq/statsskuld-currency-converter/releases/latest), upload it through **Plugins → Add New → Upload Plugin**, and activate it. Enable the rate service under **Settings → Statsskuld Currency**. Add a Shortcode block:

```text
[statsskuld_currency language="en" from="USD" to="EUR"]
```

For Swedish and a custom dark design:

```text
[statsskuld_currency language="sv" from="EUR" to="SEK" amount="250" theme="dark" accent="#e7c775" radius="12"]
```

## Designed for your website

- Swedish and English visitor interfaces, independent of the page language.
- Any available currency pair, not just conversions to SEK.
- Up to 29 eligible foreign currencies plus SEK. Missing rates are omitted.
- Custom starting amount, accent colour, corner radius and light/dark theme.
- Responsive layout, accessible labels and live result announcements.
- Multiple independent converters on one page.
- Dated rates, server-side caching and browser-only amount calculations.
- Optional source credit controlled by the administrator; off by default.

![English dark theme](docs/images/screenshot-2.png)

[Watch the demonstration](https://github.com/oden-wq/statsskuld-currency-converter/releases/latest) · [Svensk installationsguide](docs/SVENSKA.md)

## Currency coverage

AUD, BRL, CAD, CHF, CNY, CZK, DKK, EUR, GBP, HKD, HUF, IDR, ILS, INR, ISK, JPY, KRW, MXN, MYR, NOK, NZD, PHP, PLN, RON, SGD, THB, TRY, USD, ZAR and SEK. Only currencies with valid rates on the newest usable snapshot date appear. All listed currencies are not guaranteed every day.

## Privacy and source

Only after administrator opt-in, WordPress requests the existing public Statsskuld rate feed. Statsskuld receives the server IP, not the visitor's entered amount. Successful snapshots are cached for one hour; failures are retried after one minute. Snapshots over seven days old are rejected. No API key or paid subscription is required.

Statsskuld supplies the rates. The eligible foreign currency codes also occur in Riksbanken's coverage; that does not mean each observation comes directly from Riksbanken. Rates are indicative and exclude bank fees and spreads.

[Service privacy](https://statsskuld.se/artiklar/13718) · [Site registration terms](https://statsskuld.se/artiklar/13716) (not dedicated API terms).

## Development

```sh
node --test tests/converter.test.cjs
php tests/snapshot.php
python3 scripts/package.py
```

The ZIP contains only the installable plugin and license. No private Statsskuld service code, credentials or backend changes are included. GPL-2.0-or-later.
