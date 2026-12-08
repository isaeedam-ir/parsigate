# PG07 IranDargah — durable qualification checkpoint
Date: 2026-12-08. Status: HOLD_PR_UPDATE / OFFLINE_R1_PASS / REAL_WOO_PENDING.

This public, sanitized evidence ledger is on a documentation-only fork branch. Never merge/cherry-pick its documentation commit into PR #30. It is not a release branch, an independent CI attestation, a production approval, or a full backup of private reports. Exact original reports and kits must be retained locally. No credentials, raw HAR, customer data, private paths, or raw diagnostic output are included.

## Continuation and scope rules
- Work only in isaeedam-ir/parsigate; wordpress-parsi/parsigate upstream remains read-only. Recheck live refs and actual PR state before every new stage. Preserve old checkpoints; no force pushes, blind rebase, duplicate PR or merge. Explicit owner approval required before updating the branch connected to PR #30.
- Use this ledger and exact archived reports, not memory alone. Append dated, source-bound evidence on this documentation branch when new verified results arrive. Mark stopped/failed/not-run/reused/fresh separately. Keep passing evidence; repeat only when inputs or the relevant execution path change.
- Continue with consolidated, guarded Windows PowerShell 5.1 stages. Verify archive hashes, manifests, exact source and runtime identities. Preserve existing lab orders and historical evidence, use isolated synthetic fixtures, no real payments or production credentials. Avoid unnecessary dependencies and unrelated gateway edits. Keep maintainer-friendly scope and repository style.
- For future source changes use a separate experimental code branch (not this evidence branch). Never include the private test harness or reports in the production PR.

## Git identity (live checked 2026-12-08)
- PR: https://github.com/wordpress-parsi/parsigate/pull/30 — open, mergeable, not merged, two commits, no comments in returned discussion. No new PR update or upstream write.
- Upstream main / PR base: e435ff1aad022d6ec02d52c594b455d8bdf3a3af.
- PR head branch wip/pg07-irandargah-r16-final: b7d624ae4dda8216c630f5a38547a4f7419a2ffa, tree c42aba95df7e20ed63b442487cc6b0b3cd58887f.
- Directly payment-tested aligned parent: f87141f0425d5ce263f9c40a7063eb3c3d77a364. R16 formatting-only successor with historical token-equivalence and regression evidence.
- Experimental branch wip/pg07-irandargah-postpr-r1: 3165b285d8f250e28bc9a5f8fbd96b1fdd2504c4, tree fe3a37dacd56c79ef6be5d81707feaa6c8230b44. Both complete trees have 107 blobs; only inc/WC_Gateway.php differs (106 unchanged). Old blob 328a750e60ab44e73868d4ea97135a891b021af5, new ea8116a16674e06da46c017e7a05db0335983579. Historical compare +134/-19, one commit. R1.1 and R1.2 changed test tooling only; no new plugin source.

## Evidence identity (SHA-256)
| Artifact | SHA-256 | Verified manifest entries |
|---|---|---:|
| ParsiGate-PG07-PostPR-R1-Guarded-Qualification.zip | ad8bd2fcbebe58eef48a677dff5624b60d534e84f3ba61110599c9ce405a3a31 | 11 |
| ParsiGate-PG07-PostPR-R1.1-Plan-Recovery.zip | abf145ef03ce51723ebcb60ec075a75e49dcaa5c0278d89ca0d643896de903f2 | 14 |
| ParsiGate-PG07-PostPR-R1.2-Resume-Qualification.zip | ea9c2b7e0cd4a6384d38613dd5cadbde9baf87108b028b6b87f2564bee3b8ea7 | 18 |
| PG07-PostPR-R1-20261208-120037-331-bb250817-SHAREABLE.zip | 1f3eff6feedfe92a1949282da57932a560e9085c0892e3ebeddf54ba8c1532de | 1 |
| PG07-PostPR-R11-20261208-120805-513-80ef38c8-SHAREABLE.zip | ccffea8e72ee4bb253ca3f988d0c59feeb431c98b8affddcb1d5452a6c44189f | 1 |
| PG07-PostPR-R12-20261208-121633-367-1aff470f-SHAREABLE.zip | 2803f6719fc9592a8950fad4b679da9728b765d8c86b010768698c970c30d99b | 1 |
| PG07-R16-Final-20261207-201416-341-a3e629f7-SHAREABLE(1).zip | c77054002b7a00bbe659988a6191fc9dce866bc92b7d4fe852fb6aa9dccc3fb7 | 3 |

All seven ZIP CRC checks and all 49 top-level manifest records independently verified. R12 report JSON 673839 bytes, SHA-256 12a590bb7236fd22870df3cfb83f79c5e468278a359e3d6afc51422517dec18e. R11 report JSON 298651 bytes, SHA-256 bc64433b9fbef72bd47f25861b763d63714062e17aaf6ecd2eaa4d853ddca58e. R11 ZIP embedded in R12 kit is byte-identical to original. Original local transcript and ZIP remain the authority for actual execution.

## Windows qualification progression
- R1: STOPPED / model-matrix / PG30_MODEL_PLAN / exit 1. Exact source preflight passed. No model or PHPUnit run. Suspected PS5.1 JSON array enumeration issue; R1.1 object-envelope plan validation bypasses ambiguity without weakening count checks.
- R1.1: exact 79-case plan accepted, 158 PHP 8.1.10 rows and one PHP 8.5.6 row passed; stopped at PHP 8.5.6 candidate success-owner / PG30_NATIVE_FAILURE. No PHPUnit. 
- R1.2: PASS_OFFLINE_R1_REAL_WOO_REVIEW_PENDING, exit 2 intentional. Actual PHP 8.5 probe reproduced ReflectionProperty::setAccessible deprecation: old exit 0 / 226 stderr bytes, fixed exit 0 / zero stderr bytes. The old stop did not preserve its own stderr, so the exact historical failure remains strongly corroborated rather than byte-proven.
- Independently matched every row by runtime/mode/case/revision against exact model-plan; 316 unique rows, 4512 type-sensitive expected-field matches, no mismatch. 159 rows reused exactly (excluding provenance), 2270 values; 157 fresh rows, 2242 values. PHP 8.1.10: 158 reused, zero fresh. PHP 8.5.6: one reused, 157 fresh. 79 scenarios (39 Legacy models, 40 HPOS-cache models), two revisions, two runtimes. Model PASS means expected behavior reproduced, not a passing payment for every baseline case.
- Fresh PHPUnit: each runtime 225 tests / 829 assertions, 46 IranDargah cases, zero failure/error/skip/stderr, exit 0; 225 unique test names identical between runtimes. Total 450 executions / 1658 assertions / 92 IranDargah executions. Matches historical R16 counts. Temporary test-only IranKish missing WP function shim retained outside production source. No raw JUnit in shareable R12; summarized names/counts checked, not independently re-executed by reviewer.
- Runner reached final source_post PASS. Reviewed runner requires exact 107 blobs each tree pre/post, 1688 vendor files and pinned digest b49755052c1cc8d0febcadff037c8f62135c7c1f0284e72977deb2cb426c4d6b, 26 locked packages / PHPUnit 10.5.63, candidate lint on both runtimes and vendor postcheck. These gates are supported by completed runner and code; individual vendor inventory and lint output not in shareable archive. Not independently rehashed from actual Windows filesystem.
- R12 reported zero provider requests, DB mutations, and GitHub writes by runner. Actual WooCommerce and production remain NOT_RUN/NOT_APPROVED. Model uses synthetic WC_Order, HTTP, hooks and cache; not a real database or independent writer test.

## WPCS and maintenance
R12 scoped to inc/WC_Gateway.php (PHPCS 3.13.6 WordPress standard): R16 1509 errors + 75 warnings; R1 1652 errors + 95 warnings. 163 introduced (143 errors +20 warnings), zero removed, 10 rule types, zero classified security-related findings. REVIEW_ADDED_FINDINGS, not clean. Differential digest 70b3c2e7366bd71893d1fe10077370ccd9743f1256aa56bacd9f50c3765c32ae. Raw differential not in uploaded shareable ZIP. 
R16 historical full-tree comparison upstream->R16: 551 introduced, 33 removed; 144 introduced in WC_Gateway.php. One R12 rule type not present in R16 full-tree introduced rule set: WordPress.Arrays.MultipleStatementAlignment.DoubleArrowNotAligned (12). Do not combine 551 and 163 as a newly measured full-tree comparison. Review added-line scope, prefer small repository-native formatting-only changes, avoid broad autofix; repeat only applicable gates after changed bytes.
Maintainer's earlier feedback on unnecessary complexity and duplicate-request UX: https://github.com/wordpress-parsi/parsigate/pull/14#issuecomment-6811139902.

## Historical evidence boundaries (pre-R1)
Five real Sandbox successful payments on historical/aligned revisions, across Classic/Blocks and Legacy/HPOS; R15.1 aligned order was the directly payment-tested parent of R16. Not five real payments on R16 or R1. Earlier actual R16 regression 450/1658, 22 translation pairs, captured HAR review limited to exported data; live signing not run (no signing-enabled key); Merchant GET explicit null reference despite successful Verify; production not approved. Historical evidence preserved, not repeated. R1 changes shared wrapper executable behavior, so previous browser results cannot certify new flow.

## Remaining gates / next work
- First perform targeted real WooCommerce isolated lab verification on exact R1, using mocked provider responses with explicit no-network guard. Legacy, HPOS cache off/on (verify actual mode/cache implementation, do not infer); compare actual normal Create/Verify/Replay and deliberately controlled independent-order updates. Verify authoritative saved state, reference, stock, hooks and no misleading success. No repeat historical payments or edits to previous orders.
- Validate R1's cache invalidation, persistence and public callback behavior, including genuine WC getters, order object dirty-state behavior and non-IranDargah parity. Verify fresh reads after independent writes, scope of cache eviction, and whether hooks change state between guard and completion; not an atomic guarantee. Verify settings/price conversion behavior and completion override. If a concrete defect appears, preserve it before any correction.
- Keep existing unresolved-attempt fail-closed policy until provider semantics justify safe retry; do not blindly reset keys or automatically mark cancelled orders paid. Credential rotation, late callback reconciliation and busy UX remain open review points. Successful remote Verify followed by local stop does not prove a refund or provider rollback.
- Review WPCS, exact Diff and minimal durable integration tests before owner review. No claims of all-gateway end-to-end testing, real WAN faults, or full production/security qualification.
- Never send experimental commit to PR #30 until the owner explicitly approves after real Woo evidence and scope review. Current decision HOLD_PR_UPDATE.


## 2026-12-08 — Post-PR R2 qualification kit prepared (not executed on real lab)
- Archive: ParsiGate-PG07-PostPR-R2-Real-Woo-Qualification.zip, SHA-256 d552eaccee388a32990f67d10db3b371371b2e52eb926964cf12673ddc4450b7, 77,102 bytes, 24 members, 23 manifest entries verified; ZIP CRC verified.
- Author-side PHP 8.4.24: 12/12 PHP lint, 19/19 harness self-tests (including negative controls, independent connection requirement, native child JSON/stderr/timeout and copy integrity). Re-extracted kit self-test and historical check passed. Embedded exact R12 evidence validated: 316 rows, 4512 values, 159 reused / 157 fresh, 450 PHPUnit / 1658 assertions; none of those historical tests are rerun.
- Real WordPress/WooCommerce/MySQL and Windows PowerShell 5.1 execution: NOT_RUN. R2 plans 34 named scenarios across six isolated labs (R16/R1 x Legacy/HPOS cache off/HPOS cache on), 204 planned slots, not executed results. New random schemas and restricted accounts only, no historical DB connection by design, no real provider requests or production credentials. Actual Woo CRUD, callback handler, stock/reference/hooks, mock HTTP transport and independent PHP/DB writer/observer/lock contender are planned. Browser/Blocks HTTP end-to-end, external persistent cache and atomicity are not certified.
- Two explicit residual boundaries (same-total item edits; late Woo pre-payment-complete hook) are review-only. Credential drift from independent writer is tested rather than assumed. A mock remote success followed by local stop does not establish provider rollback or refund.
- Static diff on exact wrapper blobs: 817 -> 932 lines, +134/-19, 14 hunks, four additional function tokens, +26 heuristic decision tokens, no new SQL literal match. Prior scoped WPCS +163 (143 errors/20 warnings), zero removed; fresh WPCS NOT_RUN. Kit reuses raw differential only on pinned hash, otherwise runs scoped scan, no autofix. 
- Runner provides sanitized per-case receipts, summary and manifest archive; no auto-resume across independent runs; preserve stopped evidence instead of blind rerun. R2 completion is review-required (exit 2), findings/blockers (exit 3), or stopped (exit 1).
- No plugin source edits in R2; original PR, candidate and upstream unchanged. No raw test artifacts or private configuration published. Next: owner executes kit; validate returned exact report against R12 and this checkpoint, then address verified defects on experimental branch only. HOLD_PR_UPDATE remains mandatory.
