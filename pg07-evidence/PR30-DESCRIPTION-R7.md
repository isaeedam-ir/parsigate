## Summary

Adds IranDargah IPG v2 to ParsiGate. Related to #15.

- Uses the existing native `pay` / `verify` callbacks in `Gateways.php`, the shared order-authority helper, and the order amount in Verify.
- Leaves `WC_Gateway.php` byte-identical to upstream. Removes the six proposed lifecycle/return features, the separate integration class and advisory locks.
- Provides sandbox/production credentials, optional HMAC V1/V2, order-bound idempotency, Persian translations and regression tests.

## Testing

On the exact native-flow revision `cc5acbda`:

- 99 mandatory WooCommerce mock-provider cases passed across Legacy and HPOS cache off/on; 21 deliberate mutation/concurrency cases remain review boundaries.
- PHP 8.1.10 and 8.5.6: 225 PHPUnit tests / 829 assertions passed per runtime (existing temporary IranKish test-only shim excluded from the PR). PHP 7.4 production syntax passed; full runtime not tested.
- Real IranDargah sandbox: five successful payments and four cancellations across Classic/Blocks and Legacy/HPOS. A controlled cookie-free Classic POST return showed order details, an empty cart and correct stock. Successful historical Blocks scenarios used a temporary second gateway selection; single-gateway Blocks remains a known limitation.
- Follow-up formatting affects only the new driver and its tests; normalized executable tokens match the tested revision. PHP 8.4 syntax, 46 test-method cases / 98 assertions in a lightweight runner (not PHPUnit), and 27 synthetic HMAC/boundary checks passed. The full Woo/PHPUnit matrix was not repeated for formatting-only changes.

## Review notes

- The intermittent missing payment method in single-gateway Checkout Blocks also reproduced with Sepal. A separate [experimental registration-order fix](https://github.com/isaeedam-ir/parsigate/commit/ef31f07ddf6a48106096206a1d40fb6cc4e242bf) passed 9 guarded native dry runs (no payment); it is deliberately not included in this PR.
- The 21 mocked boundaries cover order total/quantity or credentials changing during Create/Verify/completion and parallel callbacks. Some cases completed despite a mutation; duplicate completion hooks were observed, not a proven duplicate bank debit. These remain open for maintainer scope/risk review before merge, without reintroducing locks or shared lifecycle code.
- Historical WPCS findings are acknowledged; the follow-up cleans scoped array/PHPDoc formatting, but a fresh complete PHPCS scan was not run. Live signing-enabled terminal, full PHP 7.4 runtime and external persistent cache were not qualified. Uncertain transactions require reconciliation rather than an automatic new payment.
