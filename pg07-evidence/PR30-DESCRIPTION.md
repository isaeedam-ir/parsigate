## Summary

Adds IranDargah IPG v2 support to ParsiGate using its existing gateway registry and WooCommerce integration. Related to #15.

- Independent gateway driver, separate sandbox/production credentials, optional HMAC V1/V2 signing, Persian translations and a logo.
- Order-bound payment attempts and stable idempotency keys; validation of authority, amount and transaction reference before payment completion.
- IranDargah-scoped concurrency protection, payment completion checks and owner-aware redirects. The three prepared advisory-lock queries are supplemented by one prepared, read-only lookup of the IranDargah settings row to detect stale cached credentials. Order persistence uses WooCommerce CRUD; cache invalidation is limited to the target order.
- Classic and Blocks checkout support, dedicated unit tests and documentation. No new dependencies, database tables or unrelated gateway fixes.
- Follow-up commits `5f44de31` and `f9de1dad` consolidate IranDargah-specific order/attempt/settings revalidation in the existing integration and add two focused tests for attempt replay and stored environment selection.

## Testing

- Successful historical sandbox payments in Classic and Blocks checkout with legacy order storage and HPOS; an additional successful Classic payment on the aligned revision `f87141f0`. Create/Verify correlation, payment reference, paid state and stock reduction were checked.
- Exercised failed, cancelled and timeout sandbox scenarios, same-key Create replay and paid-order guards. Separate local TCP timeout and 24 synthetic HMAC cases passed.
- Earlier formatting-only revision `b7d624ae`: PHPUnit passed on PHP 8.1.10 and 8.5.6 (225 tests, 829 assertions per runtime, including 46 IranDargah tests; no errors, failures or skips).
- Checked 22 PO/MO translation pairs, public payment payloads in both storage modes, and scoped credential checks in logs and captured browser traffic.
- Earlier formatting pass reduced introduced WPCS findings from 2,638 to 551, with no new rule types relative to the original candidate.

### Follow-up qualification (`f9de1dad`)

- PHP 8.1.10 and 8.5.6: all 60 tracked PHP files linted per runtime. PHPUnit 10.5.63 passed 246 tests / 884 assertions per runtime (492 / 1,768 combined), with no failures, errors or skips. This includes the original 225 tests, two new repository tests and 19 external guard tests per runtime. The external guard fixtures and temporary test-only shim for an unrelated missing IranKish WordPress function are not included in this PR.
- 202 offline regression model executions matched 3,636 previously qualified observed fields across the two runtimes.
- Local WordPress 7.1.3 / WooCommerce 11.2.1 / MySQL 8.0.30 integration qualification with mocked provider responses: 162 cases across legacy storage, HPOS cache off and HPOS cache on. All 147 mandatory cases passed; 15 known boundary observations matched previous qualification. Coverage includes normal and repeated payment, order/attempt/credential changes, lock loss, negative responses and 24 synthetic signed-response cases (HMAC V1/V2).
- Scoped WPCS comparison of the three follow-up files against `b7d624ae`: 48 introduced and 26 removed findings; none classified as security-related by the report. Remaining style findings are acknowledged, not claimed clean.

## Notes for review

Live signing was not tested because no signing-enabled sandbox credential was available. Sandbox Merchant GET returned a null reference despite successful Verify; the gateway stores the reference from Verify and does not rely on Merchant GET for payment completion.

The sandbox/browser payments above are historical evidence, not fresh payments on the follow-up revision. HAR checks cover captured data only; no production payment or full security certification is claimed.

The follow-up deliberately does not attempt generic WooCommerce atomicity: same-total item mutations and changes inside late payment-completion hooks remain known boundaries. Credential changes or uncertain/expired attempts may require merchant reconciliation; no automatic replacement idempotency key, refund or reconciliation is introduced. External persistent caches and database replicas were not qualified. Review of the shared gateway wrapper and advisory-lock/settings lookup implementation is welcome.
