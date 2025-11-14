<?php

namespace App\Services;

class GrowTechData
{
    public static function getData(): array
    {
        $operationTypes = [
            'Перестановка Мир',
            'Перестановка Украина',
            'Крипта',
            'Безнал валюта',
            'Безнал гривна',
            'Балансовые операции',
        ];

        $statuses = [
            ['name' => 'Новые', 'color' => '#3498db'],
            ['name' => 'Определен тип операции', 'color' => '#27ae60'],
            ['name' => 'Торги', 'color' => '#b71c1c'],
            ['name' => 'Получены средства на счет', 'color' => '#1e8449'],
            ['name' => 'Выдача клиенту', 'color' => '#8e44ad'],
            ['name' => 'Подтверждение выдачи у клиента', 'color' => '#2c3e50'],
        ];

        $managers = [
            ['name' => 'Менеджер 1', 'incoming' => 10, 'in_work' => 5, 'closed' => 8, 'abandoned' => 1, 'income' => 5000],
            ['name' => 'Менеджер 2', 'incoming' => 12, 'in_work' => 6, 'closed' => 9, 'abandoned' => 2, 'income' => 6000],
            ['name' => 'Менеджер 3', 'incoming' => 8, 'in_work' => 4, 'closed' => 6, 'abandoned' => 0, 'income' => 4000],
            ['name' => 'Менеджер 4', 'incoming' => 15, 'in_work' => 7, 'closed' => 12, 'abandoned' => 1, 'income' => 7500],
            ['name' => 'Менеджер 5', 'incoming' => 9, 'in_work' => 3, 'closed' => 7, 'abandoned' => 1, 'income' => 4500],
            ['name' => 'Менеджер 6', 'incoming' => 11, 'in_work' => 5, 'closed' => 9, 'abandoned' => 0, 'income' => 5500],
            ['name' => 'Менеджер 7', 'incoming' => 13, 'in_work' => 6, 'closed' => 10, 'abandoned' => 2, 'income' => 6500],
        ];

        $operationsData = [
            'Перестановка Мир' => ['incoming' => 20, 'in_work' => 10, 'closed' => 15, 'income' => 15000],
            'Перестановка Украина' => ['incoming' => 18, 'in_work' => 8, 'closed' => 12, 'income' => 12000],
            'Крипта' => ['incoming' => 25, 'in_work' => 12, 'closed' => 20, 'income' => 20000],
            'Безнал валюта' => ['incoming' => 15, 'in_work' => 7, 'closed' => 10, 'income' => 10000],
            'Безнал гривна' => ['incoming' => 22, 'in_work' => 11, 'closed' => 18, 'income' => 18000],
            'Балансовые операции' => ['incoming' => 10, 'in_work' => 5, 'closed' => 8, 'income' => 8000],
        ];

        $statusData = [
            'Новые' => 30,
            'Определен тип операции' => 25,
            'Торги' => 20,
            'Получены средства на счет' => 15,
            'Выдача клиенту' => 10,
            'Подтверждение выдачи у клиента' => 5,
        ];

        return compact('operationTypes', 'statuses', 'managers', 'operationsData', 'statusData');
    }

    public static function computeKpi(array $operationsData, array $managers): array
    {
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
        ];

        return compact('kpi','totalIncoming','totalInWork','totalClosed','totalIncome','managerTotals');
    }

    public static function computeStatusBreakdown(array $operationsData, array $statusData): array
    {
        $statusMetricMap = [
            'Новые' => 'incoming',
            'Определен тип операции' => 'incoming',
            'Торги' => 'in_work',
            'Получены средства на счет' => 'in_work',
            'Выдача клиенту' => 'closed',
            'Подтверждение выдачи у клиента' => 'closed',
        ];

        $result = [];

        foreach ($statusData as $statusName => $totalForStatus) {
            $metric = $statusMetricMap[$statusName] ?? 'incoming';

            $weights = [];
            $sumWeights = 0;
            foreach ($operationsData as $opType => $data) {
                $w = max(0, (int)($data[$metric] ?? 0));
                $weights[$opType] = $w;
                $sumWeights += $w;
            }

            if ($sumWeights === 0) {
                $equal = (int) floor($totalForStatus / max(1, count($operationsData)));
                $allocated = 0;
                foreach (array_keys($operationsData) as $i => $opType) {
                    $value = ($i === array_key_last($operationsData)) ? ($totalForStatus - $allocated) : $equal;
                    $allocated += $value;
                    $result[$statusName][$opType] = $value;
                }
                continue;
            }

            $allocated = 0;
            $parts = [];
            foreach ($weights as $opType => $w) {
                $share = ($totalForStatus * ($w / $sumWeights));
                $parts[$opType] = $share;
            }

            foreach (array_keys($parts) as $opType) {
                $isLast = ($opType === array_key_last($parts));
                if ($isLast) {
                    $value = $totalForStatus - $allocated;
                } else {
                    $value = (int) round($parts[$opType]);
                    if ($value < 0) $value = 0;
                }
                $allocated += $value;
                $result[$statusName][$opType] = $value;
            }

            $diff = $totalForStatus - array_sum($result[$statusName]);
            if ($diff !== 0) {
                $lastKey = array_key_last($result[$statusName]);
                $result[$statusName][$lastKey] = max(0, $result[$statusName][$lastKey] + $diff);
            }
        }
        return $result;
    }

    public static function computeAI(array $operationsData, array $managers): array
    {
        // Топ тип операции по доходу
        $topOp = null; $topIncome = -1;
        foreach ($operationsData as $op => $d) {
            if (($d['income'] ?? 0) > $topIncome) { $topIncome = $d['income']; $topOp = $op; }
        }
        // Лучший менеджер по доходу
        $bestManager = null; $bestIncome = -1;
        foreach ($managers as $m) {
            if (($m['income'] ?? 0) > $bestIncome) { $bestIncome = $m['income']; $bestManager = $m['name']; }
        }
        return [
            'top_operation' => $topOp,
            'best_manager'  => $bestManager,
        ];
    }
}
