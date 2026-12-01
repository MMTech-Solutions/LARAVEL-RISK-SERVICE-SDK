<?php

declare(strict_types=1);

require_once __DIR__.'/../bootstrap.php';

use MmtRiskSdk\Domains\Accounts\ObjectResponses\AccountAnalyticsOverviewRowItem;
use MmtRiskSdk\Domains\Accounts\ObjectResponses\AccountsAnalyticsOverviewPageResponseItem;
use MmtRiskSdk\WireHydration\WireHydrator;

$h = new WireHydrator;
$data = [
    'generated_at' => '2026-12-01T17:57:12.305511+00:00',
    'rows' => [
        [
            'account_id' => '810d0e68-95dd-42ab-8a16-f585d3955a78',
            'login' => '2100199501',
            'current_balance' => 17.85,
            'current_equity' => 17.85,
            'current_credit' => 0.0,
            'margin' => 0.0,
            'free_margin' => 17.85,
            'pnl' => 0.0,
            'realized_profit' => -56.170000000000016,
        ],
        [
            'account_id' => 'cd26f140-def4-48fe-af4a-7b36ae234773',
            'login' => '2100199528',
            'current_balance' => 11.52,
            'current_equity' => 11.52,
            'current_credit' => 0,
            'margin' => 0,
            'free_margin' => 11.52,
            'pnl' => 0,
            'realized_profit' => 166.34000000000003,
        ],
    ],
    'next_cursor' => 'eyJsIjoiMjEwMDE5OTUyOCJ9',
    'has_more' => true,
    'limit' => 2,
];

$page = $h->hydrate($data, AccountsAnalyticsOverviewPageResponseItem::class);

if (! $page instanceof AccountsAnalyticsOverviewPageResponseItem) {
    throw new RuntimeException('Overview page was not hydrated.');
}

if (count($page->rows) !== 2 || ! $page->rows[0] instanceof AccountAnalyticsOverviewRowItem) {
    throw new RuntimeException('Overview rows were not hydrated as account rows.');
}

if ($page->rows[0]->login !== '2100199501' || $page->rows[0]->current_balance !== 17.85) {
    throw new RuntimeException('First overview row economics were not preserved.');
}

if ($page->rows[1]->realized_profit !== 166.34000000000003 || $page->rows[1]->current_credit !== 0.0) {
    throw new RuntimeException('Integer wire numbers must hydrate as floats.');
}

if ($page->next_cursor !== 'eyJsIjoiMjEwMDE5OTUyOCJ9' || $page->has_more !== true || $page->limit !== 2) {
    throw new RuntimeException('Overview page cursor was not preserved.');
}

unset($data['next_cursor']);
if ($h->hydrate($data, AccountsAnalyticsOverviewPageResponseItem::class)->next_cursor !== null) {
    throw new RuntimeException('Missing next_cursor must stay null.');
}

echo 'ok rows='.count($page->rows).' login='.$page->rows[0]->login.PHP_EOL;
