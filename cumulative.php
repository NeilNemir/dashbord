<?php
require __DIR__ . '/kpi.php';

$cumulative = [
    'today' => [
        'incoming'   => $totalIncoming,
        'closed'     => $totalClosed,
        'not_closed' => $totalIncoming - $totalClosed,
        'abandoned'  => $managerTotals['abandoned'],
        'income'     => $totalIncome,
    ],
    'week'  => [
        'incoming'   => $totalIncoming * 7,
        'closed'     => $totalClosed * 7,
        'not_closed' => ($totalIncoming - $totalClosed) * 7,
        'abandoned'  => $managerTotals['abandoned'] * 7,
        'income'     => $totalIncome * 7,
    ],
    'month' => [
        'incoming'   => $totalIncoming * 30,
        'closed'     => $totalClosed * 30,
        'not_closed' => ($totalIncoming - $totalClosed) * 30,
        'abandoned'  => $managerTotals['abandoned'] * 30,
        'income'     => $totalIncome * 30,
    ],
];
