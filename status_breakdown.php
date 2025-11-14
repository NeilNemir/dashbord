<?php
/**
 * Распределяем количество заявок по каждому статусу в разрезе типов операций.
 * Используем веса из $operationsData (incoming / in_work / closed) в зависимости от статуса.
 * Возвращает массив: [statusName => [operationType => count]]
 */
function computeStatusBreakdown(array $operationsData, array $statusData): array {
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

        // Собираем веса по типам операций
        $weights = [];
        $sumWeights = 0;
        foreach ($operationsData as $opType => $data) {
            $w = max(0, (int)($data[$metric] ?? 0));
            $weights[$opType] = $w;
            $sumWeights += $w;
        }

        // Если нет весов, распределим поровну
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

        // Пропорциональное распределение с коррекцией суммы
        $allocated = 0;
        $parts = [];
        foreach ($weights as $opType => $w) {
            $share = ($totalForStatus * ($w / $sumWeights));
            $parts[$opType] = $share;
        }

        foreach (array_keys($parts) as $idx => $opType) {
            $isLast = ($opType === array_key_last($parts));
            if ($isLast) {
                $value = $totalForStatus - $allocated;
            } else {
                $value = (int) round($parts[$opType]);
                // не допускаем отрицательных из-за округлений
                if ($value < 0) $value = 0;
            }
            $allocated += $value;
            $result[$statusName][$opType] = $value;
        }

        // Если из-за округления сумма ушла, скорректируем последнюю запись
        $diff = $totalForStatus - array_sum($result[$statusName]);
        if ($diff !== 0) {
            $lastKey = array_key_last($result[$statusName]);
            $result[$statusName][$lastKey] = max(0, $result[$statusName][$lastKey] + $diff);
        }
    }

    return $result;
}
