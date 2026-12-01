<?php

declare(strict_types=1);

namespace MmtRiskSdk\Domains\Accounts\Contracts;

use InvalidArgumentException;
use MmtRiskSdk\Contracts\CommandInterface;
use MmtRiskSdk\Domains\Accounts\Commands\AttachAccountRuleCommand;
use MmtRiskSdk\Domains\Accounts\Commands\CreateAccountCommand;
use MmtRiskSdk\Domains\Accounts\Commands\EvaluationHistoryRangeCommand;
use MmtRiskSdk\Domains\Accounts\Commands\EvaluationHistoryRecentCommand;
use MmtRiskSdk\Domains\Accounts\Commands\MigrateAccountsCommand;
use MmtRiskSdk\Domains\Accounts\Commands\PatchAccountRuleMembershipCommand;
use MmtRiskSdk\Domains\Accounts\Commands\ProvisionAccountCommand;
use MmtRiskSdk\Domains\Accounts\Commands\UpdateAccountCommand;
use MmtRiskSdk\TransportDrivers\Contracts\ActionResultInterface;
use MmtRiskSdk\TransportDrivers\Contracts\TransportInterface;
use MmtRiskSdk\TransportDrivers\Contracts\TransportPacket;

final class AccountsService implements AccountsServiceInterface
{
    private string $baseUrl = '/accounts';

    public function __construct(
        private readonly TransportInterface $transport,
    ) {}

    public function listAccounts(?string $brokerId = null): ActionResultInterface
    {
        $query = $this->omitNull(['broker_id' => $brokerId]);

        return $this->sendPacket('get', $this->baseUrl, $query);
    }

    public function createAccount(CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof CreateAccountCommand) {
            throw new InvalidArgumentException('Expected '.CreateAccountCommand::class);
        }

        return $this->sendPacket('post', $this->baseUrl, $command->toArray());
    }

    public function provisionAccount(CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof ProvisionAccountCommand) {
            throw new InvalidArgumentException('Expected '.ProvisionAccountCommand::class);
        }

        return $this->sendPacket('post', $this->baseUrl.'/provision', $command->toArray());
    }

    public function migrateAccounts(CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof MigrateAccountsCommand) {
            throw new InvalidArgumentException('Expected '.MigrateAccountsCommand::class);
        }

        return $this->sendPacket('post', $this->baseUrl.'/migrate', $command->toArray());
    }

    public function getAccountByLogin(string $login): ActionResultInterface
    {
        $url = $this->baseUrl.'/by-login/'.$this->encodePathSegment($login);

        return $this->sendPacket('get', $url);
    }

    public function evaluationHistoryRange(CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof EvaluationHistoryRangeCommand) {
            throw new InvalidArgumentException('Expected '.EvaluationHistoryRangeCommand::class);
        }

        return $this->sendPacket('post', $this->baseUrl.'/evaluation-history/range', $command->toArray());
    }

    public function evaluationHistoryRecent(CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof EvaluationHistoryRecentCommand) {
            throw new InvalidArgumentException('Expected '.EvaluationHistoryRecentCommand::class);
        }

        return $this->sendPacket('post', $this->baseUrl.'/evaluation-history/recent', $command->toArray());
    }

    public function listAccountsPage(
        ?string $brokerId,
        ?string $q,
        ?bool $isBlocked,
        ?string $sort,
        ?int $skip,
        ?int $take,
    ): ActionResultInterface {
        $query = $this->omitNull([
            'broker_id' => $brokerId,
            'q' => $q,
            'is_blocked' => $isBlocked,
            'sort' => $sort,
            'skip' => $skip,
            'take' => $take,
        ]);

        return $this->sendPacket('get', $this->baseUrl.'/page', $query);
    }

    public function accountStats(?string $brokerId = null): ActionResultInterface
    {
        $query = $this->omitNull(['broker_id' => $brokerId]);

        return $this->sendPacket('get', $this->baseUrl.'/stats', $query);
    }

    public function getAccountById(string $accountId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId);

        return $this->sendPacket('get', $url);
    }

    public function updateAccount(string $accountId, CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof UpdateAccountCommand) {
            throw new InvalidArgumentException('Expected '.UpdateAccountCommand::class);
        }

        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId);

        return $this->sendPacket('patch', $url, $command->toArray());
    }

    public function deleteAccount(string $accountId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId);

        return $this->sendPacket('delete', $url);
    }

    public function listAccountRuleMemberships(string $accountId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/rule-memberships';

        return $this->sendPacket('get', $url);
    }

    public function resetAccountRuleMatchStreak(string $accountId, string $ruleId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/rules/'.$this->encodePathSegment($ruleId).'/match-streak/reset';

        return $this->sendPacket('post', $url);
    }

    public function patchAccountRuleMembership(string $accountId, string $ruleId, CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof PatchAccountRuleMembershipCommand) {
            throw new InvalidArgumentException('Expected '.PatchAccountRuleMembershipCommand::class);
        }

        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/rules/'.$this->encodePathSegment($ruleId).'/membership';

        return $this->sendPacket('patch', $url, $command->toArray());
    }

    public function attachAccountRule(string $accountId, CommandInterface $command): ActionResultInterface
    {
        if (! $command instanceof AttachAccountRuleCommand) {
            throw new InvalidArgumentException('Expected '.AttachAccountRuleCommand::class);
        }

        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/rules';

        return $this->sendPacket('post', $url, $command->toArray());
    }

    public function detachAccountRule(string $accountId, string $ruleId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/rules/'.$this->encodePathSegment($ruleId);

        return $this->sendPacket('delete', $url);
    }

    public function detachAllAccountRules(string $accountId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/rules';

        return $this->sendPacket('delete', $url);
    }

    public function syncMt5OpenPositions(string $accountId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/sync-mt5-open-positions';

        return $this->sendPacket('post', $url);
    }

    public function listAccountOpenTrades(string $accountId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/trades/open';

        return $this->sendPacket('get', $url);
    }

    public function listAccountClosedTrades(string $accountId, ?string $cursor = null, int $limit = 100): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/trades/closed';
        $query = $this->omitNull([
            'cursor' => $cursor,
            'limit' => $limit,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    /**
     * @param  list<string>|null  $logins
     */
    public function listAccountsAnalyticsOverview(string $brokerId, ?int $limit = null, ?string $cursor = null, ?array $logins = null): ActionResultInterface
    {
        $query = $this->omitNull([
            'broker_id' => $brokerId,
            'limit' => $limit,
            'cursor' => $cursor,
            'logins[]' => $logins === null || $logins === [] ? null : array_values($logins),
        ]);

        return $this->sendPacket('get', $this->baseUrl.'/analytics/overview', $query);
    }

    public function getAnalyticsDashboard(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
        ?string $sections = null,
        ?int $markerLimit = null,
        ?int $scatterLimit = null,
        ?int $limit = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/dashboard';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
            'sections' => $sections,
            'marker_limit' => $markerLimit,
            'scatter_limit' => $scatterLimit,
            'limit' => $limit,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsOverview(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/overview';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsEquityCurve(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
        ?int $markerLimit = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/equity-curve';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
            'marker_limit' => $markerLimit,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsProfitability(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/profitability';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsDaily(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/daily';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsPnlDistribution(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/pnl-distribution';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsSessions(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/sessions';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsSymbols(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/symbols';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsTimeHeatmap(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/time-heatmap';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsDurationScatter(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
        ?int $limit = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/duration-scatter';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
            'limit' => $limit,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsBehavior(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/behavior';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsDrawdowns(
        string $accountId,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/drawdowns';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    public function getAnalyticsPhases(string $accountId): ActionResultInterface
    {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId).'/analytics/phases';

        return $this->sendPacket('get', $url);
    }

    public function getAnalyticsDailyDayTrades(
        string $accountId,
        string $dateUtc,
        ?string $fromUtc = null,
        ?string $toUtc = null,
        ?string $symbol = null,
        ?string $side = null,
        ?string $session = null,
        ?string $phaseId = null,
    ): ActionResultInterface {
        $url = $this->baseUrl.'/'.$this->encodePathSegment($accountId)
            .'/analytics/daily/'.$this->encodePathSegment($dateUtc).'/trades';
        $query = $this->omitNull([
            'from_utc' => $fromUtc,
            'to_utc' => $toUtc,
            'symbol' => $symbol,
            'side' => $side,
            'session' => $session,
            'phase_id' => $phaseId,
        ]);

        return $this->sendPacket('get', $url, $query);
    }

    private function encodePathSegment(string $value): string
    {
        return rawurlencode($value);
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function omitNull(array $query): array
    {
        return array_filter($query, static fn (mixed $v): bool => $v !== null);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $metadata
     */
    private function sendPacket(string $method, string $url, array $payload = [], array $metadata = []): ActionResultInterface
    {
        $packet = new TransportPacket(
            endpoint: $url,
            payload: $payload,
            metadata: array_merge(['method' => $method], $metadata),
        );

        return $this->transport->send($packet);
    }
}
