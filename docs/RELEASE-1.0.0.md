# Release 1.0.0 — 2026-11-27

## Verification

- Installable ZIP tested in WordPress 7.1.5, PHP 8.5, Twenty Twenty-Five, SQLite test database.
- Official Plugin Check: no errors on the extracted release package.
- Five JavaScript regression tests and PHP snapshot tests passed.
- Browser: 30 currencies available in the tested snapshot, EUR/SEK and EUR/JPY conversion, same-currency preservation, invalid negative amount and independent instances verified.
- Desktop and 390px mobile layouts reviewed in light and dark themes; no horizontal overflow or browser JavaScript errors in the automated smoke check. OpenClaw iPhone 13 visual check completed.
- The block theme's constrained-layout width override was corrected and rechecked.
- Only standalone client code is included. The Statsskuld currency backend was not changed.

## Distribution

- WordPress.org submission accepted under account `odenwebfinance` on November 27, 2026.
- Assigned initial slug: `statsskuld-currency`.
- Automated submission scan: **Pass**.
- Manual review: **Awaiting Review**. Submission is not directory approval.
- Directory artwork is prepared in `docs/wordpress-assets` for the SVN assets directory after approval.
- Demonstration: 1080×1920, 30fps, Swedish narration with English on-screen summaries. Real plugin screenshots and dated rates. Visual scene review and full media decode performed; no claim of human listening verification.

## Follow-up after WordPress review

Address any review feedback, then upload approved source to SVN trunk/tags and artwork to SVN assets. Verify the public directory page and downloadable ZIP. Add the owner's verified WordPress account as committer when available; do not guess the account identity.
