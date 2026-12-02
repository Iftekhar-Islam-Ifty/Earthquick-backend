# Rthquick project record

This folder indexes completed work, active phase work, plans and historical
operational references. Planned items are not complete implementation.

## Phase history

| Phase | Status | Record |
|---|---|---|
| 0 - Business rules | Recorded | [Phase 0](phases/phase-00-business-rules/PHASE_0_BUSINESS_RULES.md) |
| 1 - Baseline and data integrity | Completed | [Phase 1](phases/phase-01-baseline/PHASE_1_BASELINE.md) |
| 2 - Shared UI and general catalog | Completed | [Phase 2](phases/phase-02-catalog-and-ui/PHASE_2_SHARED_UI.md) |
| 3 - Catalog/vendor integrity | Completed | [Phase 3](phases/phase-03-vendor-integrity/PHASE_3_CATALOG_VENDOR.md) |
| 4 - Checkout and orders | Completed | [Phase 4](phases/phase-04-checkout-orders/PHASE_4_CHECKOUT_ORDERS.md) |
| 5 - Platform identity | Completed | [Phase 5](phases/phase-05-platform-identity/PHASE_5_PLATFORM_IDENTITY.md) |
| 6 - Production readiness | Local implementation complete; hosting handoff pending | [Phase 6](phases/phase-06-production-readiness/PHASE_6_PRODUCTION_READINESS.md) |
| 7 - Payments | COD local work complete; bKash deferred | [Phase 7](phases/phase-07-payments/PHASE_7_ONLINE_PAYMENTS.md) |
| 8 - After-sales | Local workflow complete; production gates pending | [Phase 8](phases/phase-08-after-sales/PHASE_8_AFTER_SALES.md) |
| 9 - Customer communications | Local implementation complete; production gates pending | [Phase 9](phases/phase-09-customer-communications/PHASE_9_CUSTOMER_COMMUNICATIONS.md) |
| 10 - Bright and Heaven | Phases 1, 3, 4, 6 and 9 implemented; Phase 2 catalog and Phase 8 verified onboarding await seller data; Phase 5 consolidated into Phase 8; Phase 7 partial live browser review, final journey/variant/reduced-motion checks pending | [Phase 1 foundation](phases/phase-10-bright-heaven/PHASE_10_PHASE_1_BRAND_FOUNDATION.md) · [Phase 2 catalog](phases/phase-10-bright-heaven/PHASE_10_PHASE_2_ELECTRICAL_CATALOG.md) · [Phase 3 product experience](phases/phase-10-bright-heaven/PHASE_10_PHASE_3_PRODUCT_EXPERIENCE.md) · [Phase 4 integration verification](phases/phase-10-bright-heaven/PHASE_10_PHASE_4_INTEGRATION_VERIFICATION.md) · [Phase 5 intake preparation](phases/phase-10-bright-heaven/PHASE_10_PHASE_5_CATALOG_ONBOARDING.md) · [Phase 6 store/catalog separation](phases/phase-10-bright-heaven/PHASE_10_PHASE_6_STORE_HOME_CATALOG_SEPARATION.md) · [Phase 7 responsive store journeys](phases/phase-10-bright-heaven/PHASE_10_PHASE_7_RESPONSIVE_STORE_JOURNEYS.md) · [Phase 8 verified catalog onboarding](phases/phase-10-bright-heaven/PHASE_10_PHASE_8_VERIFIED_CATALOG_ONBOARDING.md) · [Phase 9 customer journey readiness](phases/phase-10-bright-heaven/PHASE_10_PHASE_9_CUSTOMER_JOURNEY_READINESS.md) |
| 11 - Security hardening | Account controls and first-admin-login email challenge implemented and deployed; live NOC SMTP tested; public-root/HTTPS/CSP, backup/restore and release checks pending | [Security hardening plan](phases/phase-11-security-hardening/PHASE_11_SECURITY_HARDENING_PLAN.md) |
| 12 - Marketplace UX | Architecture confirmed; navigation clarity and copy cleanup started; hero redesign and page-wide visual QA pending | [Marketplace UX plan](phases/phase-12-marketplace-ux/PHASE_12_MARKETPLACE_UX.md) |

The Nous Telos newsletter signup and deployment gate are recorded in
[newsletter subscription (2026-11-28)](phases/phase-09-customer-communications/NEWSLETTER_SUBSCRIPTION_2026-11-28.md).
The admin campaign workflow is recorded in
[newsletter campaigns (2026-11-28)](phases/phase-09-customer-communications/NEWSLETTER_CAMPAIGNS_2026-11-28.md).

Use the current source as the implementation authority when historical documents
conflict. See `PROJECT_MEMORY.md` for current owner direction.

## Plans and references

- [Initial handover review (2026-11-29)](plans/INITIAL_HANDOVER_REVIEW_2026-11-29.md) — local correctness checks, test-suite status, traffic limits and production gates.
- [External review triage and ordered follow-up (2026-11-26)](plans/EXTERNAL_REVIEW_TRIAGE_2026-11-26.md) — source-checked priorities; checkout stock/retry fixes and a scoped UI follow-up implemented locally, remaining verification tracked there.
- [Phase 10 plan](plans/PHASE_10_BRIGHT_STORE_HEAVEN_BRAND.md)
- [Bright catalog intake template](reference/BRIGHT_CATALOG_INTAKE_TEMPLATE.csv)
- [Rthquick identity update](reference/RTHQUICK_RENAME_2026-11-16.md)
- [Order retention reference](reference/ORDER_RETENTION.md)
- [Historical cPanel deployment guide](reference/CPANEL_DEPLOYMENT_GUIDE.md) -
  older hosting/version details may be stale; use only after review.
