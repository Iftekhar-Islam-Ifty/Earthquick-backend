# Initial handover review — 2026-11-29

This is a source and isolated-local verification record, not production sign-off.
Current source remains the authority; historical phase notes may describe earlier UI.

## Corrected in this review

- Checkout now locks the coupon row inside the order transaction before testing its
  redemption limit and incrementing usage. Existing product/variant row locks and
  the unique retry order number remain in place. This prevents concurrent MySQL
  checkouts from independently accepting the last available coupon use.
- Search suggestions and the results page share one matching rule. Non-string
  query input no longer causes a 500; terms are capped at 100 characters. Direct
  one-character suggestion requests skip the catalog scan, matching the UI.
- Removed the unused stock Laravel `welcome.blade.php` template. The real `/`
  route continues to use the Rthquick homepage.

## Checks run without business data

- PHPUnit uses in-memory SQLite and temporary storage. With process-local GD
  enabled, the focused checkout, search, variant, regression, product and
  shared-UI run passed 45 tests / 262 assertions.
- Frontend interactions: 12 passed. PHP syntax, `git diff --check`, Vite build,
  Blade view compilation and route caching passed.
- Full historical PHPUnit suite is **not green**: 193 tests, 89 failures and
  6 errors with GD enabled. Many tests still expect the former combined
  homepage, old page copy, or the pre-hardening admin session. The failures
  require a separate test-suite reconciliation; they cannot be dismissed as
  proof that production behavior is correct. No production database was used.

## Concurrent traffic and capacity

- Catalog pages paginate 12 products; the product page loads bounded related
  products. Static product images generally select bundled WebP versions.
- Checkout reads current product prices and locks product/variant rows in a
  transaction before subtracting stock. The coupon fix adds a locked usage
  limit check. These protect correctness, but hot products can queue on row
  locks and still time out under heavy bursts.
- Database-backed sessions and cache share the application database in the
  example configuration. Search uses leading-wildcard `LIKE` across several
  text fields, so large catalogs or frequent live search can raise DB load.
  Rate limits and short-query rejection reduce requests but do not eliminate
  this scaling limit.
- No credible concurrent-user capacity number is available from source alone.
  Shared-host CPU, PHP worker count, MySQL limits, and network/cache behavior
  must be measured on an isolated staging copy with production-like settings.
  Do not load-test the live storefront or business database.

## Before owner handover / live traffic

1. Reconcile the full test suite with the current homepage and admin security
   flow; rerun it with GD available in the test PHP process. Run a controlled
   storefront and admin browser smoke test after the final deployment.
2. Confirm the cPanel document root points only at Laravel `public/`, HTTPS and
   `APP_DEBUG=false` are active, session cookies are secure, and backups can be
   restored. Phase 11 keeps the CSP report-only pending inline-code cleanup.
3. Check the actual host PHP version/extensions, PHP worker and memory limits,
   MySQL table engine and limits, and error logs during a small staged load
   test. Confirm scheduled mail retry and one controlled order/support email.
4. Replace demo Bright product/media data with seller-approved inventory and
   policy details before presenting those items as verified. Keep bKash disabled
   until a real gateway integration is approved and tested.

No migration, seeder, production mutation, or live load test was run here.
