<?php
require __DIR__ . '/data.php';

$aiAnalytics = [
    'top_operation' => array_keys($operationsData, max(array_column($operationsData, 'income')))[0],
    'bottleneck'    => 'Торги',
    'best_manager'  => array_keys($managers, max(array_column($managers, 'income')))[0],
    'forecast'      => 50,
];
