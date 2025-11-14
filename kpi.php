<?php
require __DIR__ . '/data.php';

$totalIncoming = array_sum(array_column($operationsData, 'incoming'));
$totalInWork   = array_sum(array_column($operationsData, 'in_work'));
$totalClosed   = array_sum(array_column($operationsData, 'closed'));
$totalIncome   = array_sum(array_column($operationsData, 'income'));

$managerTotals = [
    'incoming'  => array_sum(array_column($managers, 'incoming')),
    'in_work'   => array_sum(array_column($managers, 'in_work')),
    'closed'    => array_sum(array_column($managers, 'closed')),
    'abandoned' => array_sum(array_column($managers, 'abandoned')),
    'income'    => array_sum(array_column($managers, 'income')),
];

$kpi = [
    'incoming_today' => $totalIncoming,
    'in_work_now'    => $totalInWork,
    'closed_today'   => $totalClosed,
    'abandoned'      => $managerTotals['abandoned'],
    'income_today'   => $totalIncome,
    'conversion'     => $totalIncoming > 0 ? round(($totalClosed / $totalIncoming) * 100, 2) : 0,
];
