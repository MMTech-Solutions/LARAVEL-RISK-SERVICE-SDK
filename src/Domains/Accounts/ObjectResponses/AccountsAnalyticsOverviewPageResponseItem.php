<?php

declare(strict_types=1);

namespace MmtRiskSdk\Domains\Accounts\ObjectResponses;

use MmtRiskSdk\WireHydration\Attributes\WireMapped;

#[WireMapped]
final class AccountsAnalyticsOverviewPageResponseItem
{
    public string $generated_at;

    /**
     * @var AccountAnalyticsOverviewRowItem[]
     */
    public array $rows = [];

    public ?string $next_cursor = null;

    public bool $has_more;

    public int $limit;
}
