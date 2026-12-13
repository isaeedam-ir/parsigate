## Summary

Adds IranDargah IPG v2 to ParsiGate. Related to #15.

Following the review feedback, the changes are split into two commits:

- `d804491c`: reusable, opt-in WooCommerce payment lifecycle callbacks and return policies. `WC_Gateway` has no IranDargah-specific conditions or dependencies; existing gateways retain the default flow.
- `8694787c`: IranDargah uses those capabilities through its integration. Includes sandbox/production credentials, optional HMAC V1/V2, order-bound idempotency, payment validation, Persian translations and tests.

Order persistence uses WooCommerce CRUD. The integration uses three prepared advisory-lock statements and one prepared read-only settings lookup. No new dependencies or database tables.

## Testing

- PHP 8.1.10 and 8.5.6: 227 PHPUnit tests and 839 assertions passed per runtime, with no failures or skips. An existing temporary IranKish test-only shim was used and is not included in the PR.
- 72 local WooCommerce cases with mocked provider responses passed across legacy storage and HPOS with cache off/on, including Create/Verify, replay, invalid responses, HMAC, and payment regressions for Sepal and NovinoPay.
- Real sandbox Classic/Blocks payments with legacy storage and HPOS passed on the earlier revision; the revised architecture has not been retested against a live provider.

## Notes for review

The generic callbacks are proposed for review. Remaining WPCS findings are acknowledged. Live signing, PHP 7.4 full WooCommerce runtime and external persistent caches were not qualified on this revision. Generic concurrent item changes and late completion-hook mutations remain outside this PR's scope; uncertain or expired attempts require reconciliation rather than an automatic new payment.
