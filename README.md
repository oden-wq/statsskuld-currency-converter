# Statsskuld Currency — implementation draft
New standalone marketing client. No private service code or credentials included.

Install folder under WordPress plugins, activate, enable external rate service under Settings → Statsskuld Currency, then use `[statsskuld_currency language="sv" from="EUR" to="SEK" accent="#166534"]`.

External service: https://statsskuld.se/currency-rates . Requests originate from WordPress server only, after explicit administrator opt-in. Amounts remain in visitor browser. Rate snapshots cached one hour; failure backoff one minute. Rates older than seven days rejected. Credit is off by default. Uninstall removes plugin settings and cached rates.

**Not release-ready.** PHP syntax check passed. Real WordPress integration, visual browser review, block registration, language coverage, configurable accent contrast validation, automated tests and release packaging remain. Public data endpoint is an existing historical contract, not a guaranteed versioned API. Service terms/redistribution rights need parent verification.

## About Statsskuld

[Statsskuld.se](https://statsskuld.se) provides financial information and tools. This independent WordPress client uses its [currency rates](https://statsskuld.se/valutakurser) to help visitors compare amounts in SEK, EUR, USD, GBP, NOK and DKK.

## Features in this development version

- Swedish and English converter interfaces.
- Configurable starting currency pair and accent colour.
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
