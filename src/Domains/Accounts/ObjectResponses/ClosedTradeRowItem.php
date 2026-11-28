<?php

declare(strict_types=1);

namespace MmtRiskSdk\Domains\Accounts\ObjectResponses;

use MmtRiskSdk\WireHydration\Attributes\WireMapped;

#[WireMapped]
final class ClosedTradeRowItem
{
    public string $external_trade_id;

    public string $symbol = '';

    public string $side = '';

    public float $volume = 0.0;

    public float $price_open = 0.0;

    public float $price_close = 0.0;

    public ?float $sl_price = null;

    public ?float $tp_price = null;

    public float $commission = 0.0;

    public float $swap = 0.0;

    public float $profit = 0.0;

    public ?float $net_pnl = null;

    public ?string $opened_at = null;

    public ?string $closed_at = null;
}
