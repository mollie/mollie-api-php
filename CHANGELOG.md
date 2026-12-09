# Changelog

Starting with v3, all notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased](https://github.com/mollie/mollie-api-php/compare/v3.17.0...HEAD)

### Added

- Opt-in Ed25519 request signing: `MollieApiClient::setRequestSigningKey()` adds the `X-Client-Signature` and `X-Client-Signed-At` headers to every request. Requires `ext-sodium`. See `docs/request-signing.md`.
- Disputes API (private beta): `$client->disputes`, `$client->paymentDisputes` and `$client->disputeDefenses` list and retrieve disputes, submit defenses and accept the loss, with matching request classes, `Dispute` and `DisputeDefense` resources and `DisputeStatus` / `DisputeDefenseStatus`. Embedded entities of `dispute.*` webhook events hydrate to `Dispute`.
- Files API (private beta): `$client->files` uploads dispute evidence as `multipart/form-data` and lists and retrieves files, with `UploadFileRequest`, `ListFilesRequest`, `GetFileRequest`, the `File` resource, `FileStatus` and the `FileUpload` value object. Embedded entities of `file.*` webhook events hydrate to `File`.
- Connect billing (beta): `$client->invoiceTemplates`, `$client->taxSchemes` and `$client->billingConfigurations` manage invoice templates, tax schemes and a client's billing configuration, with matching request classes and the `InvoiceTemplate`, `TaxScheme` and `BillingConfiguration` resources. `billingConfigurations->update()` sends only the keys you pass, and an explicit `null` detaches a tax scheme or invoice template; requests implementing the new `Mollie\Api\Contracts\PreservesNullPayloadValues` keep top-level `null` payload values.
- Accounts API: `$client->businessAccounts` creates, lists and retrieves business accounts and `$client->businessAccountTransactions` lists and retrieves their transactions, with matching request classes, the `BusinessAccount` and `BusinessAccountTransaction` resources and `BusinessAccountStatus`. Embedded entities of `business-account.created` webhook events hydrate to `BusinessAccount`.
- Transfers API and Verify Payee API (beta): `$client->businessAccountTransfers` creates and retrieves business account transfers and `$client->payeeVerifications` checks an IBAN against the beneficiary name, with matching request classes, the `BusinessAccountTransfer` and `BusinessAccountPayeeVerification` resources and `BusinessAccountTransferStatus`. Embedded entities of `business-account-transfer.*` webhook events hydrate to `BusinessAccountTransfer`.
- Draft Transfers API: `$client->businessAccountDraftTransfers` creates, lists, retrieves and cancels draft transfers, with matching request classes, the `BusinessAccountDraftTransfer` resource and `BusinessAccountDraftTransferStatus`. Embedded entities of `business-account-draft-transfer.*` webhook events hydrate to `BusinessAccountDraftTransfer`.
- Unmatched Credit Transfers API (private beta): `$client->unmatchedCreditTransfers` lists and retrieves unmatched credit transfers and matches them to payments or returns them, with matching request classes, the `UnmatchedCreditTransfer` and `UnmatchedCreditTransferAction` resources and `UnmatchedCreditTransferStatus`. Embedded entities of `unmatched-credit-transfer.*` webhook events hydrate to these resources.
- Reports API (private beta): `$client->reports` requests a report and retrieves it, with `CreateReportRequest`, `GetReportRequest`, the `Report` resource and `ReportStatus`. Creating a report returns no body (202 Accepted). Embedded entities of `report.*` webhook events hydrate to `Report`.
- `OnboardingEndpointCollection::submit()` and `SubmitOnboardingDataRequest` for `POST /onboarding/me`, which submits organization and profile data for onboarding.

### Changed

- **`asResource()` on some webhook events now returns a typed resource instead of `AnyResource`.** The embedded entities of `dispute.created`, `dispute.updated`, `dispute.resolved`, `file.accepted`, `file.rejected`, `file.failed`, `business-account.created`, `business-account-transfer.*`, `business-account-draft-transfer.*`, `unmatched-credit-transfer.*` (including the `match.*` and `return.*` action events) and `report.completed` / `report.failed` hydrate to `Dispute`, `File`, `BusinessAccount`, `BusinessAccountTransfer`, `BusinessAccountDraftTransfer`, `UnmatchedCreditTransfer`, `UnmatchedCreditTransferAction` and `Report`. `toArray()` still works on these resources and returns the same array as before, but it is deprecated. `instanceof AnyResource` checks no longer match for these events.

### Fixed

- `Payment::update()` now sends only the fields that changed since the payment was fetched, instead of resending unchanged values such as `method` and `locale`. Payments created by hand, without being fetched, still send every field. ([#959](https://github.com/mollie/mollie-api-php/issues/959))
- `Customer::update()`, `Subscription::update()` and `Profile::update()` now also send only the fields that changed since the resource was fetched. ([#959](https://github.com/mollie/mollie-api-php/issues/959))
- `Customer::update()` and `Subscription::update()` no longer throw a `TypeError` when the retrieved resource has metadata, and `Subscription::update()` no longer throws one for every retrieved subscription because of its `amount`.

### Deprecated

- `toArray()` on `Dispute`, `File`, `BusinessAccount`, `BusinessAccountTransfer`, `BusinessAccountDraftTransfer`, `UnmatchedCreditTransfer`, `UnmatchedCreditTransferAction` and `Report`. It only exists so webhook code written against `AnyResource` keeps working, and it is removed in the next major. Read the typed properties instead, or call `$event->entityData()` for the raw embedded array.

## [v3.17.0](https://github.com/mollie/mollie-api-php/compare/v3.16.1...v3.17.0) - 2026-11-23

Backports the Mollie API additions in [#951](https://github.com/mollie/mollie-api-php/pull/951).

### Added

- `PaymentRouteEndpointCollection::getFor()` / `getForId()` and `GetPaymentRouteRequest` for `GET /payments/{paymentId}/routes/{routeId}`.
- Webhook event classes and `WebhookEventType` constants for payment, refund, chargeback, capture, sales invoice e-invoice, business account, business account draft transfer, unmatched credit transfer action, and report events, plus event classes for the existing profile event constants.
- `SettlementStatus::PROCESSING` and `SettlementStatus::PROCESSING_AT_BANK`, with `Settlement::isProcessing()` and `isProcessingAtBank()`.
- The response-only sales invoice statuses (`issuing`, `pending-payment`, `overdue`, `payment-reversed`, `cancelled`, `expired`, `failed`) with matching `SalesInvoice::is*()` helpers, and `SalesInvoice::$eInvoiceStatus`.
- `PaymentMethod::BILLINK`, `BIZUM`, `MOBILEPAY`, `VIPPS` and `VOUCHER`, matching the v4 enum.

### Deprecated

- `settlementAmount` on `Payment`, `Refund`, `Chargeback` and `Capture`, and `Payment::getSettlementAmount()`. Mollie removes the field on 2027-01-01.

## [v3.16.1](https://github.com/mollie/mollie-api-php/compare/v3.16.0...v3.16.1) - 2026-11-22

### Security

- Restrict authenticated requests to trusted origins before attaching API keys or OAuth tokens. `MollieApiClient` trusts the configured API endpoint and `https://api.mollie.com`. Untrusted links throw `UntrustedUrlException`. This protects resource links and pagination, including resources hydrated from webhook snapshots. See [#955](https://github.com/mollie/mollie-api-php/pull/955).
- Match the URL scheme, host, effective port, and user info against the trusted origin. Strip URL fragments before passing URLs to cURL.
- Configure custom API hosts explicitly. Custom `Connector` implementations can implement `Mollie\Api\Contracts\DefinesTrustedOrigins` to declare trusted origins. Without that contract, only the origin of `resolveBaseUrl()` is trusted. Tests and fakes must use trusted URLs too.
- Webhook signature verification remains required. This guard is defense in depth, not a replacement for verifying webhook payloads.

## [v3.16.0](https://github.com/mollie/mollie-api-php/compare/v3.15.0...v3.16.0) - 2026-11-04

### Fixed

- Preserve voucher `category` and `categories` fields on `OrderLine`, including factory mapping and outgoing JSON for payments and payment links. Backport of [#947](https://github.com/mollie/mollie-api-php/pull/947), compatible with PHP 7.4.
- Correct Google Pay guidance on `PaymentMethod::GOOGLEPAY`: Create payment rejects `googlepay` as a `method` with HTTP 422. Use `PaymentMethod::CREDITCARD` for hosted checkout and direct integration; direct integration also requires `googlePayPaymentToken`. The `googlepay` wallet identifier remains available for the Methods API's `includeWallets` parameter. See [#930](https://github.com/mollie/mollie-api-php/issues/930).

## [v3.15.0](https://github.com/mollie/mollie-api-php/compare/v3.14.0...v3.15.0) - 2026-09-23

### Added

- `Response::header()` and `headers()` expose response headers; `Response::rateLimit()` parses Mollie's `RateLimit` and `RateLimit-Policy` metadata, including remaining requests, restore time, burst, quota, and window.
- `TooManyRequestsException::getRetryAfterSeconds()` reads integer or HTTP-date `Retry-After` values.
- Opt-in `ExponentialRetryStrategy` adds jitter and HTTP 429 handling with a configurable delay budget. `ConditionalRetryStrategyContract` lets custom strategies make exception-aware retry decisions.

### Compatibility

- The default `LinearRetryStrategy` and existing `RetryStrategyContract` remain unchanged. Existing custom strategies keep working, and PHP 7.4 remains supported.

## [v3.14.0](https://github.com/mollie/mollie-api-php/compare/v3.13.2...v3.14.0) - 2026-09-07

### What's Changed

* fix: support applicationFee on payment link creation by @Naoray in https://github.com/mollie/mollie-api-php/pull/895
* Update signature-verification.md by @fjbender in https://github.com/mollie/mollie-api-php/pull/902
* Do not drop request fields whose value is 0, "0" or 0.0 by @winklemad in https://github.com/mollie/mollie-api-php/pull/907
* fix: repair release changelog automation by @Naoray in https://github.com/mollie/mollie-api-php/pull/909
* Reconcile main with the published v3 releases by @Naoray in https://github.com/mollie/mollie-api-php/pull/912
* Add wero as supported payment method by @robindirksen1 in https://github.com/mollie/mollie-api-php/pull/924

### New Contributors

* @winklemad made their first contribution in https://github.com/mollie/mollie-api-php/pull/907
* @robindirksen1 made their first contribution in https://github.com/mollie/mollie-api-php/pull/924

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.13.0...v3.14.0

## [v3.13.2](https://github.com/mollie/mollie-api-php/compare/v3.13.1...v3.13.2) - 2026-08-24

### What's Changed

* Update signature-verification.md by @fjbender in https://github.com/mollie/mollie-api-php/pull/902
* Do not drop request fields whose value is 0, "0" or 0.0 by @winklemad in https://github.com/mollie/mollie-api-php/pull/907

### New Contributors

* @winklemad made their first contribution in https://github.com/mollie/mollie-api-php/pull/907

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.13.1...v3.13.2

## [v3.13.1](https://github.com/mollie/mollie-api-php/compare/v3.13.0...v3.13.1) - 2026-06-08

## What's Changed

* fix: support applicationFee on payment link creation by @Naoray in https://github.com/mollie/mollie-api-php/pull/895

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.13.0...v3.13.1

## [v3.13.0](https://github.com/mollie/mollie-api-php/compare/v3.12.0...v3.13.0) - 2026-06-01

## What's Changed

* feat: add terminal pairing code endpoints by @gabrielciobanu-mollie in https://github.com/mollie/mollie-api-php/pull/894
* feat: re-add payouts endpoints (restored after revert) by @Naoray in https://github.com/mollie/mollie-api-php/pull/893

## New Contributors

* @gabrielciobanu-mollie made their first contribution in https://github.com/mollie/mollie-api-php/pull/894

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.12.0...v3.13.0

## [v3.12.0](https://github.com/mollie/mollie-api-php/compare/v3.11.0...v3.12.0) - 2026-05-19

## What's Changed

* fix: add scopes query parameter to list customer mandates by @Naoray in https://github.com/mollie/mollie-api-php/pull/887
* feat: add Google Pay direct integration support by @Naoray in https://github.com/mollie/mollie-api-php/pull/888
* fix: pass settlement pagination filters by @Naoray in https://github.com/mollie/mollie-api-php/pull/889

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.11.0...v3.12.0

## [v3.11.0](https://github.com/mollie/mollie-api-php/compare/v3.10.0...v3.11.0) - 2026-05-06

### Added

- `Mollie\Api\Contracts\ResourceOrigin` marker interface describing where
  a hydrated resource came from. `Http\Response` now implements it.
- `BaseResource::getOrigin()` / `setOrigin()` accessors on every hydrated
  resource and collection. HTTP-hydrated resources set origin to the
  `Response` automatically; no migration needed for existing user code.
- `Mollie\Api\Webhooks\WebhookSnapshotOrigin` exposes the event id,
  signature, and received-at timestamp of the webhook that produced a
  hydrated resource. Accessible via `$resource->getOrigin()`.
- `Mollie\Api\Webhooks\SnapshotHydrator` feeds a webhook snapshot through
  the main `ResourceHydrator` after a one-line `json_decode(json_encode())`
  normalization so nested values arrive as stdClass (matching the HTTP
  path byte-for-byte).
- `BaseEvent::asResource(Connector)` hydrates the embedded entity into a
  fully-typed SDK resource and automatically threads the rich origin
  (event id, signature, received-at).
- `WebhookEventMapper::processPayload()` gains an optional `?string $signature` parameter that is threaded through to the resulting event
  and carried onto hydrated resources via `WebhookSnapshotOrigin`.
- `ResourceCollection::withOrigin()` factory as the origin-aware sibling
  of `withResponse()`.

### Changed

- **BC-implied:** `IsResponseAware::getResponse()` return type narrowed
  from `Response` to `?Response`. HTTP-hydrated resources continue to
  return a non-null `Response`, matching pre-refactor behavior.
  Webhook-hydrated resources return `null`. User code that chains
  `$resource->getResponse()->successful()` or similar without a null
  check will NPE on webhook-origin resources — audit your webhook
  handlers before upgrading. HTTP-only consumers see no change.
- **BC-implied:** `HasResponse::getPendingRequest()` return type
  narrowed from `PendingRequest` to `?PendingRequest`. Same rationale.
- `WebhookEntity::asResource()` gains an optional
  `?WebhookSnapshotOrigin` second parameter. Callers using the
  single-arg form (`$event->entity()->asResource($mollie)`) continue to
  work and receive a fallback origin with null signature. Mapper-driven
  flow (`$event->asResource($mollie)`) passes the rich origin
  automatically.
- Hydrating a webhook payload no longer requires a valid API key on the
  connector. Signed snapshots are self-sufficient, so a signing-secret-only
  webhook worker can read the snapshot without any key. **Follow-up calls**
  (`$payment->refunds()`, `$subscription->payments()`, etc.) still
  require an authenticator — they fire real HTTP requests.
- Follow-up methods on hydrated resources (`Payment::refunds/captures/chargebacks`,
  `Profile::chargebacks/methods/payments/refunds`, `Subscription::payments`)
  now fall back to their endpoint collection when the embedded webhook
  snapshot does not carry the corresponding `_links.{name}.href`.
  Previously these methods returned an empty collection in that case,
  which was a silent behavioural difference between HTTP-origin and
  webhook-origin resources. With this change the SDK routes through
  the connector using the resource's id (same pattern
  `PaymentLink::payments()` already used), so you get a live child
  collection on both origins. Relative `_links.{name}.href` values in
  webhook payloads are resolved against the client's base URL via
  `Url::join`, no special handling required on the caller's side.

### For contributors

- `WebhookEventMapper::createWebhookEntityFromPayload()` switched from
  `array_pop($_embedded)` to key-agnostic iteration that picks the first
  candidate carrying `id` and `resource` fields. Mollie keys the
  embedded entity under `_embedded.entity`; the new iteration resolves
  that correctly and is resilient to any future schema tweak (additional
  `_embedded` sub-blocks, renamed key) without silently breaking webhook
  handling.

### Removed

- `WebhookEntity::buildSyntheticResponse()` and its dependencies on
  `PendingRequest`, `DynamicGetRequest`, `Nyholm\Psr7\Request`, and
  `Nyholm\Psr7\Response`. Webhook hydration goes through
  `SnapshotHydrator`.
- `protected Response $response` property on the `HasResponse` trait.
  Storage is now `?ResourceOrigin $origin`; the `getResponse()` accessor
  narrows back to `?Response` for callers. Third-party subclasses that
  read `$this->response` directly must migrate to `$this->getResponse()`
  or `$this->getOrigin()`.

### Fixed

- `docs/webhooks.md` previously stated that `$event->entity()` returns
  null for simple payloads. It actually throws. Updated to correctly
  describe reading the nullable `$event->entity` property or fetching
  the resource via `$event->entityId`.

## What's Changed

* refactor(webhooks): decouple hydrated resources from the HTTP domain by @Naoray in https://github.com/mollie/mollie-api-php/pull/880
* fix(webhooks): hydrate entity locally from signed snapshot by @Naoray in https://github.com/mollie/mollie-api-php/pull/879
* fix: change customer email property type to a nullable string by @edwinvdpol in https://github.com/mollie/mollie-api-php/pull/882
* fix: make all UpdateSalesInvoiceRequest params optional by @Naoray in https://github.com/mollie/mollie-api-php/pull/885
* fix: make all UpdateSalesInvoiceRequest params optional by @fjbender in https://github.com/mollie/mollie-api-php/pull/884

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.10.0...v3.11.0

## [v3.10.0](https://github.com/mollie/mollie-api-php/compare/v3.9.0...v3.10.0) - 2026-04-15

## What's Changed

* Update documentation link for methods API by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/866
* docs: add full OAuth permission scopes list and link to official reference by @Naoray in https://github.com/mollie/mollie-api-php/pull/867
* docs: fix documentation reference url by @dionnijssen in https://github.com/mollie/mollie-api-php/pull/871
* Fix: Add missing `googlepay` type to wallet constants by @NormanAlbert91 in https://github.com/mollie/mollie-api-php/pull/869
* feat: Add BACS mandate method for UK direct debit support by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/870
* Fix PHPStan CI: replace ramsey/composer-install with plain composer install by @Naoray in https://github.com/mollie/mollie-api-php/pull/873
* Fix PHP 8+ deprecation warning in CreatePaymentRefundRequest by @Naoray in https://github.com/mollie/mollie-api-php/pull/872
* Fix onFatal callback bug + strict comparison consistency by @Naoray in https://github.com/mollie/mollie-api-php/pull/874
* feat: add lines, addresses and minimumAmount to Payment Links API by @Naoray in https://github.com/mollie/mollie-api-php/pull/877
* feat(sessions): align session endpoint with API specification by @Naoray in https://github.com/mollie/mollie-api-php/pull/858

## New Contributors

* @dionnijssen made their first contribution in https://github.com/mollie/mollie-api-php/pull/871

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.9.0...v3.10.0

## [v3.9.0](https://github.com/mollie/mollie-api-php/compare/v3.8.0...v3.9.0) - 2026-02-09

## What's Changed

* Fix: Don't call deprecated `setAccessible()` by @derrabus in https://github.com/mollie/mollie-api-php/pull/852
* Fix documented `Capability::$requirements` structure by @derrabus in https://github.com/mollie/mollie-api-php/pull/853
* feat(auth): add setToken helper for api keys by @Naoray in https://github.com/mollie/mollie-api-php/pull/859
* Chore/enhance sdk with docs and convenience methods by @Naoray in https://github.com/mollie/mollie-api-php/pull/855
* Fix/wrong payment details attribute by @Naoray in https://github.com/mollie/mollie-api-php/pull/854
* Remove incorrect null return type from ClientLink::getRedirectUrl() by @Naoray in https://github.com/mollie/mollie-api-php/pull/865
* Remove incorrect null return type from ClientLink::getRedirectUrl()   by @NormanAlbert91 in https://github.com/mollie/mollie-api-php/pull/862

## New Contributors

* @derrabus made their first contribution in https://github.com/mollie/mollie-api-php/pull/852
* @NormanAlbert91 made their first contribution in https://github.com/mollie/mollie-api-php/pull/862

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.8.0...v3.9.0

## [v3.8.0](https://github.com/mollie/mollie-api-php/compare/v3.7.0...v3.8.0) - 2026-01-06

### What's Changed

* feat: add metadata to connect balance transfer by @Naoray in https://github.com/mollie/mollie-api-php/pull/848
* Fix cURL deprecation notice for PHP 8.5 and higher by @RobinvanderVliet in https://github.com/mollie/mollie-api-php/pull/847
* fix: make TransferParty data accessible for debugging by @Naoray in https://github.com/mollie/mollie-api-php/pull/849
* Sandervanhooft fix/inclusion qr mismatch by @Naoray in https://github.com/mollie/mollie-api-php/pull/851

### New Contributors

* @RobinvanderVliet made their first contribution in https://github.com/mollie/mollie-api-php/pull/847

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.7.0...v3.8.0

## [v3.7.0](https://github.com/mollie/mollie-api-php/compare/v3.6.0...v3.7.0) - 2025-12-01

### What's Changed

* Add GOOGLEPAY and SWISH payment methods  by @samdejongobc in https://github.com/mollie/mollie-api-php/pull/844
* Add fromArray to Money by @Naoray in https://github.com/mollie/mollie-api-php/pull/846

### New Contributors

* @samdejongobc made their first contribution in https://github.com/mollie/mollie-api-php/pull/844

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.6.0...v3.7.0

## [v3.6.0](https://github.com/mollie/mollie-api-php/compare/v3.5.0...v3.6.0) - 2025-11-05

### What's Changed

* Feat/add balance transfer webhook events by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/842
* Fixed webhook docs typo and explained next-gen webhook focus by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/841

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.5.0...v3.6.0

## [v3.5.0](https://github.com/mollie/mollie-api-php/compare/v3.4.0...v3.5.0) - 2025-10-28

### Added

* Feat/add retry logic by @Naoray in https://github.com/mollie/mollie-api-php/pull/826
* Feat/add fake retain requests option by @Naoray in https://github.com/mollie/mollie-api-php/pull/830
* feat: add isEInvoice param and add support for testmode in all sales-… by @Naoray in https://github.com/mollie/mollie-api-php/pull/832
* feat: add customerId and mandateId to create sales invoice request by @Naoray in https://github.com/mollie/mollie-api-php/pull/834
* Feat/add balance transfer endpoint by @Naoray in https://github.com/mollie/mollie-api-php/pull/831
* Feat/add webhook mapping and events by @Naoray in https://github.com/mollie/mollie-api-php/pull/829
  - global Config that serves as a lookup map to easily map resources to their respective collection keys
  - `MockEvent` to easily test event handling
  - `Str` utility class
  - `classBasename` to `Utility`
  - `WebhookEntity` to serve as Container for Resource data received through webhooks (-> can be transformed into BaseResource)
  - Webhook Events that are instanced via the `WebhookEventMapper`
  

### Changed

- Feat/make sequence mock responses consume callables by @Naoray in https://github.com/mollie/mollie-api-php/pull/833

### Fixed

* Change include to embed just like in GetPaginatedChargebacksRequest.php #837 by @Naoray in https://github.com/mollie/mollie-api-php/pull/838
* Allow description on CreatePaymentRefundRequest to be empty by @Naoray in https://github.com/mollie/mollie-api-php/pull/839

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.4.0...v3.5.0

## [v3.4.0](https://github.com/mollie/mollie-api-php/compare/v3.3.3...v3.4.0) - 2025-08-13

### What's Changed

* Feat/add new payment route endpoints by @Naoray in https://github.com/mollie/mollie-api-php/pull/825

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.3.3...v3.4.0

## [v3.3.3](https://github.com/mollie/mollie-api-php/compare/v3.3.2...v3.3.3) - 2025-08-12

## What's Changed

* Fix/823 inconsistencies on payment link request by @Naoray in https://github.com/mollie/mollie-api-php/pull/824

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.3.2...v3.3.3

## [v3.3.2](https://github.com/mollie/mollie-api-php/compare/v3.3.1...v3.3.2) - 2025-07-25

## What's Changed

* Fix/819 signature date invalid by @Naoray in https://github.com/mollie/mollie-api-php/pull/820

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.3.1...v3.3.2

## [v3.3.1](https://github.com/mollie/mollie-api-php/compare/v3.3.0...v3.3.1) - 2025-07-25

### What's Changed

* fix: signature validator handling null signatures by @Naoray in https://github.com/mollie/mollie-api-php/pull/822

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.3.0...v3.3.1

## [v3.3.0](https://github.com/mollie/mollie-api-php/compare/v3.2.0...v3.3.0) - 2025-07-25

## What's Changed

* Feat/expose webhook signature header by @Naoray in https://github.com/mollie/mollie-api-php/pull/821
* Feat/expose webhook signature creation by @Naoray

## [v3.2.0](https://github.com/mollie/mollie-api-php/compare/v3.1.5...v3.2.0) - 2025-07-23

### What's Changed

* Feat/add create webhook endpoint by @Naoray in https://github.com/mollie/mollie-api-php/pull/812
* Feat/webhook signature verification by @Naoray in https://github.com/mollie/mollie-api-php/pull/813

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.1.5...v3.2.0

## [v3.1.5](https://github.com/mollie/mollie-api-php/compare/v3.1.4...v3.1.5) - 2025-07-10

### What's Changed

* Fix: allow array of payment methods when creating a payment by @jockri in https://github.com/mollie/mollie-api-php/pull/811
* Sandervanhooft fix/recipe classes by @Naoray in https://github.com/mollie/mollie-api-php/pull/815
* Fix class references on recipes by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/814
* Fix payment links expiresAt by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/817
* Change "include" into "embed" on GetPaginatedChargebacksRequest by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/818

### New Contributors

* @jockri made their first contribution in https://github.com/mollie/mollie-api-php/pull/811

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.1.4...v3.1.5

## [v3.1.4](https://github.com/mollie/mollie-api-php/compare/v3.1.3...v3.1.4) - 2025-06-11

## What's Changed

* Fix 400 Bad Request on DELETE when store array is empty by @cswiers in https://github.com/mollie/mollie-api-php/pull/810

## New Contributors

* @cswiers made their first contribution in https://github.com/mollie/mollie-api-php/pull/810

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.1.3...v3.1.4

## [v3.1.3](https://github.com/mollie/mollie-api-php/compare/v3.1.2...v3.1.3) - 2025-06-11

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.1.3...v3.1.3

## [v3.1.2](https://github.com/mollie/mollie-api-php/compare/v3.1.1...v3.1.2) - 2025-06-10

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.1.1...v3.1.2

## [v3.1.1](https://github.com/mollie/mollie-api-php/compare/v3.1.0...v3.1.1) - 2025-06-10

## What's Changed

* Fix/include resources by @Naoray in https://github.com/mollie/mollie-api-php/pull/808

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.1.0...v3.1.1

## [v3.1.0](https://github.com/mollie/mollie-api-php/compare/v3.0.6...v3.1.0) - 2025-06-05

### What's Changed

* Main by @Naoray in https://github.com/mollie/mollie-api-php/pull/804
* feat: add status reason to payment resource by @Naoray in https://github.com/mollie/mollie-api-php/pull/806

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.0.6...v3.1.0

## [v3.0.6](https://github.com/mollie/mollie-api-php/compare/v1.0.0-test...v3.0.6) - 2025-06-02

### What's Changed

* Amend capturable recipe by @fjbender in https://github.com/mollie/mollie-api-php/pull/796
* fix: exchange wrong request name by @Naoray in https://github.com/mollie/mollie-api-php/pull/797
* Removes nullability from delete() method, as it cannot return null by @Sjustein in https://github.com/mollie/mollie-api-php/pull/802
* fix: use payload instead of query params for testmode by @Naoray in https://github.com/mollie/mollie-api-php/pull/803

### New Contributors

* @Sjustein made their first contribution in https://github.com/mollie/mollie-api-php/pull/802

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.0.5...v3.0.6

## [v1.0.0-test](https://github.com/mollie/mollie-api-php/compare/v3.0.5...v1.0.0-test) - 2025-06-02

### What's Changed

* Amend capturable recipe by @fjbender in https://github.com/mollie/mollie-api-php/pull/796
* fix: exchange wrong request name by @Naoray in https://github.com/mollie/mollie-api-php/pull/797
* Removes nullability from delete() method, as it cannot return null by @Sjustein in https://github.com/mollie/mollie-api-php/pull/802
* fix: use payload instead of query params for testmode by @Naoray in https://github.com/mollie/mollie-api-php/pull/803

### New Contributors

* @Sjustein made their first contribution in https://github.com/mollie/mollie-api-php/pull/802

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.0.5...v1.0.0-test

## [v3.0.5](https://github.com/mollie/mollie-api-php/compare/v3.0.4...v3.0.5) - 2025-04-27

### What's Changed

* Fix/791 data types may mess up property order by @Naoray in https://github.com/mollie/mollie-api-php/pull/794

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.0.4...v3.0.5

## [v3.0.4](https://github.com/mollie/mollie-api-php/compare/v3.0.3...v3.0.4) - 2025-04-25

### What's Changed

* Chore/allow psr message v1 by @Naoray in https://github.com/mollie/mollie-api-php/pull/793
* Fix/789 remove overhault to resource calls by @Naoray in https://github.com/mollie/mollie-api-php/pull/792

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.0.3...v3.0.4

## [v3.0.3](https://github.com/mollie/mollie-api-php/compare/v3.0.2...v3.0.3) - 2025-04-23

### What's Changed

* Fixed docs links by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/787
* Feat/small improvements by @Naoray in https://github.com/mollie/mollie-api-php/pull/788
  * make `MockResponse` serializable
  * add changed `$metadata` handling to upgrade guide
  

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.0.2...v3.0.3

## [v3.0.2](https://github.com/mollie/mollie-api-php/compare/v3.0.0...v3.0.2) - 2025-04-17

### What's Changed

* handle nullable 422 exception field by @sandervanhooft in https://github.com/mollie/mollie-api-php/pull/786

**Full Changelog**: https://github.com/mollie/mollie-api-php/compare/v3.0.1...v3.0.2
