# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.32.0] - 2026-12-01

### Added

- **Accounts**: `listAccountsAnalyticsOverview` accepts optional `logins` and sends them as repeated `logins[]` query parameters (`logins[]=10100278&logins[]=1988898`).

## [3.31.0] - 2026-12-01

### Added

- **Accounts**: `listAccountsAnalyticsOverview` — `GET /accounts/analytics/overview` with `broker_id`, optional `limit` and `cursor`. Map success `data` with `AccountsAnalyticsOverviewPageResponseItem` and `AccountAnalyticsOverviewRowItem` (`current_balance`, `current_equity`, `current_credit`, `margin`, `free_margin`, `pnl`, `realized_profit`).

## [3.29.0] - 2026-11-27

### Added

- **Accounts**: `listAccountClosedTrades` — paginated `GET /accounts/{account_id}/trades/closed` endpoint with typed `ClosedTradesPageResponseItem` and `ClosedTradeRowItem` responses.

## [3.28.0] - 2026-11-24

### Added

- **`accept_unexplained_balance`** on `MigrateAccountsCommand` (default `false`). Maps to Risk `POST /accounts/migrate` so clients can migrate when deal history does not reconcile to the live balance (warning instead of refuse).

## [3.27.0] - 2026-10-13

### Added

- **`close_position_comment`** on `CreateRuleCommand`, `UpdateRuleCommand` and `RuleResponseItem` (Risk API rule-level close comment, max 256 chars; applied to `close_all_positions` steps as the broker close-order comment). Omitted from payloads when null.

## [3.26.0] - 2026-10-12

### Added

- **Analytics live credit**: `AnalyticsOverviewLiveItem::$credit` is now a nullable float, preserved when hydrating both overview and dashboard responses. Missing or null credit remains null for compatibility with older Risk API responses; zero remains `0.0`.

## [3.25.1] - 2026-10-03

### Fixed

- **`migrateAccounts` response hydration**: `MigrateAccountsResponseItem::$created` / `$failed` and `MigrateAccountCreatedResponseItem::$metric_phases` used `@var list<Foo>`, which `WireHydrator` does not parse, so items stayed plain arrays (consumers failed with `Attempt to read property "login" on array`). Docblocks now use `@var Foo[]`.

## [3.25.0] - 2026-10-03

### Changed

- **Canonical metric names** (Risk API dropped the legacy aliases). Properties renamed to match the wire:
  - `AccountResponseItem`: `current_win_streak` → `win_streak_current`, `current_loss_streak` → `loss_streak_current`, `max_win_streak` → `win_streak_max`, `max_loss_streak` → `loss_streak_max`, `max_drawdown_abs` → `max_drawdown_absolute`, `max_drawdown_pct` → `max_drawdown_total_pct`.
  - `AnalyticsOverviewRiskItem`: `max_drawdown_abs` → `max_drawdown_absolute`, `max_drawdown_pct` → `max_drawdown_total_pct`.
  - `AnalyticsOverviewStreaksItem`: `current_win_streak` → `win_streak_current`, `current_loss_streak` → `loss_streak_current`, `max_win_streak` → `win_streak_max`, `max_loss_streak` → `loss_streak_max`.
- `openapi.json` and hydration smoke tests updated accordingly.

### Fixed

- Hydrating the analytics overview / dashboard against the current Risk API no longer throws `Missing wire key for required property AnalyticsOverviewRiskItem::$max_drawdown_abs`.

## [3.23.0] - 2026-08-31

### Added

- **Metric phases**: `PatchPhaseRuleMembershipCommand` — body for `PATCH /accounts/{account_id}/metric-phases/{phase_id}/rules/{rule_id}/membership` (`reset_streak_on_match`, `unassign_on_match`, `reset_cron_expression`).
- **Metric phases**: `MetricPhasesService::patchPhaseRuleMembership()` — update per-phase rule membership automation flags.

## [3.22.0] - 2026-08-25

### Added

- **`RuleActionInputItem::disableTradingUntilCron(string $resumeCron)`** — serialize `disable_trading` with Risk API `resume_cron` (five-field UTC cron for when trading resumes).
- **`RuleActionInputItem::$resume_cron`** — optional alongside existing `duration_ms`; `toArray()` requires at least one of the two for `disable_trading`.

### Changed

- **`RuleResponseItem::$actions`** PHPDoc — documents `resume_cron` returned by list/get rule responses.

## [3.21.0] - 2026-08-15

### Added

- **Accounts**: `getAnalyticsDailyDayTrades` — `GET /accounts/{account_id}/analytics/daily/{date_utc}/trades` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`).
- **Analytics DTOs**: `AnalyticsDailyDayTradesResponseItem`, `AnalyticsDailyTradeRowItem`.

## [3.20.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsDurationScatter` — `GET /accounts/{account_id}/analytics/duration-scatter` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`, `limit`). Map success `data` with existing `AnalyticsDurationScatterSliceItem`.
- **Accounts**: `getAnalyticsBehavior` — `GET /accounts/{account_id}/analytics/behavior` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsBehaviorSliceItem`.
- **Accounts**: `getAnalyticsDrawdowns` — `GET /accounts/{account_id}/analytics/drawdowns` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsDrawdownsSliceItem`.
- **Accounts**: `getAnalyticsPhases` — `GET /accounts/{account_id}/analytics/phases` (no shared filters). Map success `data` with existing `AnalyticsPhasesSliceItem`.

## [3.19.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsTimeHeatmap` — `GET /accounts/{account_id}/analytics/time-heatmap` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsTimeHeatmapSliceItem`.

## [3.18.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsSymbols` — `GET /accounts/{account_id}/analytics/symbols` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsSymbolsSliceItem`.

## [3.17.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsSessions` — `GET /accounts/{account_id}/analytics/sessions` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsSessionsSliceItem`.

## [3.16.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsPnlDistribution` — `GET /accounts/{account_id}/analytics/pnl-distribution` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsPnlDistributionSliceItem`.

## [3.15.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsDaily` — `GET /accounts/{account_id}/analytics/daily` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsDailySliceItem`.

## [3.14.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsProfitability` — `GET /accounts/{account_id}/analytics/profitability` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsProfitabilitySliceItem`.

## [3.13.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsEquityCurve` — `GET /accounts/{account_id}/analytics/equity-curve` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`, `marker_limit`). Map success `data` with existing `AnalyticsEquityCurveSliceItem`.

## [3.12.0] - 2026-08-14

### Added

- **Accounts**: `getAnalyticsOverview` — `GET /accounts/{account_id}/analytics/overview` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`). Map success `data` with existing `AnalyticsOverviewSliceItem`.

## [3.11.0] - 2026-08-12

### Added

- **Accounts**: `getAnalyticsDashboard` — `GET /accounts/{account_id}/analytics/dashboard` with optional filters (`from_utc`, `to_utc`, `symbol`, `side`, `session`, `phase_id`, `sections`, `marker_limit`, `scatter_limit`, `limit`).
- **Analytics DTOs** under `Domains\Accounts\ObjectResponses\Analytics` — typed WireHydration tree rooted at `AnalyticsDashboardResponseItem` (overview, equity_curve, drawdowns, daily, behavior, pnl_distribution, sessions, profitability, symbols, time_heatmap, duration_scatter, phases).

## [3.10.0] - 2026-08-12

### Added

- **`RuleActionType`** enum — `close_all_positions`, `disable_trading` (Risk API rule `actions[].type`).
- **`RuleActionInputItem`** — typed action with `toArray()`; factories `closeAllPositions()` and `disableTrading(int $durationMs)`.
- **`RuleActionPayloadBuilder::toPayloadList()`** — serializes action list for request bodies.
- **`CreateRuleCommand`**, **`UpdateRuleCommand`**, **`ProvisionRuleCommand`** — optional `actions` parameter.
- **`RuleResponseItem::$actions`** — actions returned by the API.

## [3.9.0] - 2026-08-03

### Added

- **`BrokerCTraderSdkConfigItem`** — added `manager_proxy_host`, `manager_proxy_port`, `manager_plant_id`, `manager_environment_name` (CTrader Hybrid Manager API connection hints).
- **`BrokerSdkConfigInputItem`** — added the same four `manager_*` fields.
- **`BrokerSdkConfigAssembler::forCTrader()` / `toPayload()`** — map and serialize the new `manager_*` fields.

## [3.7.1] - 2026-07-13

### Fixed

- **WireHydrator** — `@var string[]` / other builtin element types are no longer treated as object lists (fixes `PhaseMetricsEnrichmentResponseItem::$dates_utc` hydration; see [#1](https://github.com/MMTech-Solutions/LARAVEL-RISK-SERVICE-SDK/issues/1)).

## [3.7.0] - 2026-07-07

### Fixed

- **MT5 broker SDK config** — `BrokerSdkConfigAssembler::forMt5()` again accepts {@see BrokerMt5SdkConfigItem} with **`platform_server`**, **`platform_port`**, **`platform_login`** (Risk {@see BrokerSdkConfigInput}); legacy **`mt5_*`** keys are removed from payloads and DTOs (API rejects them as `extra_forbidden`).
- **`BrokerMt5SdkConfigItem`** — restored as the MT5/MT4 platform connection DTO using `platform_*` field names.

### Changed

- Regenerated **`openapi.json`** from Risk service at `http://198.244.253.112:6051`.

## [3.6.0] - 2026-07-07

### Breaking

- **`BrokerSdkConfigAssembler::forMt5()`** — accepts only {@see BrokerSdkCommonConfigItem}; no longer emits `mt5_server`, `mt5_port`, or `mt5_login` (Risk API rejects them when using trading-service `connection_id`).
- **`BrokerMt5SdkConfigItem`** — deprecated; kept for backward compatibility but unused by `forMt5()`.

### Added

- **`MmtRiskSdk\Support\RiskApiErrorMessageResolver`** — resolves human-readable messages from Risk API failures, including FastAPI validation `detail` arrays.

## [3.5.0] - 2026-06-22

### Breaking

- **`BrokerB2TraderSdkConfigItem`**: removed **`dss_ws_base_url`**; added **`platform_server`**, **`platform_port`**, **`platform_login`**, and all **`kafka_*`** constructor parameters (aligns with Risk broker `integration.sdk` B2Trader payload).
- **`BrokerSdkConfigInputItem` / `BrokerIntegrationSdkResolvedItem` / `BrokerSdkConfigAssembler`**: same field swap for B2Trader flat SDK config payloads.

## [3.4.0] - 2026-06-18

### Added

- **Accounts**: `ProvisionAccountCommand` now requires **`start_balance`** (flat opening equity/balance for the new account and first metric phase; OpenAPI `AccountProvisionCreate`).
- Regenerated **`openapi.json`** from Risk service at `http://68.178.205.211:6051`.

## [3.3.0] - 2026-06-17

### Added

- **MetricPhases**: `resetMetricPhase` — `POST /accounts/{account_id}/metric-phases/{phase_id}/reset` (in-place phase reset; map success `data` with `MetricPhaseResponseItem`).
- Regenerated **`openapi.json`** from Risk service at `http://68.178.205.211:6051`.

## [3.2.0] - 2026-06-12

### Added

- **Accounts**: `provisionAccount` — `POST /accounts/provision` with `ProvisionAccountCommand` (atomic account + metric phase + rules).
- New types: `ProvisionAccountCommand`, `ProvisionMetricPhaseCommand`, `ProvisionRuleCommand`, `AccountProvisionResponseItem`, `ProvisionMetricPhaseIdResponseItem`.
- Regenerated **`openapi.json`** from Risk service at `http://68.178.205.211:6051`.

## [3.1.0] - 2026-06-09

### Breaking

- **`BrokerB2TraderSdkConfigItem`**: removed `frontoffice_base_url`, `frontoffice_api_key`, and all `kafka_*` constructor parameters; added **`dss_ws_base_url`** (aligns with Trading Service B2T connect payload).
- **`BrokerSdkConfigInputItem` / `BrokerIntegrationSdkResolvedItem` / `BrokerSdkConfigAssembler`**: same field swap for B2Trader flat SDK config payloads.

## [3.0.0] - 2026-06-03

### Breaking

- **`RuleResponseItem`**: `account_ids` renamed to **`phase_ids`** (OpenAPI `RuleResponse`).
- **`CreateRuleCommand` / `UpdateRuleCommand`**: `accountIds` constructor parameter renamed to **`phaseIds`**; wire payload key **`phase_ids`** (replaces `account_ids`).

### Added

- **`MetricPhasesService`**: `listPhaseRuleMemberships`, `assignRuleToPhase`, `unassignRuleFromPhase` for `/accounts/{account_id}/metric-phases/{phase_id}/rules`.
- **`AssignPhaseRuleCommand`**, **`PhaseRuleMembershipItem`**.

### Changed

- **`WireHydrator`**: applies PHP property defaults when a wire key is missing on `#[WireMapped]` classes (e.g. empty `phase_ids` arrays).
- Regenerated **`openapi.json`** from Risk service at `http://68.178.205.211:6051`.

## [2.0.0] - 2026-05-31

### Breaking

- **Account-level metrics endpoints removed** — `listAccountMetricChanges`, `getAccountMetricsContext`, `getAccountMetricsEnrichment`, `getAccountMetricHistory`, and `getAccountMetricTradeTimeline` were removed from `AccountsServiceInterface`. Use **`RiskService::metricPhases()`** (`MetricPhasesServiceInterface`) for phase-scoped metrics instead.
- **`BrokerIntegrationKafkaResolvedItem`**: `topic_risk_notifications` replaced by **`topic_risk_events`** (aligns with OpenAPI).

### Added

- **`MetricPhases` domain** — `listMetricPhases`, `createMetricPhase`, `deleteMetricPhase`, `disableMetricPhase`, `listPhaseMetricChanges`, `getPhaseMetricsEnrichment`, `getPhaseMetricHistory`, `getPhaseMetricTradeTimeline` via `RiskService::metricPhases()`.
- **B2Trader broker SDK config** — `Domains/Brokers/Platforms/B2Trader/BrokerB2TraderSdkConfigItem` and assembler helpers for flat API payloads.
- **MT5 broker SDK config** — `Domains/Brokers/Platforms/MT5/BrokerMt5SdkConfigItem` (separated from B2Trader fields).
- **Shared broker builders** — `BrokerSdkConfigAssembler`, `BrokerIntegrationPayloadBuilder`, `BrokerSdkCommonConfigItem`.
- **`AccountResponseItem::opening_credit`** field.
- **`BrokerSdkConfigInputItem` / `BrokerIntegrationSdkResolvedItem`**: B2Trader fields (`keycloak_url`, `bbp_*`, `frontoffice_*`, `history_base_url`, `default_transfer_asset_id`, `kafka_*`).
- **`BrokerKafkaConfigInputItem::topic_risk_events`** (deprecated alias `topic_risk_notifications` retained for writes).
- **`Domains/Accounts/Platforms/MT5/Mt5PlatformUserSnapshotItem`** — MT5-specific snapshot; old `ObjectResponses` path kept as alias.

### Changed

- Regenerated **`openapi.json`** from live Risk service (metric-phases, B2Trader broker SDK fields).

## [1.2.0] - 2026-05-15

### Breaking

- **`AccountRulesBulkRemovedItem` removed** — use **`AccountRulesClearedResponseItem`** (aligns with OpenAPI `AccountRulesClearedResponse` and `*ResponseItem` naming in this package).

### Changed

- `AttachAccountRuleCommand`: documented as OpenAPI `AccountRuleAssignRequest`.
- **`composer.json`**: removed inline `version` (Packagist uses Git tags); added `homepage` and `support`.

## [1.1.2] - 2026-05-15

### Added

- **Accounts**: `attachAccountRule` — `POST /accounts/{account_id}/rules` with `AttachAccountRuleCommand` (`rule_id`); map success `data` with `AccountRuleMembershipItem`.
- **Accounts**: `detachAccountRule` — `DELETE /accounts/{account_id}/rules/{rule_id}`.
- **Accounts**: `detachAllAccountRules` — `DELETE /accounts/{account_id}/rules`; map success `data` with `AccountRulesBulkRemovedItem` (`removed` count).
- New types: `AttachAccountRuleCommand`, `AccountRulesBulkRemovedItem`.

Regenerate **`openapi.json`** from the Risk service when the contract is published (see README).

## [1.1.1] - 2026-05-12

### Fixed

- `RiskServiceHttpClient`: read `mmt-risk-sdk.base_url` via `Illuminate\Support\Facades\Config` so the base URI resolves correctly under the SDK namespace and static analysis recognizes the call.

## [1.1.0] - 2026-05-12

Publicación en Packagist con etiqueta **1.1.0**. Incluye la realineación arquitectónica (cambios incompatibles con **1.0.x**).

### Breaking

- Replaced `RiskRestClient`, `MmtRiskSdk\Api\*`, and Laravel **`MmtRisk`** facade with **`RiskService`** plus domain services resolved from the container (`accounts()`, `brokers()`, `rules()`, `ingress()`).
- Configuration is now a single key **`base_url`** backed by **`RISK_SERVICE_URL`** (removed API token, configurable timeout, and extra default headers from package config).
- Dropped **`illuminate/http`**; HTTP is performed with **Guzzle** directly, aligned with **`mmt/laravel-trading-service-sdk`** transport.
- Raised minimum PHP to **8.3**.
- Removed **`tests/`**, **`phpunit`**, and **`docs/specs/`** from the package (parity with Trading SDK packaging).

### Added

- `TransportInterface` / `TransportPacket` / `ActionResultInterface` + `RiskServiceHttpClient` + `ResponseResult` (envelope parsing; `code === "OK"` drives `isSuccess()`).
- `WireHydration` (`WireMapped`, `WireHydrator`) for `getMappedData()`.
- Typed **Commands** for POST/PATCH bodies and **ObjectResponses** for OpenAPI-shaped payloads.
- `RiskService::health(): array` for plain JSON **`GET /health`** (transport `metadata.raw`).

## [1.0.0] - 2026-05-09

### Added

- Initial **1.x** line (`RiskRestClient`, domain `Api` classes, Laravel facade, Laravel HTTP client).
