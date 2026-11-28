<?php

declare(strict_types=1);

namespace MmtRiskSdk\Domains\Accounts\ObjectResponses;

use MmtRiskSdk\WireHydration\Attributes\WireMapped;

#[WireMapped]
final class ClosedTradesPageResponseItem
{
    /**
     * @var ClosedTradeRowItem[]
     */
    public array $items = [];

    public ?string $next_cursor = null;
}
