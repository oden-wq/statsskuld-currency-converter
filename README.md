# Statsskuld Currency — implementation draft
New standalone marketing client. No private service code or credentials included.

Install folder under WordPress plugins, activate, enable external rate service under Settings → Statsskuld Currency, then use `[statsskuld_currency language="sv" from="EUR" to="SEK" accent="#166534"]`.

External service: https://statsskuld.se/currency-rates . Requests originate from WordPress server only, after explicit administrator opt-in. Amounts remain in visitor browser. Rate snapshots cached one hour; failure backoff one minute. Rates older than seven days rejected. Credit is off by default. Uninstall removes plugin settings and cached rates.

**Not release-ready.** PHP syntax check passed. Visual browser review, block registration, broader language coverage, automated regression tests and release packaging remain. WordPress installation, activation and server-rendered integration were checked on 2026-11-27. Public data endpoint is an existing historical contract, not a guaranteed versioned API. Service terms/redistribution rights need parent verification.

## About Statsskuld

[Statsskuld.se](https://statsskuld.se) provides financial information and tools. This independent WordPress client uses its [currency rates](https://statsskuld.se/valutakurser) to help visitors compare amounts in SEK, EUR, USD, GBP, NOK and DKK.

## Features in this development version

- Swedish and English converter interfaces.
- Configurable starting currency pair, amount, accent colour, light/dark theme and corner radius.
- Automatic black/white result text for readable accent contrast.
- Multiple converters on one page.
- Server-side rate caching and visible rate dates.
- Browser-only calculations: visitors’ entered amounts are not sent to Statsskuld.
- Optional source attribution controlled by the site administrator.

## Development status

This repository is a development preview, not a stable release or a WordPress.org listing. Screenshots, a demonstration film and installation packages will follow after integration and visual review. Do not use this draft as a production-ready release.

## Source boundary

Only newly created standalone client code belongs in this repository. Statsskuld’s backend, private repositories, credentials and internal APIs are not included.

## License

GPL-2.0-or-later.

## Styling example

```text
[statsskuld_currency language="sv" from="EUR" to="SEK" amount="250" theme="dark" accent="#e7c775" radius="12"]
```

`theme` accepts `light` or `dark`; `radius` is clamped to 0–40 pixels. The widget fits its parent up to 520 pixels.

## Verification — 2026-11-27

A disposable WordPress installation with SQLite successfully activated the plugin and rendered two shortcode instances using the live rate snapshot. Verified six currencies, SEK base, current rate date, dark-theme attribute and black foreground for a gold accent. PHP lint and JavaScript syntax checks passed.

Visual QA is still pending: the browser tool rejected the local test URL under its navigation policy. These checks do not establish browser interaction, mobile layout or production readiness.

## Tests and packaging

Run `node --test tests/converter.test.cjs` for calculation, invalid-input, missing-rate and multi-instance regression checks. All five tests passed on 2026-11-27. These are isolated JavaScript tests, not browser tests.

Run `python3 scripts/package.py` to produce `dist/statsskuld-currency-0.1.0-preview.zip`. The package includes only the plugin, assets, WordPress readme and GPL license. This is a development preview pending visual QA and service-policy review before directory submission.

## Browser verification — 2026-11-27, follow-up

The earlier navigation-policy blocker is resolved. OpenClaw browser review now covers desktop and iPhone 13 emulation in WordPress Twenty Twenty-Five, with both light and dark converter instances. Text, inputs, results and rate/source information remain readable within the mobile viewport.

Verified by browser input: 250 EUR → 2,797.76 SEK using the displayed snapshot; changing destination to EUR yields 250 EUR; negative input displays the Swedish validation message. The second converter stays unchanged. Browser error log contains zero entries. This is a smoke check, not an exhaustive accessibility audit or physical-device test.

[Desktop screenshot](docs/images/wordpress-desktop.png) · [Mobile screenshot](docs/images/wordpress-mobile.jpg)

![Currency converter in WordPress](docs/images/wordpress-desktop.png)

Demonstration film, polished distribution assets and final release review remain pending.
