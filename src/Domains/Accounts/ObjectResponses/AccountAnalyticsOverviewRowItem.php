<?php

declare(strict_types=1);

namespace MmtRiskSdk\Domains\Accounts\ObjectResponses;

use MmtRiskSdk\WireHydration\Attributes\WireMapped;

#[WireMapped]
final class AccountAnalyticsOverviewRowItem
{
    public string $account_id;

    public string $login;

    public float $current_balance;

    public float $current_equity;

    public float $current_credit;

    public float $margin;

    public float $free_margin;

    public float $pnl;

    public float $realized_profit;
}
